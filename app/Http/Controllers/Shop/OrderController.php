<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MarketplaceWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class OrderController extends Controller {
    public function store(Request $request, MarketplaceWalletService $walletService) {
        $data = $request->validate([
            'customer_first_name'=>'required|string|max:100',
            'customer_last_name'=>'required|string|max:100',
            'customer_phone'=>'required|string|max:30',
            'province'=>'required|string|max:100',
            'city'=>'required|string|max:100',
            'postal_code'=>'required|string|max:20',
            'address'=>'required|string|max:2000',
        ]);
        $cart = auth()->check()
            ? Cart::with('items.variant.product')->firstOrCreate(['user_id'=>auth()->id()])
            : Cart::with('items.variant.product')->firstOrCreate(['session_id'=>session()->getId()]);
        if (!$cart->items->count()) return back()->withErrors('سبد خالی است');
        $subtotal=0; $items=[];
        foreach($cart->items as $ci) {
            $price=(float)$ci->unit_price; $subtotal += $price*$ci->quantity;
            $items[]=['variant_id'=>$ci->variant_id,'quantity'=>$ci->quantity,'unit_price'=>$price];
        }
        $order = DB::transaction(function () use ($cart, $items, $subtotal, $data, $walletService) {
            $order = Order::create(array_merge($data, [
                'user_id'=>auth()->id(),
                'status'=>'processing',
                'payment_status'=>'paid',
                'subtotal'=>$subtotal,
                'total'=>$subtotal,
                'address'=>$data['address'],
                'price_snapshot'=>['items'=>$items],
            ]));
            foreach ($items as $item) {
                $order->items()->create($item);
            }
            Payment::create([
                'order_id'=>$order->id,
                'gateway'=>'mock',
                'amount'=>$subtotal,
                'status'=>'paid',
                'idempotency_key'=>'PAY-'.$order->id,
            ]);
            $walletService->settlePaidOrder($order);
            $cart->items()->delete();

            return $order;
        });
        return redirect()->route('order.show',$order)->with('success','سفارش با موفقیت ثبت شد');
    }
    public function show(Order $order) {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items.variant.product');
        return view('shop.order-show', compact('order'));
    }
}
