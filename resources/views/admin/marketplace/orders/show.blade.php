@extends('layouts.app')
@section('title','مدیریت سفارش #'.$order->id.' — DRIKANA')
@section('content')
@php
  $orderStatuses = ['pending'=>'در انتظار بررسی','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'];
  $paymentStatuses = ['unpaid'=>'پرداخت‌نشده','paid'=>'پرداخت‌شده','failed'=>'ناموفق','refunded'=>'مستردشده'];
@endphp
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">مدیریت فروشگاه</span><h1>سفارش #{{ $order->id }}</h1><p>ثبت‌شده در {{ $order->created_at?->format('Y/m/d H:i') }}</p></div>
    <a class="btn btn-line" href="{{ route('marketplace.orders.index') }}">بازگشت به سفارش‌ها</a>
  </div>
  <div class="admin-form-section">
    <div class="section-title"><strong>مشخصات گیرنده و نشانی تحویل</strong><span>برای هماهنگی و ارسال کالای درخواستی</span></div>
    <div class="detail-list">
      <div><span>نام و نام خانوادگی</span><strong>{{ trim(($order->customer_first_name ?? '').' '.($order->customer_last_name ?? '')) ?: ($order->user?->name ?? 'مشتری مهمان') }}</strong></div>
      <div><span>شماره همراه</span><strong>{{ $order->customer_phone ?? $order->user?->mobile ?? 'ثبت نشده' }}</strong></div>
      <div><span>ایمیل</span><strong>{{ $order->user?->email ?? 'ثبت نشده' }}</strong></div>
      <div><span>استان و شهر</span><strong>{{ $order->province ?: '—' }}، {{ $order->city ?: '—' }}</strong></div>
      <div><span>کد پستی</span><strong>{{ $order->postal_code ?: '—' }}</strong></div>
      <div class="field-wide"><span>نشانی کامل</span><strong>{{ $order->address ?: 'نشانی ثبت نشده' }}</strong></div>
    </div>
  </div>
  <div class="admin-form-section" style="margin-top:14px">
    <div class="section-title"><strong>اقلام سفارش</strong><span>مجموع کالاها: {{ number_format($order->subtotal) }} تومان</span></div>
    <div class="table-responsive">
      <table>
        <thead><tr><th>محصول</th><th>ویژگی</th><th>تعداد</th><th>قیمت واحد</th><th>جمع</th></tr></thead>
        <tbody>
        @forelse($order->items as $item)
          <tr>
            <td>{{ $item->variant?->product?->title ?? 'محصول حذف‌شده' }}</td>
            <td>{{ $item->variant?->size ? 'سایز '.$item->variant->size : '—' }}{{ $item->variant?->weight ? ' · '.$item->variant->weight.' گرم' : '' }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ number_format($item->unit_price) }} تومان</td>
            <td>{{ number_format($item->unit_price * $item->quantity) }} تومان</td>
          </tr>
        @empty
          <tr><td colspan="5">اقلام سفارش موجود نیست.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    <div class="detail-list" style="margin-top:12px">
      <div><span>هزینه ارسال</span><strong>{{ number_format($order->shipping_cost) }} تومان</strong></div>
      <div><span>مالیات</span><strong>{{ number_format($order->tax) }} تومان</strong></div>
      <div><span>مبلغ کل سفارش</span><strong>{{ number_format($order->total) }} تومان</strong></div>
    </div>
  </div>
  <form class="admin-form-section" method="POST" action="{{ route('marketplace.orders.update',$order) }}" style="margin-top:14px">
    @csrf @method('PUT')
    <div class="section-title"><strong>وضعیت پرداخت و ارسال</strong><span>وضعیت به‌روز شده در پنل مشتری نیز نمایش داده می‌شود.</span></div>
    <div class="admin-form-grid">
      <div class="field">
        <label for="status">وضعیت سفارش / ارسال</label>
        <select id="status" name="status" required>
          @foreach($orderStatuses as $value=>$label)<option value="{{ $value }}" @selected(old('status',$order->status)===$value)>{{ $label }}</option>@endforeach
        </select>
      </div>
      <div class="field">
        <label for="payment_status">وضعیت پرداخت</label>
        <select id="payment_status" name="payment_status" required>
          @foreach($paymentStatuses as $value=>$label)<option value="{{ $value }}" @selected(old('payment_status',$order->payment_status)===$value)>{{ $label }}</option>@endforeach
        </select>
      </div>
      <div class="field">
        <label for="shipping_cost">هزینه ارسال (تومان)</label>
        <input id="shipping_cost" name="shipping_cost" type="number" min="0" step="1" value="{{ old('shipping_cost',$order->shipping_cost) }}" required>
      </div>
    </div>
    <div class="form-actions"><button class="btn btn-gold" type="submit">ذخیره وضعیت و هزینه</button></div>
  </form>
</div>
@endsection
