@extends('layouts.app')
@section('title','خدمات — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">خدمات تخصصی</span><h1>خدمات DRIKANA</h1><p>ارائه خدمات با کیفیت و شناسنامه دیجیتال</p></div></div>
  <div class="cms-content"><p>{{ $content }}</p></div>
  <div class="grid grid-4">
    <div class="card cat-card"><div class="art">💎</div><strong>تعمیر و بازسازی</strong><small>بازسازی، پولیش و نگهداری</small></div>
    <div class="card cat-card"><div class="art">🧪</div><strong>کنترل عیار و وزن</strong><small>اعتبارسنجی فنی کالا</small></div>
    <div class="card cat-card"><div class="art">📜</div><strong>شناسنامه دیجیتال</strong><small>رهگیری و ثبت مالکیت</small></div>
    <div class="card cat-card"><div class="art">🔒</div><strong>گواهی اصالت</strong><small>اطلاعات تأییدشده DRIKANA</small></div>
  </div>
</div>
@endsection
