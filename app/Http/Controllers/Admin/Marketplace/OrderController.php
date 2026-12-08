<?php
namespace App\Http\Controllers\Admin\Marketplace;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
class OrderController extends Controller {
    public function index() {
        $orders = Order::with('user')->withCount('items')->latest()->paginate(15);
        return view('admin.marketplace.orders.index', compact('orders'));
    }

    public function show(Order $order) {
        $order->load(['user', 'items.variant.product']);
        return view('admin.marketplace.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order) {
        $data = $request->validate([
            'status'=>'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status'=>'required|in:unpaid,paid,failed,refunded',
            'shipping_cost'=>'required|numeric|min:0|max:999999999999.99',
        ]);
        $order->update(array_merge($data, [
            'total'=>(float)$order->subtotal + (float)$order->tax + (float)$data['shipping_cost'],
        ]));

        return back()->with('success','وضعیت سفارش و اطلاعات ارسال به‌روزرسانی شد.');
    }
}
