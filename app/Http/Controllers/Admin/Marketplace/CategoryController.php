<?php

namespace App\Http\Controllers\Admin\Marketplace;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories=Category::withCount('products')->orderBy('sort_order')->paginate(20);
        return view('admin.marketplace.categories.index',compact('categories'));
    }

    public function create()
    {
        $categories=Category::where('is_active',true)->orderBy('sort_order')->get();
        return view('admin.marketplace.categories.create',compact('categories'));
    }

    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'slug'=>'nullable|string|max:255|unique:categories,slug',
            'parent_id'=>'nullable|exists:categories,id',
            'sort_order'=>'nullable|integer|min:0',
        ]);
        $data['slug']=$data['slug']??Str::slug($data['name']);
        $data['is_active']=$request->boolean('is_active');
        $data['sort_order']=$data['sort_order']??0;
        Category::create($data);
        return redirect()->route('marketplace.categories.index')->with('success','دسته کالا اضافه شد.');
    }

    public function edit(Category $category)
    {
        $categories=Category::where('is_active',true)->where('id','!=',$category->id)->orderBy('sort_order')->get();
        return view('admin.marketplace.categories.edit',compact('category','categories'));
    }

    public function update(Request $request, Category $category)
    {
        $data=$request->validate([
            'name'=>'required|string|max:255',
            'slug'=>'required|string|max:255|unique:categories,slug,'.$category->id,
            'parent_id'=>'nullable|exists:categories,id',
            'sort_order'=>'nullable|integer|min:0',
        ]);
        $data['is_active']=$request->boolean('is_active');
        $data['sort_order']=$data['sort_order']??0;
        $category->update($data);
        return redirect()->route('marketplace.categories.index')->with('success','دسته کالا به‌روزرسانی شد.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('marketplace.categories.index')->with('success','دسته کالا حذف شد.');
    }
}
