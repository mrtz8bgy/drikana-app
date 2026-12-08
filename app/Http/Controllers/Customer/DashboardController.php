<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request; use App\Models\Order;
class DashboardController extends Controller {
    public function index(Request $request) {
        $orders=Order::where('user_id',$request->user()->id)->latest()->limit(5)->get();
        $total=Order::where('user_id',$request->user()->id)->where('payment_status','paid')->sum('total');
        return view('customer.dashboard', compact('orders','total'));
    }
}
