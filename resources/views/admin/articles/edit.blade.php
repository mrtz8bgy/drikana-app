@extends('layouts.app')
@section('title','ویرایش مقاله — DRIKANA')
@section('content')
<h1>ویرایش مقاله</h1>
<form method="POST" action="{{ route('admin.articles.update',$article) }}" enctype="multipart/form-data">@csrf @method('PUT')
<label>عنوان مقاله</label><input name="title" value="{{ $article->title }}" required>
<label>دسته‌بندی</label><select name="category_id"><option value="">بدون دسته</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $article->category_id==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select>
<label>خلاصه</label><textarea name="excerpt" rows="2">{{ $article->excerpt }}</textarea>
<label>متن کامل مقاله</label><textarea name="body" rows="8" required>{{ $article->body }}</textarea>
<label>تصویر کاور جدید</label><input type="file" name="cover" accept="image/*">
<label>وضعیت</label><select name="status"><option value="draft" {{ $article->status==='draft'?'selected':'' }}>پیش‌نویس</option><option value="published" {{ $article->status==='published'?'selected':'' }}>منتشرشده</option></select>
<label>عنوان سئو</label><input name="seo_title" value="{{ $article->seo_title }}">
<label>توضیح سئو</label><input name="seo_description" value="{{ $article->seo_description }}">
<label><input type="checkbox" name="is_featured" value="1" style="width:auto" {{ $article->is_featured?'checked':'' }}> مقاله ویژه</label>
<button class="btn btn-gold" style="margin-top:12px">ذخیره تغییرات</button></form>
@endsection
