<?php
namespace App\Http\Controllers\Customer;
use App\Http\Controllers\Controller;
use App\Models\Product; use App\Models\ProductReview;
use Illuminate\Http\Request;
class ProductReviewController extends Controller {
    public function store(Request $request, Product $product) {
        $d=$request->validate(['rating'=>'required|integer|min:1|max:5','comment'=>'nullable|string|max:1000']);
        $review = ProductReview::updateOrCreate(
            ['user_id'=>$request->user()->id,'product_id'=>$product->id],
            array_merge($d,['is_approved'=>false])
        );
        \App\Models\Notification::notify(
            1, 'نظر جدید', "نظر جدید برای محصول {$product->title}", 'info',
            route('admin.reviews.index')
        );
        return redirect()->route('shop.show',$product)->with('success','نظر شما ثبت شد و پس از تایید نمایش داده می‌شود');
    }
    public function index(Product $product) {
        $reviews = ProductReview::where('product_id',$product->id)->where('is_approved',true)->with('user')->latest()->get();
        return view('products.reviews', compact('product','reviews'));
    }
}
