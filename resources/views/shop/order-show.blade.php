@extends('layouts.app')
@section('title','سفارش #{{ $order->id }} — DRIKANA')
@section('content')
@php
  $orderStatuses = ['pending'=>'در انتظار بررسی','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'];
  $paymentStatuses = ['unpaid'=>'پرداخت‌نشده','paid'=>'پرداخت‌شده','failed'=>'ناموفق','refunded'=>'مستردشده'];
@endphp
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">پیگیری خرید</span><h1>سفارش #{{ $order->id }}</h1><p>وضعیت سفارش: {{ $orderStatuses[$order->status] ?? $order->status }} · پرداخت: {{ $paymentStatuses[$order->payment_status] ?? $order->payment_status }}</p></div>
    <a class="btn btn-line" href="{{ route('shop.index') }}">بازگشت به خرید</a>
  </div>
  <div class="detail-grid">
    <div class="detail-card"><span>وضعیت ارسال</span><strong>{{ $orderStatuses[$order->status] ?? $order->status }}</strong></div>
    <div class="detail-card"><span>وضعیت پرداخت</span><strong>{{ $paymentStatuses[$order->payment_status] ?? $order->payment_status }}</strong></div>
    <div class="detail-card"><span>هزینه ارسال</span><strong>{{ number_format($order->shipping_cost) }} تومان</strong></div>
    <div class="detail-card"><span>مبلغ کل</span><strong>{{ number_format($order->total) }} تومان</strong></div>
  </div>
  <div class="admin-form-section">
    <div class="section-title"><strong>مشخصات تحویل</strong><span>{{ trim(($order->customer_first_name ?? '').' '.($order->customer_last_name ?? '')) }}</span></div>
    <p>{{ $order->customer_phone }} · {{ $order->province }}، {{ $order->city }} · {{ $order->address }} · کدپستی {{ $order->postal_code }}</p>
  </div>
  <div class="admin-form-section" style="margin-top:14px">
    <div class="table-responsive">
      <table><thead><tr><th>محصول</th><th>تعداد</th><th>قیمت</th></tr></thead><tbody>
      @foreach($order->items as $item)
        <tr><td>{{ $item->variant?->product?->title ?? 'محصول حذف‌شده' }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->unit_price * $item->quantity) }} تومان</td></tr>
      @endforeach
      <tr><td colspan="2"><strong>جمع کل</strong></td><td>{{ number_format($order->total) }} تومان</td></tr>
      </tbody></table>
    </div>
  </div>
</div>
@endsection
