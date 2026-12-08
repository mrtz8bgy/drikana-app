@extends('layouts.app')
@section('title','فروشگاه طلا و جواهر — DRIKANA')
@section('content')
<div class="sec-head"><h2>دسته‌بندی‌ها</h2></div>
<div class="grid grid-4">
@foreach($categories as $c)
<div class="card cat-card"><div class="art">💎</div><strong>{{ $c->name }}</strong></div>
@endforeach
</div>
<div class="sec-head"><h2>محصولات ویژه</h2></div>
<div class="grid grid-5">
@foreach($products as $p)
<div class="card prod-card"><div class="art">💍</div>
<strong>{{ $p->title }}</strong><div><small>{{ $p->karat }} عیار · {{ $p->weight }} گرم</small></div>
<div class="price"> قیمت لحظه‌ای <span class="btn btn-gold" style="padding:4px 10px;font-size:12px">افزودن به سبد</span></div></div>
@endforeach
</div>
@endsection
