<?php
namespace App\Http\Controllers;
use App\Models\Article;
use App\Models\Category;
use App\Models\OrderItem;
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
        $productRelations=[
            'variants'=>fn($query)=>$query->where('is_active',true)->orderBy('price_override'),
            'category.parent',
        ];
        $featuredProducts=Product::where('status','published')
            ->where(fn($q)=>$q->where('is_featured',true)->orWhere('is_special',true))
            ->with($productRelations)
            ->latest()
            ->take(8)
            ->get();
        $paidSellingProductIds=OrderItem::query()
            ->join('orders','orders.id','=','order_items.order_id')
            ->join('product_variants','product_variants.id','=','order_items.variant_id')
            ->where('orders.payment_status','paid')
            ->select('product_variants.product_id')
            ->groupBy('product_variants.product_id');
        $bestSellingProducts=Product::where('status','published')
            ->whereIn('products.id',$paidSellingProductIds)
            ->with($productRelations)
            ->orderByDesc(
                OrderItem::query()
                    ->selectRaw('COALESCE(SUM(order_items.quantity), 0)')
                    ->join('orders','orders.id','=','order_items.order_id')
                    ->join('product_variants','product_variants.id','=','order_items.variant_id')
                    ->whereColumn('product_variants.product_id','products.id')
                    ->where('orders.payment_status','paid')
            )
            ->orderByDesc('products.created_at')
            ->take(8)
            ->get();
        $now=now();
        $discountedProducts=Product::where('status','published')
            ->where('discount_percent','>',0)
            ->where(fn($query)=>$query->whereNull('discount_starts_at')->orWhere('discount_starts_at','<=',$now))
            ->where(fn($query)=>$query->whereNull('discount_ends_at')->orWhere('discount_ends_at','>=',$now))
            ->with($productRelations)
            ->orderByDesc('discount_percent')
            ->latest()
            ->take(8)
            ->get();
        return view('home',[
            'featuredArticles'=>$featuredArticles,
            'categories'=>$categories,
            'featuredProducts'=>$featuredProducts,
            'bestSellingProducts'=>$bestSellingProducts,
            'discountedProducts'=>$discountedProducts,
            'sliders'=>Slider::active()->get(),
            'marketPrices'=>Setting::marketPrices(),
        ]);
    }
}
