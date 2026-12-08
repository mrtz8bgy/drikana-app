<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\CustomerAddress;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
class CartController extends Controller {
    public function index() {
        $cart = $this->getCart(); $cart->load('items.variant.product');
        $defaultAddress = auth()->check()
            ? CustomerAddress::where('user_id', auth()->id())->where('is_default', true)->first()
            : null;
        return view('shop.cart', compact('cart', 'defaultAddress'));
    }
    public function store(Request $request) {
        $request->validate(['variant_id'=>'required|exists:product_variants,id','quantity'=>'integer|min:1']);
        $cart = $this->getCart();
        $variant=ProductVariant::whereKey($request->variant_id)->where('is_active',true)->firstOrFail();
        $item = CartItem::firstOrCreate(['cart_id'=>$cart->id,'variant_id'=>$request->variant_id],['quantity'=>0]);
        $item->increment('quantity',$request->quantity??1);
        return back()->with('success','محصول به سبد خرید اضافه شد.');
    }
    public function update(Request $request, CartItem $item) {
        $this->ensureOwnsItem($item);
        $request->validate(['quantity'=>'required|integer|min:0']);
        if ($request->integer('quantity') === 0) $item->delete();
        else $item->update(['quantity'=>$request->integer('quantity')]);
        return back()->with('success','سبد خرید به‌روزرسانی شد.');
    }
    public function destroy(CartItem $item) {
        $this->ensureOwnsItem($item);
        $item->delete();
        return back()->with('success','محصول از سبد حذف شد.');
    }
    private function getCart() {
        $cart = auth()->check()
            ? Cart::firstOrCreate(['user_id'=>auth()->id()])
            : Cart::firstOrCreate(['session_id'=>session()->getId()]);
        return $cart;
    }
    private function ensureOwnsItem(CartItem $item): void {
        $cart=$this->getCart();
        abort_unless((int)$item->cart_id === (int)$cart->id,403);
    }
}
