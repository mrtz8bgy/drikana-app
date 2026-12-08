@extends('layouts.app')
@section('title','ویرایش اسلایدر — DRIKANA')
@section('content')
<div class="card">
  <h2>✏️ ویرایش اسلایدر</h2>
  <form method="POST" action="{{ route('admin.sliders.update', $slider) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="form-group">
      <label>عنوان</label>
      <input type="text" name="title" value="{{ old('title', $slider->title) }}">
    </div>
    <div class="form-group">
      <label>زیرعنوان</label>
      <textarea name="subtitle" rows="3">{{ old('subtitle', $slider->subtitle) }}</textarea>
    </div>
    <div class="form-group">
      <label>تصویر فعلی</label><br>
      <img src="{{ $slider->imageUrl() ?? asset('images/article-gold-purity.jpg') }}" alt="Slider" style="width:120px;height:40px;object-fit:cover;border:1px solid var(--line);border-radius:6px;margin-bottom:8px">
      <label>تغییر تصویر</label>
      <input type="file" name="image" accept="image/*">
      <small>خالی بگذارید تا تصویر قبلی حفظ شود.</small>
    </div>
    <div class="form-group">
      <label>لینک (اختیاری)</label>
      <input type="text" name="link" value="{{ old('link', $slider->link) }}">
    </div>
    <div class="form-group">
      <label>ترتیب نمایش</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order) }}" min="0">
    </div>
    <div class="form-group">
      <label><input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}> فعال</label>
    </div>
    <button class="btn btn-gold" style="margin-top:12px">ذخیره تغییرات</button>
    <a class="btn btn-line" href="{{ route('admin.sliders.index') }}">لغو</a>
  </form>
</div>
@endsection
