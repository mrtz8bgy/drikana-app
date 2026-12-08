@extends('layouts.app')
@section('title','محصولات — DRIKANA')
@section('content')
<div class="sec-head"><h2>{{ request()->filled('category') ? 'محصولات دسته‌بندی‌شده' : 'همه محصولات' }}</h2><form method="GET" class="search-inline"><input type="hidden" name="category" value="{{ request('category') }}"><input name="q" value="{{ request('q') }}" placeholder="جستجو محصول..."><button class="btn btn-line">جستجو</button></form></div>
<nav class="shop-category-filter" aria-label="فیلتر دسته‌بندی محصولات">
  <a class="badge shop-all-categories-link" href="{{ route('shop.categories.index') }}">نمایش همه دسته‌بندی‌ها</a>
  @foreach($categories as $category)
    <a class="badge" href="{{ route('shop.index',['category'=>$category->id]) }}">{{ $category->name }}</a>
    @foreach($category->children as $child)
      <a class="badge child-category-filter" href="{{ route('shop.index',['category'=>$child->id]) }}">↳ {{ $child->name }}</a>
    @endforeach
  @endforeach
</nav>
<div class="grid grid-5">
@foreach($products as $p)
<a class="card prod-card" href="{{ route('shop.show',$p) }}">
  @if($p->featured_image)<img class="product-card-image" src="{{ asset('storage/'.$p->featured_image) }}" alt="{{ $p->title }}">@else<div class="art">💍</div>@endif
  <strong>{{ $p->title }}</strong><div><small>{{ $p->category?->parent ? $p->category->parent->name.' / ' : '' }}{{ $p->category?->name }}{{ $p->category ? ' · ' : '' }}{{ $p->karat }} عیار · {{ $p->weight }} گرم</small></div>
  <div class="price">{{ number_format($p->base_price ?: ($p->variants->first()?->price_override ?: 0)) }} تومان</div>
  @if(count((array)$p->colors))<div class="product-colors">@foreach(array_slice((array)$p->colors,0,4) as $color)<span title="{{ $color }}"></span>@endforeach</div>@endif
</a>
@endforeach
</div>{{ $products->links() }}
@endsection
