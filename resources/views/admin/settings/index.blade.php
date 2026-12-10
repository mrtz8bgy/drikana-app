@extends('layouts.app')
@section('title','تنظیمات — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">مدیریت محتوای سایت</span><h1>محتوای صفحات و اطلاعات تماس</h1><p>متن خدمات، سفارش‌سازی، درباره ما و اطلاعات ارتباط را مدیریت کنید.</p></div></div>
  <form method="POST" action="{{ route('admin.settings.update') }}" class="admin-form">@csrf
    @foreach($settings->where('group','!=','market') as $setting)
      @php
        $labels=[
          'page_services'=>'متن صفحه خدمات',
          'page_custom_order'=>'متن صفحه سفارش‌سازی',
          'page_about'=>'متن صفحه درباره ما',
          'contact_phone'=>'تلفن پشتیبانی',
          'contact_email'=>'ایمیل پشتیبانی',
          'contact_address'=>'آدرس',
        ];
      @endphp
      <div class="admin-form-section"><div class="field">
        <label>{{ $labels[$setting->key] ?? $setting->key }}</label>
        @if(str_starts_with($setting->key,'page_'))<textarea name="settings[{{ $setting->key }}]" rows="5">{{ $setting->value }}</textarea>@else<input name="settings[{{ $setting->key }}]" value="{{ $setting->value }}">@endif
      </div></div>
    @endforeach
    <div class="admin-form-section">
      <div class="section-title"><strong>قیمت‌های بازار</strong><span>قیمت‌ها را به‌صورت دستی وارد کنید تا در کارت بازار نمایش داده شوند.</span></div>
      <div class="admin-form-grid">
        @foreach($marketPrices as $marketPrice)
          <div class="field">
            <label for="market-price-{{ $marketPrice['key'] }}">{{ $marketPrice['label'] }} ({{ $marketPrice['unit'] }})</label>
            <input id="market-price-{{ $marketPrice['key'] }}" type="number" name="market_prices[{{ $marketPrice['key'] }}]" value="{{ $marketPrice['value'] }}" min="0" max="999999999999" step="any" required>
          </div>
        @endforeach
      </div>
    </div>
    <div class="form-actions"><button class="btn btn-gold" type="submit">ذخیره تغییرات</button></div>
  </form>
</div>
@endsection
