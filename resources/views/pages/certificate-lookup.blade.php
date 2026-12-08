@extends('layouts.app')
@section('title','استعلام شناسنامه — DRIKANA')
@section('content')
<div class="certificate-lookup-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">اصالت کالا</span><h1>استعلام شناسنامهٔ طلا و جواهر</h1><p>شمارهٔ سریال درج‌شده روی شناسنامه را وارد کنید.</p></div>
    <a class="btn btn-line" href="{{ route('tracking.index') }}">بازگشت به رهگیری</a>
  </div>
  <form class="certificate-lookup-form" method="POST" action="{{ route('certificates.lookup.search') }}">
    @csrf
    <label for="certificate-serial">شمارهٔ سریال شناسنامه</label>
    <div class="certificate-lookup-input">
      <input id="certificate-serial" name="serial" value="{{ old('serial') }}" dir="ltr" autocomplete="off" maxlength="255" placeholder="DRK-THR-025-018-000001" required>
      <button class="btn btn-gold" type="submit">استعلام</button>
    </div>
  </form>

  @if(isset($searched))
    @if($certificate)
      <section class="certificate-lookup-result" aria-live="polite">
        <div class="certificate-lookup-result-heading">
          <div><span class="home-kicker">نتیجهٔ استعلام</span><h2>شناسنامه در سامانه پیدا شد</h2></div>
          <span class="status-chip {{ $certificate->status === 'active' ? 'success' : 'neutral' }}">{{ $statusLabel }}</span>
        </div>
        @if($hasVerifiedLostStolenReport)
          <div class="certificate-lookup-warning" role="alert">برای این شناسنامه گزارش بررسی‌شدهٔ مفقودی یا سرقت ثبت شده است. پیش از هرگونه معامله، با پشتیبانی تماس بگیرید.</div>
        @endif
        <dl class="certificate-lookup-details">
          <div><dt>شمارهٔ سریال</dt><dd dir="ltr">{{ $certificate->serial }}</dd></div>
          <div><dt>شناسهٔ شناسنامه</dt><dd dir="ltr">{{ $certificate->origin_id }}</dd></div>
          <div><dt>محصول</dt><dd>{{ $certificate->product?->title ?? '—' }}</dd></div>
          <div><dt>دسته‌بندی</dt><dd>{{ $certificate->category?->name ?? '—' }}</dd></div>
          <div><dt>عیار</dt><dd>{{ $certificate->karat ? $certificate->karat.' عیار' : '—' }}</dd></div>
          <div><dt>وزن</dt><dd>{{ $certificate->weight ? $certificate->weight.' گرم' : '—' }}</dd></div>
          <div><dt>نام سازنده</dt><dd>{{ $certificate->manufacturer_name ?: '—' }}</dd></div>
          <div><dt>نشان / عیارکوب</dt><dd>{{ $certificate->hallmark ?: '—' }}</dd></div>
          <div><dt>تاریخ تولید</dt><dd>{{ $certificate->manufacturing_date?->format('Y/m/d') ?? '—' }}</dd></div>
        </dl>
        <p class="certificate-lookup-note">این نتیجه فقط مشخصات ثبت‌شدهٔ شناسنامه را نشان می‌دهد و جایگزین بررسی فیزیکی کالا نیست.</p>
      </section>
    @else
      <div class="certificate-lookup-not-found" role="status">
        شناسنامه‌ای با این شمارهٔ سریال پیدا نشد. شماره را بررسی و دوباره وارد کنید.
      </div>
    @endif
  @endif
</div>
@endsection
