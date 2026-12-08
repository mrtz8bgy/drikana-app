<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function categories() {
        $categories=Category::whereNull('parent_id')
            ->where('is_active',true)
            ->with(['children'=>fn($query)=>$query->where('is_active',true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('shop.categories',compact('categories'));
    }

    public function index(Request $request) {
        $categories = Category::whereNull('parent_id')
            ->where('is_active',true)
            ->with(['children'=>fn($query)=>$query->where('is_active',true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();
        $products = Product::where('status','published')
            ->with('variants','category.parent')
            ->when($request->filled('q'),fn($query)=>$query->where('title','like','%'.$request->q.'%'))
            ->when($request->filled('category'),function($query) use ($request) {
                $categoryId=$request->integer('category');
                $query->whereIn('category_id',Category::query()
                    ->select('id')
                    ->where('is_active',true)
                    ->where(function($categories) use ($categoryId) {
                        $categories->where('id',$categoryId)->orWhere('parent_id',$categoryId);
                    }));
            })
            ->latest()->paginate(12)->withQueryString();
        return view('shop.products', compact('categories','products'));
    }
    public function show(Product $product) {
        $product->incrementView();
        $product->load('variants.inventory','store','category.parent','reviews.user');
        return view('shop.product-show', compact('product'));
    }
}
