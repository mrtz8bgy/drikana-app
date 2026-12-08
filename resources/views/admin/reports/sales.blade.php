@extends('layouts.app')
@section('title','گزارش فروش — DRIKANA')
@section('content')
<h1>گزارش فروش: {{ $from }} تا {{ $to }}</h1>
<div class="grid grid-4">
  <div class="card"><div class="art">💰</div><strong>مبلغ کل</strong><div class="price">{{ number_format($total) }} تومان</div></div>
  <div class="card"><div class="art">📦</div><strong>تعداد سفارشات</strong><div class="price">{{ $count }} سفارش</div></div>
  <div class="card"><div class="art">📊</div><strong>میانگین هر سفارش</strong><div class="price">{{ $count>0 ? number_format($total/$count) : 0 }} تومان</div></div>
  <div class="card"><div class="art">✅</div><strong>وضعیت</strong><div class="price">تایید شده</div></div>
</div>
<form method="GET" style="margin:20px 0">
  <label>از تاریخ</label><input name="date_from" type="date" value="{{ $from }}">
  <label>تا تاریخ</label><input name="date_to" type="date" value="{{ $to }}">
  <button class="btn btn-gold" style="margin-top:8px">نمایش گزارش</button>
</form>
<table>
<tr><th>شماره</th><th>تاریخ</th><th>کاربر</th><th>مبلغ</th><th>وضعیت پرداخت</th></tr>
@forelse($orders as $o)
<tr><td>#{{ $o->id }}</td><td>{{ $o->created_at?->format('Y/m/d H:i') }}</td><td>{{ $o->user->name ?? '—' }}</td><td>{{ number_format($o->total) }} تومان</td><td>{{ $o->payment_status }}</td></tr>
@empty
<tr><td colspan="5" style="text-align:center">سفارشی در این دوره یافت نشد.</td></tr>
@endforelse
</table>
<a class="btn btn-line" href="{{ route('admin.reports.index') }}">بازگشت ←</a>
