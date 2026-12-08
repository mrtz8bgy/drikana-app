@extends('layouts.app')
@section('title','مقاله جدید — DRIKANA')
@section('content')
<h1>ثبت مقاله جدید</h1>
<form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">@csrf
<label>عنوان مقاله</label><input name="title" required>
<label>دسته‌بندی</label><select name="category_id"><option value="">بدون دسته</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
<label>خلاصه</label><textarea name="excerpt" rows="2"></textarea>
<label>متن کامل مقاله</label><textarea name="body" rows="8" required></textarea>
<label>تصویر کاور</label><input type="file" name="cover" accept="image/*">
<label>وضعیت</label><select name="status"><option value="draft">پیش‌نویس</option><option value="published">منتشرشده</option></select>
<label>عنوان سئو</label><input name="seo_title">
<label>توضیح سئو</label><input name="seo_description">
<label><input type="checkbox" name="is_featured" value="1" style="width:auto"> مقاله ویژه صفحه اصلی</label>
<button class="btn btn-gold" style="margin-top:12px">ذخیره مقاله</button></form>
@endsection
