@extends('layouts.app')
@section('title','دسته جدید — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">کاتالوگ</span><h1>افزودن دسته کالا</h1></div><a class="btn btn-line" href="{{ route('marketplace.categories.index') }}">بازگشت</a></div>
<form method="POST" action="{{ route('marketplace.categories.store') }}" class="admin-form" enctype="multipart/form-data">@csrf
  <div class="admin-form-section"><div class="admin-form-grid">
    <div class="field"><label>نام دسته *</label><input name="name" value="{{ old('name') }}" required></div>
    <div class="field"><label>اسلاگ (اختیاری)</label><input name="slug" value="{{ old('slug') }}" placeholder="ring"></div>
    <div class="field field-wide"><label>توضیحات دسته</label><textarea name="description" rows="4" maxlength="3000">{{ old('description') }}</textarea></div>
    <div class="field"><label>دسته مادر</label><select name="parent_id"><option value="">دستهٔ اصلی</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('parent_id')==$category->id)>{{ $category->name }}</option>@endforeach</select></div>
    <div class="field"><label>ترتیب نمایش</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order',0) }}"></div>
    <div class="field field-wide"><label>تصویر دسته</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>فرمت JPG، PNG یا WebP؛ حداکثر ۴ مگابایت.</small></div>
    <div class="field check-field"><label>وضعیت</label><label class="switch-row"><input type="checkbox" name="is_active" value="1" checked><span>دسته فعال است</span></label></div>
  </div></div>
  <div class="form-actions"><a class="btn btn-line" href="{{ route('marketplace.categories.index') }}">انصراف</a><button class="btn btn-gold">ثبت دسته</button></div>
</form></div>
@endsection
