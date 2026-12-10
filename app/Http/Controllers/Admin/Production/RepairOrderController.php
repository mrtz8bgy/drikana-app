<?php
namespace App\Http\Controllers\Admin\Production;
use App\Http\Controllers\Controller;
use App\Models\RepairOrder; use App\Models\Workshop; use App\Models\User; use App\Models\OriginCertificate;
use App\Models\MarketplaceCommission; use App\Services\MarketplaceWalletService;
use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Illuminate\Validation\Rule; use Illuminate\Validation\ValidationException;
class RepairOrderController extends Controller {
    public function index(Request $request) {
        $orders = RepairOrder::with('workshop','customer','assignedUser','certificate')->latest()->paginate(15);
        return view('admin.production.repair-orders.index', compact('orders'));
    }
    public function create() {
        $workshops = Workshop::where('status','active')->get();
        $customers = User::where('user_type','customer')->get();
        $certs = OriginCertificate::where('status','active')->get();
        $technicians = User::where('user_type','repairer')->orderBy('name')->get();
        return view('admin.production.repair-orders.create', compact('workshops','customers','certs','technicians'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'workshop_id'=>'nullable|exists:workshops,id',
            'customer_id'=>'nullable|exists:users,id',
            'assigned_user_id'=>['nullable','integer',Rule::exists('users','id')->where('user_type','repairer')],
            'origin_certificate_id'=>'nullable|exists:origin_certificates,id',
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'problem_description'=>'nullable|string',
            'customer_name'=>'required_without:customer_id|string|max:255',
            'customer_phone'=>'required|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'service_location'=>'required|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'customer_notes'=>'nullable|string',
            'status'=>'in:pending,assessment,in_repair,qc,completed,cancelled,delivered',
            'assessment_fee'=>'nullable|numeric|decimal:0,2|min:0|max:999999999999999.99',
            'due_date'=>'nullable|date',
            'received_at'=>'nullable|date',
            'images'=>'nullable|array|max:6',
            'images.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $images=[];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) $images[]=$image->store('repair-orders','public');
        }
        $d['images']=$images;
        if ($d['service_location']==='customer' && empty($d['customer_address'])) {
            return back()->withInput()->withErrors(['customer_address'=>'برای انجام در محل مشتری، آدرس الزامی است.']);
        }
        if ($d['service_location']==='workshop' && empty($d['workshop_id'])) {
            return back()->withInput()->withErrors(['workshop_id'=>'برای انجام در کارگاه، انتخاب کارگاه الزامی است.']);
        }
        $number = 'REP-'.now()->format('Y').'-'.str_pad(RepairOrder::count()+1,6,'0',STR_PAD_LEFT);
        $order = RepairOrder::create(array_merge($d,['repair_number'=>$number]));
        return redirect()->route('production.repairs.show',$order)->with('success','سفارش تعمیر ثبت شد: '.$number);
    }
    public function show(RepairOrder $repair) {
        $repair->load('workshop','customer','certificate','qc');
        $technicians=User::where('user_type','repairer')->orderBy('name')->get();
        $order=$repair;
        return view('admin.production.repair-orders.show', compact('order','technicians'));
    }
    public function update(Request $request, RepairOrder $repair, MarketplaceWalletService $walletService) {
        $data=$request->validate([
            'status'=>'sometimes|in:pending,assessment,in_repair,qc,completed,cancelled,delivered',
            'payment_status'=>'sometimes|in:unpaid,paid,refunded',
            'assigned_user_id'=>['nullable','integer',Rule::exists('users','id')->where('user_type','repairer')],
            'workshop_id'=>'nullable|exists:workshops,id',
            'service_location'=>'sometimes|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'customer_name'=>'nullable|string|max:255',
            'customer_phone'=>'nullable|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'customer_notes'=>'nullable|string',
            'assessment_fee'=>'nullable|numeric|decimal:0,2|min:0|max:999999999999999.99',
            'repair_cost'=>'nullable|numeric|decimal:0,2|min:0|max:999999999999999.99',
            'completed_at'=>'nullable|date',
            'received_at'=>'nullable|date'
        ]);
        DB::transaction(function () use ($repair,$data,$walletService): void {
            $lockedOrder=RepairOrder::query()->lockForUpdate()->findOrFail($repair->id);
            $previousPaymentStatus=$lockedOrder->payment_status;
            $paymentStatus=$data['payment_status'] ?? $previousPaymentStatus;
            if ($previousPaymentStatus==='refunded' && $paymentStatus!=='refunded') {
                throw ValidationException::withMessages(['payment_status'=>'وضعیت استرداد نهایی است و قابل بازگشت نیست.']);
            }
            if ($paymentStatus==='refunded' && !in_array($previousPaymentStatus,['paid','refunded'],true)) {
                throw ValidationException::withMessages(['payment_status'=>'فقط سفارش پرداخت‌شده قابل استرداد است.']);
            }
            if ($previousPaymentStatus==='paid' && $paymentStatus==='unpaid') {
                throw ValidationException::withMessages(['payment_status'=>'برای سفارش پرداخت‌شده، وضعیت را مستردشده کنید.']);
            }
            if (($data['status'] ?? $lockedOrder->status)==='cancelled' && $paymentStatus==='paid') {
                throw ValidationException::withMessages(['payment_status'=>'برای لغو سفارش پرداخت‌شده، ابتدا وجه را مسترد کنید.']);
            }

            if (MarketplaceCommission::where('repair_order_id',$lockedOrder->id)->exists()) {
                foreach (['assessment_fee','repair_cost'] as $costField) {
                    if (array_key_exists($costField,$data)
                        && number_format((float) $data[$costField],2,'.','')!==number_format((float) $lockedOrder->$costField,2,'.','')) {
                        throw ValidationException::withMessages([$costField=>'هزینه پس از ثبت تسویه قابل تغییر نیست.']);
                    }
                }
                if (array_key_exists('assigned_user_id',$data)
                    && (int) ($data['assigned_user_id'] ?? 0)!==(int) $lockedOrder->assigned_user_id) {
                    throw ValidationException::withMessages(['assigned_user_id'=>'مسئول سفارش پس از ثبت تسویه قابل تغییر نیست.']);
                }
            }

            $lockedOrder->update($data);
            if ($previousPaymentStatus==='paid' && $paymentStatus==='refunded') {
                $walletService->reverseRepairOrder($lockedOrder);
            } elseif ($paymentStatus==='paid' && $lockedOrder->status==='delivered') {
                $walletService->settleRepairOrder($lockedOrder);
            }
        });
        return back()->with('success','سفارش تعمیر بروزرسانی شد');
    }
}
