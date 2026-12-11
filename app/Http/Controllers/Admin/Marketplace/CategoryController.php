<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories=Category::with('parent')->withCount('products')
            ->orderByRaw('COALESCE(parent_id, id)')
            ->orderBy('sort_order')
            ->paginate(20);
        return view('admin.marketplace.categories.index',compact('categories'));
    }

    public function create()
    {
        $categories=Category::whereNull('parent_id')->orderBy('sort_order')->get();
        return view('admin.marketplace.categories.create',compact('categories'));
    }

    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'slug'=>'nullable|string|max:255|unique:categories,slug',
            'description'=>'nullable|string|max:3000',
            'parent_id'=>['nullable',Rule::exists('categories','id')->whereNull('parent_id')],
            'sort_order'=>'nullable|integer|min:0',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $data['slug']=$data['slug']??(Str::slug($data['name']) ?: 'category-'.Str::uuid());
        $data['is_active']=$request->boolean('is_active');
        $data['sort_order']=$data['sort_order']??0;
        if ($request->hasFile('image')) {
            $data['image']=$request->file('image')->store('categories','public');
        }
        Category::create($data);
        return redirect()->route('marketplace.categories.index')->with('success','دسته کالا اضافه شد.');
    }

    public function edit(Category $category)
    {
        $categories=Category::whereNull('parent_id')->where('id','!=',$category->id)->orderBy('sort_order')->get();
        return view('admin.marketplace.categories.edit',compact('category','categories'));
    }

    public function update(Request $request, Category $category)
    {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'slug'=>'required|string|max:255|unique:categories,slug,'.$category->id,
            'description'=>'nullable|string|max:3000',
            'parent_id'=>['nullable',Rule::exists('categories','id')->whereNull('parent_id')],
            'sort_order'=>'nullable|integer|min:0',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        if ($category->children()->exists() && $request->filled('parent_id')) {
            return back()->withErrors(['parent_id'=>'دسته‌ای که زیر‌دسته دارد، نمی‌تواند زیر‌دستهٔ دستهٔ دیگری شود.'])->withInput();
        }
        $data['is_active']=$request->boolean('is_active');
        $data['sort_order']=$data['sort_order']??0;
        if ($request->hasFile('image')) {
            $newImage=$request->file('image')->store('categories','public');
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image']=$newImage;
        }
        $category->update($data);
        return redirect()->route('marketplace.categories.index')->with('success','دسته کالا به‌روزرسانی شد.');
    }

    public function destroy(Category $category)
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();
        return redirect()->route('marketplace.categories.index')->with('success','دسته کالا حذف شد.');
    }
}
