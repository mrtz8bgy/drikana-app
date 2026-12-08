<?php
namespace App\Http\Controllers\Admin\Reviews;
use App\Http\Controllers\Controller;
use App\Models\ProductReview;
use Illuminate\Http\Request;
class ReviewController extends Controller {
    public function index(Request $request) {
        $reviews = ProductReview::with('user','product')->latest()->paginate(15);
        return view('admin.reviews.index', compact('reviews'));
    }
    public function update(Request $request, ProductReview $review) {
        $request->validate(['is_approved'=>'boolean']);
        $review->update(['is_approved'=>$request->boolean('is_approved')]);
        return back()->with('success','نظر بروزرسانی شد');
    }
    public function destroy(ProductReview $review) { $review->delete(); return back()->with('success','نظر حذف شد'); }
}
