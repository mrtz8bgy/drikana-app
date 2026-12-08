<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
class HomeController extends Controller {
    public function index() {
        $categories = Category::where('is_active',true)->orderBy('sort_order')->get();
        $products = Product::where('status','published')->where('is_special',true)->with('variants')->take(12)->get();
        return view('shop.home', compact('categories','products'));
    }
}
