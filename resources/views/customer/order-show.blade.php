@extends('layouts.app')
@section('title','سفارش #{{ $order->id }} — DRIKANA')
@section('content')
@php
  $orderStatuses = ['pending'=>'در انتظار بررسی','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'];
  $paymentStatuses = ['unpaid'=>'پرداخت‌نشده','paid'=>'پرداخت‌شده','failed'=>'ناموفق','refunded'=>'مستردشده'];
@endphp
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">پیگیری خرید</span><h1>سفارش #{{ $order->id }}</h1><p>ثبت‌شده در {{ $order->created_at?->format('Y/m/d H:i') }}</p></div>
    <a class="btn btn-line" href="{{ route('customer.orders.index') }}">بازگشت به سفارش‌ها</a>
  </div>
  <div class="detail-grid">
    <div class="detail-card"><span>وضعیت ارسال</span><strong>{{ $orderStatuses[$order->status] ?? $order->status }}</strong></div>
    <div class="detail-card"><span>وضعیت پرداخت</span><strong>{{ $paymentStatuses[$order->payment_status] ?? $order->payment_status }}</strong></div>
    <div class="detail-card"><span>هزینه ارسال</span><strong>{{ number_format($order->shipping_cost) }} تومان</strong></div>
    <div class="detail-card"><span>مبلغ کل</span><strong>{{ number_format($order->total) }} تومان</strong></div>
  </div>
  <div class="admin-form-section">
    <div class="section-title"><strong>اطلاعات گیرنده و تحویل</strong><span>در صورت نیاز برای هماهنگی ارسال با پشتیبانی تماس بگیرید.</span></div>
    <div class="detail-list">
      <div><span>نام گیرنده</span><strong>{{ trim(($order->customer_first_name ?? '').' '.($order->customer_last_name ?? '')) ?: auth()->user()->name }}</strong></div>
      <div><span>شماره همراه</span><strong>{{ $order->customer_phone ?? auth()->user()->mobile ?? '—' }}</strong></div>
      <div><span>ایمیل</span><strong>{{ auth()->user()->email }}</strong></div>
      <div><span>استان و شهر</span><strong>{{ $order->province ?: '—' }}، {{ $order->city ?: '—' }}</strong></div>
      <div><span>کد پستی</span><strong>{{ $order->postal_code ?: '—' }}</strong></div>
      <div class="field-wide"><span>نشانی کامل</span><strong>{{ $order->address ?: '—' }}</strong></div>
    </div>
  </div>
  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>اقلام سفارش</strong><span>جمع کالاها: {{ number_format($order->subtotal) }} تومان</span></div>
    <div class="table-responsive">
      <table>
        <thead><tr><th>محصول</th><th>تعداد</th><th>قیمت واحد</th><th>مجموع</th></tr></thead>
        <tbody>
        @forelse($order->items as $item)
          <tr>
            <td>{{ $item->variant?->product?->title ?? 'محصول حذف‌شده' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->unit_price) }} تومان</td>
            <td>{{ number_format($item->unit_price * $item->quantity) }} تومان</td>
          </tr>
        @empty
          <tr><td colspan="4">اقلام سفارش موجود نیست.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
