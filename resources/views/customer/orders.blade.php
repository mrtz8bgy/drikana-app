@extends('layouts.app')
@section('title','تاریخچه سفارشات — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">حساب کاربری</span><h1>سفارش‌های من</h1><p>وضعیت پرداخت و مراحل ارسال سفارش‌ها را پیگیری کنید.</p></div>
    <a class="btn btn-line" href="{{ route('shop.index') }}">بازگشت به فروشگاه</a>
  </div>
  <div class="table-card table-responsive">
    <table>
      <thead><tr><th>شماره سفارش</th><th>تاریخ ثبت</th><th>وضعیت ارسال</th><th>پرداخت</th><th>مبلغ کل</th><th></th></tr></thead>
      <tbody>
      @forelse($orders as $o)
        @php
          $orderStatuses = ['pending'=>'در انتظار بررسی','processing'=>'در حال پردازش','shipped'=>'ارسال شده','delivered'=>'تحویل شده','cancelled'=>'لغو شده'];
          $paymentStatuses = ['unpaid'=>'پرداخت‌نشده','paid'=>'پرداخت‌شده','failed'=>'ناموفق','refunded'=>'مستردشده'];
        @endphp
        <tr>
          <td><strong>#{{ $o->id }}</strong></td>
          <td>{{ $o->created_at?->format('Y/m/d H:i') }}</td>
          <td>{{ $orderStatuses[$o->status] ?? $o->status }}</td>
          <td>{{ $paymentStatuses[$o->payment_status] ?? $o->payment_status }}</td>
          <td><strong>{{ number_format($o->total) }} تومان</strong></td>
          <td><a class="action-btn" href="{{ route('customer.orders.show',$o) }}">جزئیات سفارش</a></td>
        </tr>
      @empty
        <tr><td colspan="6"><div class="empty-state"><strong>سفارشی ثبت نشده است</strong><span>پس از خرید، سفارش شما در این بخش نمایش داده می‌شود.</span></div></td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  {{ $orders->links() }}
</div>
@endsection
