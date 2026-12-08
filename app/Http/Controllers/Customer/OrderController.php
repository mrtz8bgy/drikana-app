<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\RepairOrder;
use App\Models\Workshop;
class OrderController extends Controller {
    public function index(Request $request) {
        $orders=Order::where('user_id',$request->user()->id)->latest()->paginate(10);
        return view('customer.orders', compact('orders'));
    }
    public function show(Order $order) {
        if ($order->user_id!==auth()->id()) abort(403);
        $order->load('items.variant.product');
        return view('customer.order-show', compact('order'));
    }
    public function repairRequest(Request $request) {
        $workshops = Workshop::where('status','active')->get();
        return view('customer.repair-request', compact('workshops'));
    }
    public function repairStore(Request $request) {
        $d=$request->validate([
            'workshop_id'=>'nullable|exists:workshops,id',
            'title'=>'required|string',
            'description'=>'nullable|string',
            'problem_description'=>'required|string',
            'status'=>'in:pending,assessment',
            'received_at'=>'nullable|date',
            'due_date'=>'nullable|date',
            'customer_phone'=>'required|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'service_location'=>'required|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'images'=>'nullable|array|max:6',
            'images.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        if ($d['service_location']==='workshop' && empty($d['workshop_id'])) return back()->withInput()->withErrors(['workshop_id'=>'انتخاب کارگاه الزامی است.']);
        if ($d['service_location']==='customer' && empty($d['customer_address'])) return back()->withInput()->withErrors(['customer_address'=>'آدرس محل مشتری الزامی است.']);
        $images=[];
        if ($request->hasFile('images')) foreach ($request->file('images') as $image) $images[]=$image->store('repair-orders','public');
        $number = 'REP-'.now()->format('Y').'-'.str_pad(RepairOrder::count()+1,6,'0',STR_PAD_LEFT);
        $repair = RepairOrder::create(array_merge($d, [
            'repair_number'=>$number,
            'customer_id'=>$request->user()->id,
            'customer_name'=>$request->user()->name,
            'images'=>$images,
            'origin_certificate_id'=>null,
            'assessment_fee'=>0,
            'repair_cost'=>null,
            'completed_at'=>null,
        ]));
        return redirect()->route('customer.repair.requests.index')->with('success','درخواست تعمیر شما ثبت شد: '.$number);
    }
    public function repairRequestsIndex(Request $request) {
        $repairs = RepairOrder::where('customer_id',$request->user()->id)->with('workshop')->latest()->paginate(10);
        return view('customer.repair-requests', compact('repairs'));
    }
}
