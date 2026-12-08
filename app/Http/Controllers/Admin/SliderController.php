<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->paginate(15);
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'link' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sliders', 'public');
            $data['image'] = basename($path);
        }

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        Slider::create($data);

        return redirect()->route('admin.sliders.index')->with('success', 'اسلایدر با موفقیت افزوده شد.');
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'link' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($slider->image && \Storage::disk('public')->exists('sliders/'.$slider->image)) {
                \Storage::disk('public')->delete('sliders/'.$slider->image);
            }
            $path = $request->file('image')->store('sliders', 'public');
            $data['image'] = basename($path);
        }

        $data['sort_order'] = $data['sort_order'] ?? $slider->sort_order;
        $data['is_active'] = $request->boolean('is_active');

        $slider->update($data);

        return redirect()->route('admin.sliders.index')->with('success', 'اسلایدر به‌روزرسانی شد.');
    }

    public function destroy(Slider $slider)
    {
        if ($slider->image && \Storage::disk('public')->exists('sliders/'.$slider->image)) {
            \Storage::disk('public')->delete('sliders/'.$slider->image);
        }
        $slider->delete();

        return redirect()->route('admin.sliders.index')->with('success', 'اسلایدر حذف شد.');
    }
}
