<?php
namespace App\Http\Controllers\Admin\Marketplace;
use App\Http\Controllers\Controller;
use App\Models\Category; use App\Models\Product;
use App\Models\VendorStore; use App\Models\ProductVariant;
use App\Models\Inventory; use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller {
    public function index() { $products=Product::with('category.parent','store')->paginate(15); return view('admin.marketplace.products.index', compact('products')); }
    public function create() {
        return view('admin.marketplace.products.create', [
            'categories'=>Category::with('parent')->where('is_active',true)->orderByRaw('COALESCE(parent_id,id)')->orderBy('sort_order')->get(),
            'stores'=>VendorStore::where('status','active')->orderBy('name')->get(),
        ]);
    }
    public function store(Request $request) {
        $d=$request->validate([
            'title'=>'required|string|max:255',
            'slug'=>'required|string|max:255|unique:products,slug',
            'sku'=>'nullable|string|max:100|unique:products,sku',
            'description'=>'nullable|string',
            'short_description'=>'nullable|string|max:500',
            'base_price'=>'nullable|numeric|min:0',
            'discount_percent'=>'nullable|numeric|gt:0|lt:100',
            'discount_starts_at'=>'nullable|date',
            'discount_ends_at'=>'nullable|date|after:discount_starts_at',
            'stock_quantity'=>'nullable|integer|min:0',
            'material'=>'nullable|string|max:255',
            'gemstone'=>'nullable|string|max:255',
            'dimensions'=>'nullable|string|max:255',
            'care_info'=>'nullable|string',
            'colors'=>'nullable|array',
            'featured_image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gallery'=>'nullable|array',
            'gallery.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'category_id'=>'nullable|exists:categories,id',
            'vendor_store_id'=>'nullable|exists:vendor_stores,id',
            'karat'=>'required|numeric|min:1|max:24',
            'weight'=>'required|numeric|min:0',
            'labor_fee_percent'=>'nullable|numeric|min:0',
            'profit_percent'=>'nullable|numeric|min:0',
            'status'=>'required|in:draft,published',
            'is_special'=>'nullable|boolean',
            'is_featured'=>'nullable|boolean',
        ]);
        if (empty($d['discount_percent'])) {
            $d['discount_percent']=null;
            $d['discount_starts_at']=null;
            $d['discount_ends_at']=null;
        }
        $d['is_special']=$request->boolean('is_special');
        $d['is_featured']=$request->boolean('is_featured');
        $d['colors']=$request->input('colors',[]);
        if ($request->hasFile('featured_image')) {
            $d['featured_image']=$request->file('featured_image')->store('products','public');
        }
        $gallery=[];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $gallery[]=$file->store('products/gallery','public');
            }
        }
        $d['gallery']=$gallery;
        $product=Product::create($d);
        if ($request->filled('variant_size') || $request->filled('variant_price') || $request->filled('variant_quantity')) {
            $variant=ProductVariant::create([
                'product_id'=>$product->id,
                'size'=>$request->input('variant_size'),
                'weight'=>$request->input('variant_weight',$d['weight']),
                'sku'=>'VAR-'.$product->id.'-'.time(),
                'price_override'=>$request->input('variant_price',$d['base_price']),
                'is_active'=>true,
            ]);
            Inventory::create(['variant_id'=>$variant->id,'quantity'=>(int)$request->input('variant_quantity',$d['stock_quantity']??0),'reserved'=>0]);
        }
        return redirect()->route('marketplace.products.show',$product)->with('success','محصول با موفقیت ثبت شد.');
    }
    public function show(Product $product) {
        $product->load('category','store','variants.inventory','reviews.user');
        return view('admin.marketplace.products.show',compact('product'));
    }
    public function edit(Product $product) {
        return view('admin.marketplace.products.edit',[
            'product'=>$product,
            'categories'=>Category::with('parent')->where('is_active',true)->orderByRaw('COALESCE(parent_id,id)')->orderBy('sort_order')->get(),
            'stores'=>VendorStore::where('status','active')->orderBy('name')->get(),
        ]);
    }
    public function update(Request $request, Product $product) {
        $d=$request->validate([
            'title'=>'required|string|max:255',
            'slug'=>'required|string|max:255|unique:products,slug,'.$product->id,
            'sku'=>'nullable|string|max:100|unique:products,sku,'.$product->id,
            'description'=>'nullable|string',
            'short_description'=>'nullable|string|max:500',
            'base_price'=>'nullable|numeric|min:0',
            'discount_percent'=>'nullable|numeric|gt:0|lt:100',
            'discount_starts_at'=>'nullable|date',
            'discount_ends_at'=>'nullable|date|after:discount_starts_at',
            'stock_quantity'=>'nullable|integer|min:0',
            'material'=>'nullable|string|max:255',
            'gemstone'=>'nullable|string|max:255',
            'dimensions'=>'nullable|string|max:255',
            'care_info'=>'nullable|string',
            'colors'=>'nullable|array',
            'featured_image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gallery'=>'nullable|array',
            'gallery.*'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'category_id'=>'nullable|exists:categories,id',
            'vendor_store_id'=>'nullable|exists:vendor_stores,id',
            'karat'=>'required|numeric|min:1|max:24',
            'weight'=>'required|numeric|min:0',
            'labor_fee_percent'=>'nullable|numeric|min:0',
            'profit_percent'=>'nullable|numeric|min:0',
            'status'=>'required|in:draft,published',
            'is_special'=>'nullable|boolean',
            'is_featured'=>'nullable|boolean',
        ]);
        if (empty($d['discount_percent'])) {
            $d['discount_percent']=null;
            $d['discount_starts_at']=null;
            $d['discount_ends_at']=null;
        }
        $d['is_special']=$request->boolean('is_special');
        $d['is_featured']=$request->boolean('is_featured');
        $d['colors']=$request->input('colors',[]);
        if ($request->hasFile('featured_image')) {
            if ($product->featured_image) Storage::disk('public')->delete($product->featured_image);
            $d['featured_image']=$request->file('featured_image')->store('products','public');
        }
        if ($request->hasFile('gallery')) {
            foreach ((array)$product->gallery as $old) Storage::disk('public')->delete($old);
            $gallery=[];
            foreach ($request->file('gallery') as $file) $gallery[]=$file->store('products/gallery','public');
            $d['gallery']=$gallery;
        }
        $product->update($d);
        return redirect()->route('marketplace.products.show',$product)->with('success','محصول به‌روزرسانی شد.');
    }
    public function destroy(Product $product) {
        $product->delete();
        return redirect()->route('marketplace.products.index')->with('success','محصول حذف شد.');
    }
}
