@extends('layouts.app')
@section('title','داشبورد reports — DRIKANA')
@section('content')
<h1>داشبورد آنالیتیکس</h1>
<div class="grid grid-4">
  <div class="card"><div class="art">💰</div><strong>فروش کل</strong><div class="price">{{ number_format($totalSales ?? 0) }} تومان</div></div>
  <div class="card"><div class="art">📅</div><strong>فروش امروز</strong><div class="price">{{ number_format($todaySales ?? 0) }} تومان</div></div>
  <div class="card"><div class="art">📦</div><strong>تعداد سفارشات</strong><div class="price">{{ $totalOrders }} سفارش</div></div>
  <div class="card"><div class="art">👥</div><strong>مشتریان</strong><div class="price">{{ $totalCustomers }} نفر</div></div>
</div>
<div class="sec-head"><h2>موجودی کم</h2></div>
<div class="alert {{ $lowStock > 0 ? 'alert-err' : 'alert-ok' }}">
  تعداد محصولات با موجودی کمتر از ۵ عدد: <strong>{{ $lowStock }}</strong>
  @if($lowStock > 0)لطفاً انبار را بروزرسانی کنید.@elseهمه محصولات موجودی کافی دارند.@endif
</div>
<a class="btn btn-line" href="{{ route('admin.reports.index') }}">مشاهده همه گزارش‌ها ←</a>
