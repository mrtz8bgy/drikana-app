@extends('layouts.app')
@section('title','اسلایدر جدید — DRIKANA')
@section('content')
<div class="card">
  <h2>➕ اسلایدر جدید</h2>
  <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label>عنوان</label>
      <input type="text" name="title" placeholder="مثلاً: تخفیف ویژه عید">
    </div>
    <div class="form-group">
      <label>زیرعنوان</label>
      <textarea name="subtitle" rows="3" placeholder="متن کوتاه در اسلایدر"></textarea>
    </div>
    <div class="form-group">
      <label>تصویر اسلایدر *</label>
      <input type="file" name="image" accept="image/*" required>
      <small>اندازهٔ پیشنهادی: ۱۹۲۰×۶۰۰ پیکسل</small>
    </div>
    <div class="form-group">
      <label>لینک (اختیاری)</label>
      <input type="text" name="link" placeholder="/shop یا https://drikana.test">
    </div>
    <div class="form-group">
      <label>ترتیب نمایش</label>
      <input type="number" name="sort_order" value="0" min="0">
    </div>
    <div class="form-group">
      <label><input type="checkbox" name="is_active" value="1" checked> فعال</label>
    </div>
    <button class="btn btn-gold" style="margin-top:12px">افزودن اسلایدر</button>
    <a class="btn btn-line" href="{{ route('admin.sliders.index') }}">لغو</a>
  </form>
</div>
@endsection
