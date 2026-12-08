<?php
namespace App\Http\Controllers\Admin\Production;
use App\Http\Controllers\Controller;
use App\Models\ProductionOrder; use App\Models\Workshop; use App\Models\User; use App\Models\ProductVariant;
use App\Models\QcInspection; use Illuminate\Http\Request;
class ProductionOrderController extends Controller {
    public function index(Request $request) {
        $orders = ProductionOrder::with('workshop','customer','assignedUser')->latest()->paginate(15);
        return view('admin.production.production-orders.index', compact('orders'));
    }
    public function create() {
        $workshops = Workshop::where('status','active')->get();
        $customers = User::where('user_type','customer')->get();
        $variants = ProductVariant::with('product')->get();
        $technicians = User::whereIn('user_type',['admin','store-manager','customer'])->orderBy('name')->get();
        return view('admin.production.production-orders.create', compact('workshops','customers','variants','technicians'));
    }
    public function store(Request $request) {
        $d=$request->validate([
            'workshop_id'=>'nullable|exists:workshops,id',
            'customer_id'=>'nullable|exists:users,id',
            'assigned_user_id'=>'nullable|exists:users,id',
            'product_variant_id'=>'nullable|exists:product_variants,id',
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'customer_name'=>'required_without:customer_id|string|max:255',
            'customer_phone'=>'required|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'service_location'=>'required|in:workshop,customer',
            'karat'=>'nullable|numeric',
            'weight'=>'nullable|numeric',
            'quantity'=>'integer|min:1',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'customer_notes'=>'nullable|string',
            'status'=>'in:pending,in_production,qc,completed,cancelled,delivered',
            'estimated_cost'=>'nullable|numeric',
            'due_date'=>'nullable|date',
            'images'=>'nullable|array|max:6',
            'images.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $images=[];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) $images[]=$image->store('production-orders','public');
        }
        $d['images']=$images;
        if ($d['service_location']==='customer' && empty($d['customer_address'])) {
            return back()->withInput()->withErrors(['customer_address'=>'برای انجام در محل مشتری، آدرس الزامی است.']);
        }
        if ($d['service_location']==='workshop' && empty($d['workshop_id'])) {
            return back()->withInput()->withErrors(['workshop_id'=>'برای انجام در کارگاه، انتخاب کارگاه الزامی است.']);
        }
        $number = 'PRD-'.now()->format('Y').'-'.str_pad(ProductionOrder::count()+1,6,'0',STR_PAD_LEFT);
        $order = ProductionOrder::create(array_merge($d,['order_number'=>$number]));
        return redirect()->route('production.orders.show',$order)->with('success','سفارش ساخت ثبت شد: '.$number);
    }
    public function show(ProductionOrder $order) {
        $order->load('workshop','customer','variant','qc');
        $technicians=User::orderBy('name')->get();
        return view('admin.production.production-orders.show', compact('order','technicians'));
    }
    public function update(Request $request, ProductionOrder $order) {
        $d=$request->validate([
            'status'=>'sometimes|in:pending,in_production,qc,completed,cancelled,delivered',
            'assigned_user_id'=>'nullable|exists:users,id',
            'workshop_id'=>'nullable|exists:workshops,id',
            'service_location'=>'sometimes|in:workshop,customer',
            'scheduled_start'=>'nullable|date',
            'scheduled_end'=>'nullable|date|after_or_equal:scheduled_start',
            'customer_name'=>'nullable|string|max:255',
            'customer_phone'=>'nullable|string|max:30',
            'customer_address'=>'nullable|string|max:2000',
            'customer_notes'=>'nullable|string',
            'final_cost'=>'nullable|numeric',
            'completed_at'=>'nullable|date',
            'started_at'=>'nullable|date'
        ]);
        $order->update($d);
        return back()->with('success','سفارش ساخت بروزرسانی شد');
    }
}
