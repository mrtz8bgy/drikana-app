<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function index(Request $request) {
        $categories = Category::where('is_active',true)->get();
        $products = Product::where('status','published')
            ->with('variants','category')
            ->when($request->filled('q'),fn($query)=>$query->where('title','like','%'.$request->q.'%'))
            ->when($request->filled('category'),fn($query)=>$query->where('category_id',$request->integer('category')))
            ->latest()->paginate(12)->withQueryString();
        return view('shop.products', compact('categories','products'));
    }
    public function show(Product $product) {
        $product->incrementView();
        $product->load('variants.inventory','store','category','reviews.user');
        return view('shop.product-show', compact('product'));
    }
}
