<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
class WishlistController extends Controller {
    public function index(Request $request) {
        $items=Wishlist::where('user_id',$request->user()->id)->with('product')->get();
        return view('customer.wishlist', compact('items'));
    }
    public function store(Request $request) {
        $request->validate(['product_id'=>'required|exists:products,id']);
        Wishlist::firstOrCreate(['user_id'=>$request->user()->id,'product_id'=>$request->product_id]);
        return back()->with('success','به لیست علاقه‌مندی‌ها اضافه شد');
    }
    public function destroy(Wishlist $item) {
        if ($item->user_id!==auth()->id()) abort(403);
        $item->delete(); return back()->with('success','حذف شد');
    }
}
