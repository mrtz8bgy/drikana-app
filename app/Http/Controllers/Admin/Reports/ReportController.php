<?php
namespace App\Http\Controllers\Admin\Reports;
use App\Http\Controllers\Controller;
use App\Models\Report; use App\Models\Order; use App\Models\User;
use App\Models\Product; use App\Models\DailyStat;
use Illuminate\Http\Request;
class ReportController extends Controller {
    public function index(Request $request) {
        $reports = Report::with('generatedBy')->latest()->paginate(10);
        return view('admin.reports.index', compact('reports'));
    }
    public function sales(Request $request) {
        $from = $request->date_from ?? now()->subMonth()->startOfMonth()->format('Y-m-d');
        $to   = $request->date_to ?? now()->endOfMonth()->format('Y-m-d');
        $orders = Order::whereBetween('created_at',[$from.' 00:00:00',$to.' 23:59:59'])->where('payment_status','paid')->with('user')->get();
        $total = $orders->sum('total');
        $count = $orders->count();
        $report = Report::create([
            'title'=>'گزارش فروش '.$from.' تا '.$to,
            'type'=>'sales','period_from'=>$from,'period_to'=>$to,
            'total_amount'=>$total,'record_count'=>$count,
            'generated_by'=>auth()->id(),
            'data'=>['orders_count'=>$count,'total_amount'=>$total,'from'=>$from,'to'=>$to]
        ]);
        return view('admin.reports.sales', compact('report','orders','from','to','total','count'));
    }
    public function products(Request $request) {
        $products = Product::with('variants.inventory')->orderBy('views','desc')->paginate(10);
        return view('admin.reports.products', compact('products'));
    }
    public function customers(Request $request) {
        $customers = User::withCount('orders')->orderBy('orders_count','desc')->paginate(10);
        return view('admin.reports.customers', compact('customers'));
    }
    public function dashboard(Request $request) {
        $today = now()->format('Y-m-d');
        $stat = DailyStat::where('date',$today)->first();
        $totalSales = Order::where('payment_status','paid')->sum('total');
        $todaySales = Order::where('payment_status','paid')->whereDate('created_at',$today)->sum('total');
        $totalOrders = Order::count();
        $totalCustomers = User::where('user_type','customer')->count();
        $lowStock = \App\Models\ProductVariant::whereHas('inventory', fn($q)=>$q->where('quantity','<=',5))->count();
        return view('admin.reports.dashboard', compact('stat','totalSales','todaySales','totalOrders','totalCustomers','lowStock'));
    }
    public function store(Request $request) {
        $d=$request->validate(['title'=>'required|string','type'=>'required|in:sales,products,customers,orders,inventory','period_from'=>'nullable|date','period_to'=>'nullable|date']);
        $report=Report::create(array_merge($d,['generated_by'=>auth()->id(),'total_amount'=>0,'record_count'=>0]));
        return redirect()->route('admin.reports.index')->with('success','گزارش ثبت شد');
    }
    public function destroy(Report $report) { $report->delete(); return back()->with('success','گزارش حذف شد'); }
}
