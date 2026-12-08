<?php
namespace App\Http\Controllers\Admin\Production;
use App\Http\Controllers\Controller;
use App\Models\RepairOrder; use App\Models\Workshop; use App\Models\User; use App\Models\OriginCertificate;
use Illuminate\Http\Request;
class RepairOrderController extends Controller {
    public function index(Request $request) {
        $orders = RepairOrder::with('workshop','customer','assignedUser','certificate')->latest()->paginate(15);
        return view('admin.production.repair-orders.index', compact('orders'));
    }
    public function create() {
        $workshops = Workshop::where('status','active')->get();
        $customers = User::where('user_type','customer')->get();
        $certs = OriginCertificate::where('status','active')->get();
        $technicians = User::whereIn('user_type',['admin','store-manager','customer'])->orderBy('name')->get();
        return view('admin.production.repair-orders.create', compact('workshops','customers','certs','technicians'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'workshop_id'=>'nullable|exists:workshops,id',
            'customer_id'=>'nullable|exists:users,id',
            'assigned_user_id'=>'nullable|exists:users,id',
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
            'assessment_fee'=>'nullable|numeric',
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
    public function show(RepairOrder $order) {
        $order->load('workshop','customer','certificate','qc');
        $technicians=User::orderBy('name')->get();
        return view('admin.production.repair-orders.show', compact('order','technicians'));
    }
    public function update(Request $request, RepairOrder $order) {
        $d=$request->validate([
            'status'=>'sometimes|in:pending,assessment,in_repair,qc,completed,cancelled,delivered',
            'assigned_user_id'=>'nullable|exists:users,id',
            'workshop_id'=>'nullable|exists:workshops,id',
            'service_location'=>'sometimes|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'customer_name'=>'nullable|string|max:255',
            'customer_phone'=>'nullable|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'customer_notes'=>'nullable|string',
            'repair_cost'=>'nullable|numeric',
            'completed_at'=>'nullable|date',
            'received_at'=>'nullable|date'
        ]);
        $order->update($d);
        return back()->with('success','سفارش تعمیر بروزرسانی شد');
    }
}
