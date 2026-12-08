@extends('layouts.app')
@section('title','سفارشات — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">مدیریت فروشگاه</span><h1>سفارشات فروشگاه</h1><p>مشاهده مشخصات مشتری، وضعیت پرداخت و پیگیری ارسال</p></div>
  </div>
  <div class="table-card table-responsive">
    <table>
      <thead><tr><th>سفارش</th><th>مشتری و تماس</th><th>نشانی ارسال</th><th>وضعیت سفارش</th><th>پرداخت</th><th>مبلغ</th><th>عملیات</th></tr></thead>
      <tbody>
      @forelse($orders as $o)
        @php
          $orderStatuses = ['pending'=>'در انتظار بررسی','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'];
          $paymentStatuses = ['unpaid'=>'پرداخت‌نشده','paid'=>'پرداخت‌شده','failed'=>'ناموفق','refunded'=>'مستردشده'];
        @endphp
        <tr>
          <td><strong>#{{ $o->id }}</strong><small>{{ $o->created_at?->format('Y/m/d H:i') }} · {{ $o->items_count }} قلم</small></td>
          <td><strong>{{ trim(($o->customer_first_name ?? '').' '.($o->customer_last_name ?? '')) ?: ($o->user?->name ?? 'مشتری مهمان') }}</strong><small>{{ $o->customer_phone ?? $o->user?->mobile ?? 'شماره ثبت نشده' }}</small><small>{{ $o->user?->email ?? 'ایمیل ثبت نشده' }}</small></td>
          <td><strong>{{ $o->province }}{{ $o->province && $o->city ? '، ' : '' }}{{ $o->city }}</strong><small>{{ $o->address ?: 'نشانی ثبت نشده' }}{{ $o->postal_code ? ' · کدپستی '.$o->postal_code : '' }}</small></td>
          <td>{{ $orderStatuses[$o->status] ?? $o->status }}</td>
          <td>{{ $paymentStatuses[$o->payment_status] ?? $o->payment_status }}</td>
          <td><strong>{{ number_format($o->total) }} تومان</strong></td>
          <td><a class="action-btn" href="{{ route('marketplace.orders.show',$o) }}">جزئیات و مدیریت</a></td>
        </tr>
      @empty
        <tr><td colspan="7"><div class="empty-state"><strong>سفارشی ثبت نشده است</strong><span>پس از ثبت سفارش مشتریان، اطلاعات اینجا نمایش داده می‌شود.</span></div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  {{ $orders->links() }}
</div>
@endsection
