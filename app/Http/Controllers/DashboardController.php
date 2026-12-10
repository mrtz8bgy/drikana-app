<?php
namespace App\Http\Controllers;
use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Http\Request;
class DashboardController extends Controller {
    public function index(Request $request) {
        $user = $request->user();
        return view('dashboard', ['user'=>$user,'permissions'=>$user->permissionSlugs()]);
    }
    public function home() {
        $featuredArticles = Article::published()->where('is_featured',true)->latest('published_at')->take(3)->get();
        if ($featuredArticles->isEmpty()) $featuredArticles = Article::published()->latest('published_at')->take(3)->get();
        $categories=Category::whereNull('parent_id')
            ->where('is_active',true)
            ->with(['children'=>fn($query)=>$query->where('is_active',true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->take(8)
            ->get();
        $featuredProducts=Product::where('status','published')
            ->where(fn($q)=>$q->where('is_featured',true)->orWhere('is_special',true))
            ->with('variants','category.parent')
            ->latest()
            ->take(5)
            ->get();
        return view('home',[
            'featuredArticles'=>$featuredArticles,
            'categories'=>$categories,
            'featuredProducts'=>$featuredProducts,
            'sliders'=>Slider::active()->get(),
            'marketPrices'=>Setting::marketPrices(),
        ]);
    }
}
