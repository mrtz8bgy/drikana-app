@extends('layouts.app')
@section('title','ویرایش دسته — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">کاتالوگ</span><h1>ویرایش دسته {{ $category->name }}</h1></div><a class="btn btn-line" href="{{ route('marketplace.categories.index') }}">بازگشت</a></div>
<form method="POST" action="{{ route('marketplace.categories.update',$category) }}" class="admin-form" enctype="multipart/form-data">@csrf @method('PUT')
  <div class="admin-form-section"><div class="admin-form-grid">
    <div class="field"><label>نام دسته *</label><input name="name" value="{{ old('name',$category->name) }}" required></div>
    <div class="field"><label>اسلاگ *</label><input name="slug" value="{{ old('slug',$category->slug) }}" required></div>
    <div class="field field-wide"><label>توضیحات دسته</label><textarea name="description" rows="4" maxlength="3000">{{ old('description',$category->description) }}</textarea></div>
    @if($category->children()->exists())
      <div class="field"><label>دسته مادر</label><input value="دستهٔ اصلی (دارای زیر‌دسته)" disabled></div>
    @else
      <div class="field"><label>دسته مادر</label><select name="parent_id"><option value="">دستهٔ اصلی</option>@foreach($categories as $item)<option value="{{ $item->id }}" @selected(old('parent_id',$category->parent_id)==$item->id)>{{ $item->name }}</option>@endforeach</select></div>
    @endif
    <div class="field"><label>ترتیب نمایش</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order',$category->sort_order) }}"></div>
    @if($category->image)<div class="field"><label>تصویر فعلی</label><img class="category-admin-image-preview" src="{{ $category->imageUrl() }}" alt="{{ $category->name }}"></div>@endif
    <div class="field field-wide"><label>تصویر جدید دسته</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>با انتخاب تصویر جدید، تصویر قبلی جایگزین می‌شود.</small></div>
    <div class="field check-field"><label>وضعیت</label><label class="switch-row"><input type="checkbox" name="is_active" value="1" {{ $category->is_active?'checked':'' }}><span>دسته فعال است</span></label></div>
  </div></div>
  <div class="form-actions"><a class="btn btn-line" href="{{ route('marketplace.categories.index') }}">انصراف</a><button class="btn btn-gold">ذخیره تغییرات</button></div>
</form></div>
@endsection
