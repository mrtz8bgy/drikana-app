@extends('layouts.app')
@section('title','رهگیری درخواست‌ها — DRIKANA')
@section('content')
<div class="tracking-page">
  <div class="tracking-page-heading">
    <span class="home-kicker">خدمات مشتریان</span>
    <h1>رهگیری و درخواست‌ها</h1>
    <p>گزارش مفقودی یا سرقت ثبت کنید، درخواست تعمیر بسازید یا شناسنامهٔ طلا و جواهر را استعلام بگیرید.</p>
    @guest
      <small>برای ثبت گزارش مفقودی/سرقت و پیگیری درخواست‌ها وارد حساب شوید؛ درخواست تعمیر را می‌توانید بدون ورود ثبت کنید.</small>
    @endguest
  </div>
  <div class="tracking-action-grid">
    <a class="tracking-action-card" href="{{ route('customer.lost-stolen.reports.create') }}">
      <span class="tracking-action-icon" aria-hidden="true">!</span>
      <strong>ثبت مفقودی یا سرقت</strong>
      <small>ثبت گزارش برای پیگیری و بررسی توسط پشتیبانی</small>
      <b>ثبت گزارش <span aria-hidden="true">←</span></b>
    </a>
    <a class="tracking-action-card" href="{{ route('customer.lost-stolen.reports.index') }}">
      <span class="tracking-action-icon" aria-hidden="true">⌕</span>
      <strong>پیگیری گزارش‌ها</strong>
      <small>مشاهدهٔ وضعیت گزارش‌های مفقودی و سرقت شما</small>
      <b>گزارش‌های من <span aria-hidden="true">←</span></b>
    </a>
    <a class="tracking-action-card" href="{{ route('pages.repair.request') }}">
      <span class="tracking-action-icon" aria-hidden="true">⚒</span>
      <strong>ثبت سفارش تعمیر</strong>
      <small>توضیح مشکل، تعیین محل تعمیر و ارسال تصویر کالا</small>
      <b>درخواست تعمیر <span aria-hidden="true">←</span></b>
    </a>
    <a class="tracking-action-card" href="{{ route('customer.repair.requests.index') }}">
      <span class="tracking-action-icon" aria-hidden="true">↻</span>
      <strong>پیگیری تعمیرات</strong>
      <small>مشاهدهٔ شماره و وضعیت درخواست‌های تعمیر شما</small>
      <b>درخواست‌های من <span aria-hidden="true">←</span></b>
    </a>
    <a class="tracking-action-card" href="{{ route('certificates.lookup') }}">
      <span class="tracking-action-icon" aria-hidden="true">◇</span>
      <strong>استعلام شناسنامه</strong>
      <small>جستجوی شناسنامهٔ طلا و جواهر با شمارهٔ سریال</small>
      <b>استعلام سریال <span aria-hidden="true">←</span></b>
    </a>
  </div>
</div>
@endsection
