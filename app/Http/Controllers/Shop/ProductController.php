<?php
namespace App\Http\Controllers\Shop;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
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
        $validated = $request->validate([
            'sort' => 'nullable|in:newest,cheapest,most_expensive,best_selling',
        ]);
        $sort = $validated['sort'] ?? 'newest';
        $productsQuery = Product::where('status','published')
            ->with([
                'variants' => fn($query) => $query->where('is_active',true)->orderBy('price_override'),
                'category.parent',
            ])
            ->when($request->filled('q'),fn($query)=>$query->where('title','like','%'.$request->q.'%'))
            ->when($request->filled('category'),function($query) use ($request) {
                $categoryId=$request->integer('category');
                $query->whereIn('category_id',Category::query()
                    ->select('id')
                    ->where('is_active',true)
                    ->where(function($categories) use ($categoryId) {
                        $categories->where('id',$categoryId)->orWhere('parent_id',$categoryId);
                    }));
            });

        if (in_array($sort, ['cheapest','most_expensive'], true)) {
            $direction = $sort === 'cheapest' ? 'ASC' : 'DESC';
            $priceExpression = 'COALESCE(NULLIF(products.base_price, 0), (SELECT MIN(product_variants.price_override) FROM product_variants WHERE product_variants.product_id = products.id AND product_variants.is_active = 1))';
            $productsQuery
                ->orderByRaw('CASE WHEN '.$priceExpression.' IS NULL THEN 1 ELSE 0 END ASC')
                ->orderByRaw($priceExpression.' '.$direction);
        } elseif ($sort === 'best_selling') {
            $productsQuery->orderByDesc(
                OrderItem::query()
                    ->selectRaw('COALESCE(SUM(order_items.quantity), 0)')
                    ->join('orders', 'orders.id', '=', 'order_items.order_id')
                    ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
                    ->whereColumn('product_variants.product_id', 'products.id')
                    ->where('orders.payment_status', 'paid')
            );
        } else {
            $productsQuery->orderByDesc('products.created_at');
        }

        $products = $productsQuery
            ->orderByDesc('products.id')
            ->paginate(12)
            ->withQueryString();
        $selectedCategory = $request->filled('category')
            ? Category::where('is_active',true)->find($request->integer('category'))
            : null;

        return view('shop.products', compact('products','sort','selectedCategory'));
    }
    public function show(Product $product) {
        $product->incrementView();
        $product->load('variants.inventory','store','category.parent','reviews.user');
        $relatedProductsQuery=Product::where('status','published')
            ->where('id','!=',$product->id)
            ->with([
                'variants'=>fn($query)=>$query->where('is_active',true)->orderBy('price_override'),
                'category.parent',
            ]);
        if ($product->category_id) {
            $relatedProductsQuery->where('category_id',$product->category_id);
        } else {
            $relatedProductsQuery->where(fn($query)=>$query->where('is_featured',true)->orWhere('is_special',true));
        }
        $relatedProducts=$relatedProductsQuery->latest()->take(8)->get();

        return view('shop.product-show', compact('product','relatedProducts'));
    }
}
