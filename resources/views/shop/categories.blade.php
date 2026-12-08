@extends('layouts.app')
@section('title','همهٔ دسته‌بندی‌ها — DRIKANA')
@section('content')
<div class="shop-categories-page">
  <div class="shop-categories-heading">
    <div><span class="home-kicker">انتخاب و خرید</span><h1>نمایش همهٔ دسته‌بندی‌ها</h1><p>دستهٔ موردنظر را انتخاب کنید تا محصولات مرتبط نمایش داده شوند.</p></div>
    <a class="btn btn-line" href="{{ route('shop.index') }}">بازگشت به فروشگاه</a>
  </div>
  <div class="shop-categories-list">
    @foreach($categories as $category)
      <section class="shop-category-group">
        <a class="shop-category-parent" href="{{ route('shop.index',['category'=>$category->id]) }}">
          <img src="{{ $category->imageUrl() }}" alt="" loading="lazy">
          <strong>{{ $category->name }}</strong>
          <span>مشاهدهٔ محصولات <b aria-hidden="true">←</b></span>
        </a>
        @if($category->children->isNotEmpty())
          <div class="shop-category-children" aria-label="زیر دسته‌های {{ $category->name }}">
            @foreach($category->children as $child)
              <a class="shop-category-child" href="{{ route('shop.index',['category'=>$child->id]) }}">{{ $child->name }} <span aria-hidden="true">←</span></a>
            @endforeach
          </div>
        @endif
      </section>
    @endforeach
  </div>
</div>
@endsection
