@extends('layouts.app')
@section('title','شناسنامه {{$certificate->origin_id}} — DRIKANA')
@section('content')
<h1>شناسنامه کالا</h1>
<div class="grid grid-4">
  <div class="card"><div class="art">🆔</div><strong>شماره شناسانه</strong><div class="price" style="font-size:16px;letter-spacing:2px;font-family:monospace">{{ $certificate->origin_id }}</div></div>
  <div class="card"><div class="art">🔢</div><strong>سریال</strong><div class="price">{{ $certificate->serial }}</div></div>
  <div class="card"><div class="art">💎</div><strong>محصول</strong><div>{{ $certificate->product?->title ?? '—' }}</div></div>
  <div class="card"><div class="art">⚖️</div><strong>وزن</strong><div class="price">{{ $certificate->weight }} گرم</div></div>
  <div class="card"><div class="art">📊</div><strong>عیار</strong><div>{{ $certificate->karat ?? '—' }}</div></div>
  <div class="card"><div class="art">📋</div><strong>وضعیت</strong><div>{{ ['active'=>'فعال','transferred'=>'انتقال‌یافته','retired'=>'از رده خارج','lost'=>'مفقود'][$certificate->status] ?? 'نامشخص' }}</div></div>
  <div class="card"><div class="art">👤</div><strong>مالک فعلی</strong><div>{{ $certificate->currentOwner()?->owned_by_name ?? '—' }}</div></div>
  <div class="card"><div class="art">📅</div><strong>تاریخ صدور</strong><div>{{ $certificate->created_at?->format('Y/m/d H:i') }}</div></div>
</div>
<section class="certificate-lookup-result customer-certificate-incidents">
  <div class="certificate-lookup-result-heading">
    <div><span class="home-kicker">بررسی وضعیت کالا</span><h2>گزارش‌های مفقودی و سرقت</h2></div>
  </div>
  @forelse($activeLostStolenReports as $report)
    <div class="certificate-lookup-warning" role="alert">
      <strong>هشدار: برای این کالا گزارش {{ $report->incidentTypeLabel() }} ثبت شده است.</strong>
      <p>وضعیت گزارش: {{ $report->statusLabel() }}{{ $report->incident_date ? ' · تاریخ: '.$report->incident_date->format('Y/m/d') : '' }}</p>
      <span>پیش از هرگونه معامله، موضوع را با پشتیبانی پیگیری کنید.</span>
    </div>
  @empty
    <div class="certificate-lookup-clear" role="status">گزارش تأییدشدهٔ فعالی برای مفقودی یا سرقت این کالا وجود ندارد.</div>
  @endforelse
</section>
<div class="sec-head"><h2>کد QR شناسنامه</h2></div>
<div class="card" style="text-align:center;padding:30px">
  <img src="https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl={{ urlencode($certificate->origin_id) }}&choe=UTF-8" alt="QR Code" style="border:1px solid var(--line);border-radius:12px;padding:10px;background:var(--surface2)">
  <p style="margin-top:12px;font-size:13px;color:var(--ink-muted)">اسکن کنید برای بررسی اعتبار شناسانه</p>
</div>
<h2>تاریخچه مالکیت</h2>
<table>
<tr><th>مالک</th><th>نوع</th><th>روش حصول</th><th>تاریخ حصول</th></tr>
@forelse($certificate->ownerships as $o)
<tr><td>{{ $o->owned_by_name }}</td><td>{{ $o->owned_by_type }}</td><td>{{ $o->acquisition_method }}</td><td>{{ $o->acquired_at?->format('Y/m/d') }}</td></tr>
@empty
<tr><td colspan="4" style="text-align:center">هنوز سابقه‌ای برای مالکیت این شناسنامه ثبت نشده است.</td></tr>
@endforelse
</table>
<h2>تاریخچه انتقال‌ها</h2>
<table>
<tr><th>از</th><th>به</th><th>نوع</th><th>مبلغ</th><th>تاریخ</th></tr>
@forelse($certificate->transfers as $t)
<tr><td>{{ $t->fromUser?->name ?? $t->fromStore?->name ?? '—' }}</td><td>{{ $t->toUser?->name ?? $t->toStore?->name ?? '—' }}</td><td>{{ $t->transfer_type }}</td><td>{{ $t->price ?? '—' }} تومان</td><td>{{ $t->transferred_at?->format('Y/m/d H:i') }}</td></tr>
@empty
<tr><td colspan="5" style="text-align:center">هنوز انتقالی برای این شناسنامه ثبت نشده است.</td></tr>
@endforelse
</table>
<a class="btn btn-line" href="{{ route('customer.dashboard') }}">بازگشت به داشبورد ←</a>
@endsection
