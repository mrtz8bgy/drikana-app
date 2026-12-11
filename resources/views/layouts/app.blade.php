<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title','DRIKANA — زیبایی ماندگار')</title>
<link rel="stylesheet" href="{{ asset('css/drikana.css') }}?v={{ filemtime(public_path('css/drikana.css')) }}">
<script src="{{ asset('js/drikana.js') }}?v={{ filemtime(public_path('js/drikana.js')) }}" defer></script>
</head>
<body>
@php
  $compactHomeShell = request()->routeIs('home');
@endphp
<div class="shell {{ $compactHomeShell ? 'home-shell' : '' }}">
  <svg class="sidebar-icon-sprite" aria-hidden="true" focusable="false">
    <symbol id="icon-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></symbol>
    <symbol id="icon-store" viewBox="0 0 24 24"><path d="M3 10h18l-1.5-6h-15zM5 10v10h14V10M9 20v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></symbol>
    <symbol id="icon-sparkles" viewBox="0 0 24 24"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 14l1.1 2.9L23 18l-2.9 1.1L19 22l-1.1-2.9L15 18l2.9-1.1zM5 2l.8 2.2L8 5l-2.2.8L5 8l-.8-2.2L2 5l2.2-.8z"/></symbol>
    <symbol id="icon-book" viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22zM4 5.5v14A2.5 2.5 0 0 1 6.5 17H20"/></symbol>
    <symbol id="icon-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></symbol>
    <symbol id="icon-phone" viewBox="0 0 24 24"><path d="M6 3h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2zm3 0v3h6V3m-3 15h.01"/></symbol>
    <symbol id="icon-dashboard" viewBox="0 0 24 24"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/></symbol>
    <symbol id="icon-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m17 0v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm7-8a4 4 0 0 1 0 8"/></symbol>
    <symbol id="icon-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="icon-key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="5"/><path d="m11.5 11.5 9-9M17 6l2 2m-5 1 2 2"/></symbol>
    <symbol id="icon-gem" viewBox="0 0 24 24"><path d="M6 3h12l4 6-10 12L2 9zM2 9h20M6 3l3 6 3 12 3-12 3-6"/></symbol>
    <symbol id="icon-file-check" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6m-11 5 2 2 4-4"/></symbol>
    <symbol id="icon-receipt" viewBox="0 0 24 24"><path d="M4 2v20l4-2 4 2 4-2 4 2V2l-4 2-4-2-4 2zM8 9h8m-8 4h8"/></symbol>
    <symbol id="icon-building" viewBox="0 0 24 24"><path d="M3 21h18M5 21V5l7-3 7 3v16M9 9h.01M15 9h.01M9 13h.01M15 13h.01M10 21v-4h4v4"/></symbol>
    <symbol id="icon-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/></symbol>
    <symbol id="icon-star" viewBox="0 0 24 24"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9z"/></symbol>
    <symbol id="icon-tag" viewBox="0 0 24 24"><path d="M20.6 13.4 13 21l-10-10V3h8zM7 7h.01"/></symbol>
    <symbol id="icon-tool" viewBox="0 0 24 24"><path d="M14.7 6.3a5 5 0 0 0-6.4 6.4L3 18a2.1 2.1 0 0 0 3 3l5.3-5.3a5 5 0 0 0 6.4-6.4L14 13l-3-3z"/></symbol>
    <symbol id="icon-chart" viewBox="0 0 24 24"><path d="M3 3v18h18M8 16v-5m5 5V6m5 10v-8"/></symbol>
    <symbol id="icon-alert" viewBox="0 0 24 24"><path d="m10.3 3.9-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-3.1l-8-14a2 2 0 0 0-3.4 0zM12 9v4m0 4h.01"/></symbol>
    <symbol id="icon-lock" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></symbol>
    <symbol id="icon-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zM14 2v6h6M8 13h8m-8 4h8"/></symbol>
    <symbol id="icon-images" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="14" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 13-5-5L5 17m3 4h13a2 2 0 0 0 2-2V8"/></symbol>
    <symbol id="icon-settings" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2z"/></symbol>
    <symbol id="icon-message" viewBox="0 0 24 24"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/></symbol>
    <symbol id="icon-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="icon-logout" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></symbol>
    <symbol id="icon-heart" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/></symbol>
    <symbol id="icon-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 13h4"/></symbol>
  </svg>
  <aside class="side" id="site-sidebar">
    <a class="brand-block" href="{{ route('home') }}" aria-label="DRIKANA">
      <span class="brand-mark">◆</span>
      <span class="brand-name">DRIKANA</span>
      <small>GALLERY</small>
    </a>
    <nav class="main-nav" aria-label="ناوبری اصلی">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-home"></use></svg><span>خانه</span></a>
      <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-store"></use></svg><span>فروشگاه</span></a>
      <a href="{{ route('pages.services') }}" class="{{ request()->routeIs('pages.services') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-sparkles"></use></svg><span>خدمات</span></a>
      <a href="{{ route('pages.production.request') }}" class="{{ request()->routeIs('pages.production.request') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-gem"></use></svg><span>سفارش‌سازی</span></a>
      <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-book"></use></svg><span>مجله و آموزش</span></a>
      <a href="{{ route('pages.about') }}" class="{{ request()->routeIs('pages.about') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-info"></use></svg><span>درباره ما</span></a>
      <a href="{{ route('pages.contact') }}" class="{{ request()->routeIs('pages.contact') ? 'active' : '' }}"><svg class="nav-icon"><use href="#icon-phone"></use></svg><span>تماس با ما</span></a>
    </nav>
    <details class="tracking-nav" {{ request()->routeIs('tracking.*','customer.lost-stolen.*','customer.repair.*','pages.repair.*','certificates.lookup*') ? 'open' : '' }}>
      <summary class="tracking-nav-heading"><svg class="sidebar-icon"><use href="#icon-alert"></use></svg><strong>رهگیری</strong><span class="tracking-nav-chevron" aria-hidden="true"></span></summary>
      <a class="{{ request()->routeIs('customer.lost-stolen.reports.create') ? 'active' : '' }}" href="{{ route('customer.lost-stolen.reports.create') }}"><svg class="sidebar-icon"><use href="#icon-alert"></use></svg><span>ثبت مفقودی / سرقت</span></a>
      <a class="{{ request()->routeIs('customer.lost-stolen.reports.index','customer.lost-stolen.reports.show') ? 'active' : '' }}" href="{{ route('customer.lost-stolen.reports.index') }}"><svg class="sidebar-icon"><use href="#icon-file-check"></use></svg><span>پیگیری گزارش‌ها</span></a>
      <a class="{{ request()->routeIs('pages.repair.*','customer.repair.request','customer.repair.store') ? 'active' : '' }}" href="{{ route('pages.repair.request') }}"><svg class="sidebar-icon"><use href="#icon-tool"></use></svg><span>ثبت سفارش تعمیر</span></a>
      <a class="{{ request()->routeIs('customer.repair.requests.index') ? 'active' : '' }}" href="{{ route('customer.repair.requests.index') }}"><svg class="sidebar-icon"><use href="#icon-receipt"></use></svg><span>پیگیری تعمیرات</span></a>
      <a class="{{ request()->routeIs('certificates.lookup*') ? 'active' : '' }}" href="{{ route('certificates.lookup') }}"><svg class="sidebar-icon"><use href="#icon-file-check"></use></svg><span>استعلام شناسنامه</span></a>
    </details>
    @auth
      @if(auth()->user()->hasAnyRole(['super-admin','store-manager']))
        <nav class="admin-nav" aria-label="ناوبری مدیریت">
          <div class="admin-nav-heading"><span class="admin-nav-heading-icon"><svg class="sidebar-icon"><use href="#icon-dashboard"></use></svg></span><span><strong>پنل مدیریت</strong><small>مدیریت فروشگاه</small></span></div>
          <a class="admin-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg class="sidebar-icon"><use href="#icon-dashboard"></use></svg><span>داشبورد</span></a>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-users"></use></svg>کاربران و دسترسی</div>
            <a class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><svg class="sidebar-icon"><use href="#icon-users"></use></svg><span>کاربران</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}"><svg class="sidebar-icon"><use href="#icon-shield"></use></svg><span>نقش‌ها</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}" href="{{ route('admin.permissions.index') }}"><svg class="sidebar-icon"><use href="#icon-key"></use></svg><span>مجوزها</span></a>
          </div>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-gem"></use></svg>محصولات و شناسنامه</div>
            <a class="admin-nav-link {{ request()->routeIs('marketplace.products.*') ? 'active' : '' }}" href="{{ route('marketplace.products.index') }}"><svg class="sidebar-icon"><use href="#icon-gem"></use></svg><span>محصولات</span></a>
            <a class="admin-nav-link {{ request()->routeIs('origin.certificates.index','origin.certificates.show') ? 'active' : '' }}" href="{{ route('origin.certificates.index') }}"><svg class="sidebar-icon"><use href="#icon-file-check"></use></svg><span>شناسنامه‌ها</span></a>
            <a class="admin-nav-link {{ request()->routeIs('origin.certificates.create') ? 'active' : '' }}" href="{{ route('origin.certificates.create') }}"><svg class="sidebar-icon"><use href="#icon-file-check"></use></svg><span>ثبت شناسنامه جدید</span></a>
            <a class="admin-nav-link {{ request()->routeIs('marketplace.categories.*') ? 'active' : '' }}" href="{{ route('marketplace.categories.index') }}"><svg class="sidebar-icon"><use href="#icon-layers"></use></svg><span>دسته‌بندی کالاها</span></a>
          </div>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-receipt"></use></svg>فروش و مشتریان</div>
            <a class="admin-nav-link {{ request()->routeIs('marketplace.orders.*') ? 'active' : '' }}" href="{{ route('marketplace.orders.index') }}"><svg class="sidebar-icon"><use href="#icon-receipt"></use></svg><span>سفارشات فروشگاه</span></a>
            <a class="admin-nav-link {{ request()->routeIs('marketplace.vendors.*') ? 'active' : '' }}" href="{{ route('marketplace.vendors.index') }}"><svg class="sidebar-icon"><use href="#icon-store"></use></svg><span>فروشندگان</span></a>
            @if(auth()->user()->hasRole('super-admin'))
              <a class="admin-nav-link {{ request()->routeIs('marketplace.finance.*') ? 'active' : '' }}" href="{{ route('marketplace.finance.index') }}"><svg class="sidebar-icon"><use href="#icon-receipt"></use></svg><span>کیف پول و کمیسیون</span></a>
            @endif
            <a class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}"><svg class="sidebar-icon"><use href="#icon-star"></use></svg><span>نظرات</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}" href="{{ route('admin.discounts.index') }}"><svg class="sidebar-icon"><use href="#icon-tag"></use></svg><span>تخفیف‌ها</span></a>
          </div>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-tool"></use></svg>تولید و گزارش</div>
            <a class="admin-nav-link {{ request()->routeIs('production.workshops.*') ? 'active' : '' }}" href="{{ route('production.workshops.index') }}"><svg class="sidebar-icon"><use href="#icon-building"></use></svg><span>کارگاه‌ها</span></a>
            <a class="admin-nav-link {{ request()->routeIs('production.orders.*') ? 'active' : '' }}" href="{{ route('production.orders.index') }}"><svg class="sidebar-icon"><use href="#icon-gem"></use></svg><span>سفارشات ساخت</span></a>
            <a class="admin-nav-link {{ request()->routeIs('production.repairs.*') ? 'active' : '' }}" href="{{ route('production.repairs.index') }}"><svg class="sidebar-icon"><use href="#icon-tool"></use></svg><span>سفارشات تعمیر</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.dashboard') }}"><svg class="sidebar-icon"><use href="#icon-chart"></use></svg><span>گزارش‌ها</span></a>
          </div>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-building"></use></svg>مفقودی و سازمان‌ها</div>
            <a class="admin-nav-link {{ request()->routeIs('lost-stolen.*') ? 'active' : '' }}" href="{{ route('lost-stolen.dashboard') }}"><svg class="sidebar-icon"><use href="#icon-alert"></use></svg><span>مفقودی و مسروقه</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.organizations.index','admin.organizations.create','admin.organizations.show','admin.organizations.edit') ? 'active' : '' }}" href="{{ route('admin.organizations.index') }}"><svg class="sidebar-icon"><use href="#icon-building"></use></svg><span>سازمان‌ها</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.organizations.access.*') ? 'active' : '' }}" href="{{ route('admin.organizations.access.index') }}"><svg class="sidebar-icon"><use href="#icon-lock"></use></svg><span>دسترسی سازمان‌ها</span></a>
          </div>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-file"></use></svg>محتوا و ابزارها</div>
            <a class="admin-nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}"><svg class="sidebar-icon"><use href="#icon-file"></use></svg><span>مقالات</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}"><svg class="sidebar-icon"><use href="#icon-images"></use></svg><span>اسلایدر سایت</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}"><svg class="sidebar-icon"><use href="#icon-settings"></use></svg><span>محتوای صفحات</span></a>
            <a class="admin-nav-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}" href="{{ route('admin.contact.index') }}"><svg class="sidebar-icon"><use href="#icon-message"></use></svg><span>پیام‌های تماس</span></a>
          </div>
        </nav>
      @elseif(auth()->user()->hasAnyRole(['vendor','maker','repairer']))
        <nav class="customer-nav" aria-label="کیف پول">
          <div class="admin-nav-heading"><span class="admin-nav-heading-icon"><svg class="sidebar-icon"><use href="#icon-store"></use></svg></span><span><strong>پنل {{ ['vendor'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][auth()->user()->user_type] ?? (auth()->user()->hasRole('vendor') ? 'فروشنده' : 'خدمات') }}</strong><small>درآمد و تسویه</small></span></div>
          <a class="admin-nav-link {{ request()->routeIs('vendor.wallet') ? 'active' : '' }}" href="{{ route('vendor.wallet') }}"><svg class="sidebar-icon"><use href="#icon-receipt"></use></svg><span>کیف پول و برداشت</span></a>
        </nav>
      @else
        <nav class="customer-nav" aria-label="حساب کاربری">
          <div class="admin-nav-heading"><span class="admin-nav-heading-icon"><svg class="sidebar-icon"><use href="#icon-user"></use></svg></span><span><strong>حساب من</strong><small>پنل مشتری</small></span></div>
          <a class="admin-nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}"><svg class="sidebar-icon"><use href="#icon-dashboard"></use></svg><span>پیشخوان من</span></a>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-store"></use></svg>خریدهای من</div>
            <a class="admin-nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}" href="{{ route('customer.orders.index') }}"><svg class="sidebar-icon"><use href="#icon-receipt"></use></svg><span>سفارش‌ها</span></a>
            <a class="admin-nav-link {{ request()->routeIs('customer.wishlist.*') ? 'active' : '' }}" href="{{ route('customer.wishlist.index') }}"><svg class="sidebar-icon"><use href="#icon-heart"></use></svg><span>علاقه‌مندی‌ها</span></a>
          </div>
          <div class="admin-nav-group">
            <div class="admin-nav-title"><svg class="sidebar-icon"><use href="#icon-sparkles"></use></svg>خدمات من</div>
            <a class="admin-nav-link {{ request()->routeIs('customer.notifications.*') ? 'active' : '' }}" href="{{ route('customer.notifications.index') }}"><svg class="sidebar-icon"><use href="#icon-bell"></use></svg><span>اعلان‌ها</span></a>
          </div>
        </nav>
      @endif
      <div class="side-account">
        <div class="side-account-title">حساب کاربری</div>
        <a href="{{ route('customer.profile') }}" class="{{ request()->routeIs('customer.profile*') ? 'active' : '' }}"><svg class="sidebar-icon"><use href="#icon-user"></use></svg><span>پروفایل و امنیت</span></a>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button type="submit"><svg class="sidebar-icon"><use href="#icon-logout"></use></svg><span>خروج از حساب</span></button>
        </form>
      </div>
    @endauth
    <div class="support">پشتیبانی اختصاصی<strong>۰۲۱ ۹۱۰۰ ۱۲۳۴</strong><small>هر روز ۸ صبح تا ۱۲ شب</small></div>
  </aside>
  <div class="main">
    <header class="top"><div class="top-in">
      <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="پنهان کردن منوی کناری" aria-expanded="true" aria-controls="site-sidebar" title="نمایش / پنهان کردن منوی کناری">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
      </button>
      <a class="mobile-brand" href="{{ route('home') }}" aria-label="DRIKANA">
        <svg class="mobile-brand-mark" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 10-9 10L3 12 12 2Z"></path></svg><strong>DRIKANA</strong>
      </a>
      <form class="global-search" action="{{ route('shop.index') }}" method="GET">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="جستجوی طلا و جواهر...">
        <button type="submit" aria-label="جستجو"><svg class="header-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button>
      </form>
      <div class="top-icons">
        <button class="theme-btn theme-toggle icon-btn" type="button" data-theme-toggle aria-label="تغییر پوسته" title="تغییر پوسته">
          <svg class="header-icon theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5a8.6 8.6 0 1 0 10.7 10.7Z"></path></svg>
          <svg class="header-icon theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>
        </button>
        <a class="icon-btn header-cart" href="{{ route('cart.index') }}" aria-label="سبد خرید" title="سبد خرید">
          <svg class="header-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l1 13H4L5 8Z"></path><path d="M9 8V6a3 3 0 0 1 6 0v2"></path></svg>
          <span class="badge-n">۲</span>
        </a>
        @auth
          <a href="{{ route('customer.notifications.index') }}" class="icon-btn notification-btn" aria-label="اعلان‌ها" title="اعلان‌ها">
            <svg class="header-icon" aria-hidden="true"><use href="#icon-bell"></use></svg>
            <span class="badge-n" id="notif-count">۰</span>
          </a>
          <a class="header-account" href="{{ route('customer.profile') }}"><svg class="header-icon" aria-hidden="true"><use href="#icon-user"></use></svg><span>پروفایل</span></a>
        @else<a class="header-account" href="{{ route('login') }}"><svg class="header-icon" aria-hidden="true"><use href="#icon-user"></use></svg><span>ورود / ثبت‌نام</span></a>@endauth
      </div>
    </div>
    <div class="top-category-row">
      <div class="category-mega-menu" data-category-menu>
        <button class="category-mega-trigger" type="button" data-category-menu-toggle aria-expanded="false" aria-controls="category-mega-panel">
          <svg class="header-icon" aria-hidden="true"><use href="#icon-layers"></use></svg><span>دسته‌بندی محصولات</span>
        </button>
        <div class="mega-menu-panel" id="category-mega-panel">
          <a class="mega-menu-all" href="{{ route('shop.index') }}">مشاهدهٔ همهٔ محصولات <span aria-hidden="true">←</span></a>
          <div class="mega-menu-grid">
            @foreach($navigationCategories as $navCategory)
              <section class="mega-menu-category">
                <a class="mega-menu-parent" href="{{ route('shop.index',['category'=>$navCategory->id]) }}">
                  <img src="{{ $navCategory->imageUrl() }}" alt="" loading="lazy">
                  <strong>{{ $navCategory->name }}</strong>
                </a>
                @if($navCategory->children->isNotEmpty())
                  <div class="mega-menu-children">
                    @foreach($navCategory->children as $navChild)
                      <a href="{{ route('shop.index',['category'=>$navChild->id]) }}">{{ $navChild->name }}</a>
                    @endforeach
                  </div>
                @endif
              </section>
            @endforeach
          </div>
        </div>
      </div>
      <a class="top-category-all" href="{{ route('shop.index') }}">همهٔ محصولات</a>
    </div>
    </header>
    <main class="content">
      @if(session('success'))<div class="alert alert-ok">{{ session('success') }}</div>@endif
      @if(isset($errors) && $errors->any())<div class="alert alert-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
      @yield('content')
    </main>
    <footer><div class="content" style="padding:0">
      <strong>DRIKANA</strong> — زیبایی ماندگار · درخشش اصیل، برای همیشه
      <div style="color:var(--ink-muted);font-size:13px">پشتیبانی اختصاصی: ۰۲۱ ۹۱۰۰ ۱۲۳۴ · هر روز ۸ صبح تا ۱۲ شب</div>
      <div><a href="{{ route('blog.index') }}">مجله زرین</a> · <a href="{{ route('login') }}">ورود</a> · <a href="{{ route('register') }}">ثبت‌نام</a></div>
    </div></footer>
  </div>
</div>
@auth
<script>
fetch('{{ route('customer.notifications.count') }}').then(r=>r.json()).then(d=>{
  const el=document.getElementById('notif-count'); if(el) el.textContent=d.count||'۰';
});
</script>
@endauth
<nav class="bottomnav">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-home"></use></svg><span>خانه</span></a>
  <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-store"></use></svg><span>فروشگاه</span></a>
  <a href="{{ route('tracking.index') }}" class="{{ request()->routeIs('tracking.*','customer.lost-stolen.*','customer.repair.*','certificates.lookup*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-alert"></use></svg><span>رهگیری</span></a>
  <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*','order.*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-receipt"></use></svg><span>سبد خرید</span></a>
  <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-book"></use></svg><span>مجله</span></a>
  @auth
    @if(auth()->user()->hasAnyRole(['super-admin','store-manager']))
      <a href="{{ route('customer.profile') }}" class="{{ request()->routeIs('customer.profile*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-user"></use></svg><span>پروفایل</span></a>
      <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.*','marketplace.*','origin.*','production.*','lost-stolen.*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-settings"></use></svg><span>مدیریت</span></a>
    @else
      <a href="{{ route('customer.profile') }}" class="{{ request()->routeIs('customer.*') ? 'active' : '' }}"><svg class="bottomnav-icon"><use href="#icon-user"></use></svg><span>پروفایل</span></a>
    @endif
  @else
    <a href="{{ route('login') }}"><svg class="bottomnav-icon"><use href="#icon-user"></use></svg><span>ورود</span></a>
  @endauth
</nav>
</body></html>
