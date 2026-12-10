<?php
namespace App\Http\Controllers\Admin\Marketplace;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MarketplaceWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class OrderController extends Controller {
    public function index() {
        $orders = Order::with('user')->withCount('items')->latest()->paginate(15);
        return view('admin.marketplace.orders.index', compact('orders'));
    }

    public function show(Order $order) {
        $order->load(['user', 'items.variant.product']);
        return view('admin.marketplace.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, MarketplaceWalletService $walletService) {
        $data = $request->validate([
            'status'=>'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status'=>'required|in:unpaid,paid,failed,refunded',
            'shipping_cost'=>'required|numeric|min:0|max:999999999999.99',
        ]);
        DB::transaction(function () use ($order, $data, $walletService): void {
            $lockedOrder=Order::query()->lockForUpdate()->findOrFail($order->id);
            $previousPaymentStatus=$lockedOrder->payment_status;
            if ($previousPaymentStatus==='refunded' && $data['payment_status']!=='refunded') {
                throw ValidationException::withMessages(['payment_status'=>'وضعیت استرداد نهایی است و قابل بازگشت نیست.']);
            }
            if ($data['payment_status']==='refunded' && $previousPaymentStatus!=='paid' && $previousPaymentStatus!=='refunded') {
                throw ValidationException::withMessages(['payment_status'=>'فقط سفارش پرداخت‌شده قابل استرداد است.']);
            }
            if ($previousPaymentStatus==='paid' && in_array($data['payment_status'],['unpaid','failed'],true)) {
                throw ValidationException::withMessages(['payment_status'=>'برای سفارش پرداخت‌شده، وضعیت را به‌جای پرداخت‌نشده یا ناموفق مستردشده کنید.']);
            }

            $lockedOrder->update(array_merge($data, [
                'total'=>(float)$lockedOrder->subtotal + (float)$lockedOrder->tax + (float)$data['shipping_cost'],
            ]));

            if ($previousPaymentStatus!=='paid' && $data['payment_status']==='paid') {
                $payment=Payment::where('order_id',$lockedOrder->id)->latest()->first();
                if ($payment) {
                    $payment->update(['status'=>'paid','amount'=>$lockedOrder->total]);
                } else {
                    Payment::create([
                        'order_id'=>$lockedOrder->id,
                        'gateway'=>'manual',
                        'amount'=>$lockedOrder->total,
                        'status'=>'paid',
                        'idempotency_key'=>'ADMIN-PAID-ORDER-'.$lockedOrder->id,
                    ]);
                }
                $walletService->settlePaidOrder($lockedOrder);
            } elseif ($previousPaymentStatus==='paid' && $data['payment_status']==='refunded') {
                Payment::where('order_id',$lockedOrder->id)->where('status','paid')->update(['status'=>'refunded']);
                $walletService->reversePaidOrder($lockedOrder);
            }
        });

        return back()->with('success','وضعیت سفارش و اطلاعات ارسال به‌روزرسانی شد.');
    }
}
