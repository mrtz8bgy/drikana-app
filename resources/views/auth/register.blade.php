@extends('layouts.app')
@section('title','ثبت‌نام — DRIKANA')
@section('content')
<div class="auth-page">
  <div class="auth-card">
    <span class="auth-kicker">DRIKANA JEWELRY</span>
    <h1>ایجاد حساب</h1>
    <p>برای خرید و پیگیری شناسنامه‌ها عضو DRIKANA شوید.</p>
    <form method="POST" action="{{ route('register.post') }}">
      @csrf
      <label>نام و نام خانوادگی</label>
      <input name="name" value="{{ old('name') }}" required>
      <label>ایمیل</label>
      <input type="email" name="email" value="{{ old('email') }}" required>
      <label>موبایل</label>
      <input name="mobile" value="{{ old('mobile') }}" placeholder="0912...">
      <label>رمز عبور</label>
      <input type="password" name="password" required>
      <label>تکرار رمز عبور</label>
      <input type="password" name="password_confirmation" required>
      <button class="btn btn-gold auth-submit">ایجاد حساب</button>
    </form>
    <p class="auth-switch">قبلاً ثبت‌نام کرده‌اید؟ <a href="{{ route('login') }}">ورود</a></p>
  </div>
</div>
@endsection
