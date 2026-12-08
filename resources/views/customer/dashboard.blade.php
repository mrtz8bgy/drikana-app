@extends('layouts.app')
@section('title','پنل مشتری — DRIKANA')
@section('content')
<h2>پنل مشتری</h2>
<div class="grid grid-4">
  <div class="card"><div class="art">📦</div><strong>سفارش‌های اخیر</strong><div class="price">{{ count($orders) }} سفارش</div></div>
  <div class="card"><div class="art">💰</div><strong>مبلغ کل خرید</strong><div class="price">{{ number_format($total ?? 0) }} تومان</div></div>
  <div class="card"><div class="art">📍</div><strong>آدرس‌ها</strong><div class="price">{{ \App\Models\CustomerAddress::where('user_id',auth()->id())->count() }} آدرس</div></div>
  <div class="card"><div class="art">❤️</div><strong>علاقه‌مندی‌ها</strong><div class="price">{{ \App\Models\Wishlist::where('user_id',auth()->id())->count() }} محصول</div></div>
</div>
<div class="sec-head"><h2>سفارش‌های اخیر</h2><a class="btn btn-gold" href="{{ route('customer.orders.index') }}">مشاهده همه ←</a></div>
<table>
<tr><th>شماره</th><th>تاریخ</th><th>وضعیت</th><th>پرداخت</th><th>مجموع</th></tr>
@forelse($orders as $o)
<tr><td>#{{ $o->id }}</td><td>{{ $o->created_at?->format('Y/m/d') }}</td><td>{{ $o->status }}</td><td>{{ $o->payment_status }}</td><td>{{ number_format($o->total) }} تومان</td></tr>
@empty
<tr><td colspan="5" style="text-align:center">سفارشی ثبت نشده است.</td></tr>
@endforelse
</table>
@endsection
