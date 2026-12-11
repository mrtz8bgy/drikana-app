@extends('layouts.app')
@section('title','محصولات — DRIKANA')
@section('content')
<div class="sec-head">
  <div class="shop-category-intro">
    <h2>{{ $selectedCategory?->name ?? (request()->filled('category') ? 'محصولات دسته‌بندی‌شده' : 'همه محصولات') }}</h2>
    @if($selectedCategory?->description)<p>{{ $selectedCategory->description }}</p>@endif
  </div>
  <form method="GET" class="search-inline"><input type="hidden" name="category" value="{{ request('category') }}"><input type="hidden" name="sort" value="{{ $sort }}"><input name="q" value="{{ request('q') }}" placeholder="جستجو محصول..."><button class="btn btn-line">جستجو</button></form>
</div>
<form method="GET" class="search-inline shop-search-inline" aria-label="مرتب‌سازی محصولات">
  @if(request()->filled('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
  @if(request()->filled('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
  <select name="sort" aria-label="مرتب‌سازی محصولات">
    <option value="newest" @selected($sort === 'newest')>تاریخ (جدیدترین)</option>
    <option value="cheapest" @selected($sort === 'cheapest')>ارزان‌ترین</option>
    <option value="most_expensive" @selected($sort === 'most_expensive')>گران‌ترین</option>
    <option value="best_selling" @selected($sort === 'best_selling')>پرفروش‌ترین</option>
  </select>
  <button class="btn btn-line" type="submit">اعمال مرتب‌سازی</button>
</form>
<div class="grid grid-5">
@foreach($products as $p)
<a class="card prod-card" href="{{ route('shop.show',$p) }}">
  @if($p->featured_image)<img class="product-card-image" src="{{ asset('storage/'.$p->featured_image) }}" alt="{{ $p->title }}">@else<div class="art">◇</div>@endif
  @php
    $listPrice=(float)($p->base_price ?: ($p->variants->first()?->price_override ?: 0));
    $discountActive=$p->isDiscountActive();
    $categoryLabel=($p->category?->parent ? $p->category->parent->name.' / ' : '').($p->category?->name ?? '');
    $specifications=collect([
      (float)$p->karat > 0 ? $p->karat.' عیار' : null,
      (float)$p->weight > 0 ? $p->weight.' گرم' : null,
    ])->filter()->implode(' · ');
  @endphp
  <strong>{{ $p->title }}</strong><div><small>{{ $categoryLabel }}{{ $categoryLabel && $specifications ? ' · ' : '' }}{{ $specifications ?: ($categoryLabel ? '' : 'اطلاعات محصول در حال تکمیل است') }}</small></div>
  @if($listPrice <= 0)
    <div class="price">قیمت پس از تکمیل اطلاعات</div>
  @elseif($discountActive)
    <div class="price product-price-sale"><del>{{ number_format($listPrice) }} تومان</del><strong>{{ number_format($p->priceAfterDiscount($listPrice)) }} تومان</strong></div>
  @else
    <div class="price">{{ number_format($listPrice) }} تومان</div>
  @endif
  @if(count((array)$p->colors))<div class="product-colors">@foreach(array_slice((array)$p->colors,0,4) as $color)<span title="{{ $color }}"></span>@endforeach</div>@endif
</a>
@endforeach
</div>{{ $products->onEachSide(1)->links('shop.pagination') }}
@endsection
