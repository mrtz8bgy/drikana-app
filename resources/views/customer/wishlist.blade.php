@extends('layouts.app')
@section('title','لیست علاقه‌مندی‌ها — DRIKANA')
@section('content')
<h2>لیست علاقه‌مندی‌ها</h2>
@if($items->count())
<div class="grid grid-5">
@foreach($items as $item)
@php $p=$item->product; @endphp
<div class="card prod-card"><div class="art">💍</div><strong>{{ $p->title }}</strong><div class="price">{{ number_format($p->variants->first()?->price_override ?? 0) }} تومان</div>
<form method="POST" action="{{ route('customer.wishlist.destroy',$item) }}" style="display:inline;margin-top:8px">@csrf @method('DELETE')<button class="btn btn-line" style="padding:4px 10px">حذف</button></form></div>
@endforeach
</div>
@else
<div class="alert alert-ok">لیست علاقه‌مندی‌های شما خالی است.</div>
@endif
<a class="btn btn-gold" href="{{ route('shop.index') }}">بازگشت به خرید</a>
@endsection
