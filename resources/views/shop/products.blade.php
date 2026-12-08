@extends('layouts.app')
@section('title','محصولات — DRIKANA')
@section('content')
<div class="sec-head"><h2>همه محصولات</h2><form method="GET" class="search-inline"><input name="q" value="{{ request('q') }}" placeholder="جستجو محصول..."><button class="btn btn-line">جستجو</button></form></div>
<div class="shop-category-filter">@foreach($categories as $category)<a class="badge" href="{{ route('shop.index',['category'=>$category->id]) }}">{{ $category->name }}</a>@endforeach</div>
<div class="grid grid-5">
@foreach($products as $p)
<a class="card prod-card" href="{{ route('shop.show',$p) }}">
  @if($p->featured_image)<img class="product-card-image" src="{{ asset('storage/'.$p->featured_image) }}" alt="{{ $p->title }}">@else<div class="art">💍</div>@endif
  <strong>{{ $p->title }}</strong><div><small>{{ $p->karat }} عیار · {{ $p->weight }} گرم</small></div>
  <div class="price">{{ number_format($p->base_price ?: ($p->variants->first()?->price_override ?: 0)) }} تومان</div>
  @if(count((array)$p->colors))<div class="product-colors">@foreach(array_slice((array)$p->colors,0,4) as $color)<span title="{{ $color }}"></span>@endforeach</div>@endif
</a>
@endforeach
</div>{{ $products->links() }}
@endsection
