@extends('layouts.app')
@section('title','ورود — DRIKANA')
@section('content')
<div class="auth-page">
  <div class="auth-card">
    <span class="auth-kicker">DRIKANA JEWELRY</span>
    <h1>خوش آمدید</h1>
    <p>برای ورود به حساب خود، ایمیل و رمز عبور را وارد کنید.</p>
    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <label>ایمیل</label>
      <input type="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
      <label>رمز عبور</label>
      <input type="password" name="password" placeholder="رمز عبور" required>
      <label class="check-row"><input type="checkbox" name="remember" value="1"> مرا به خاطر بسپار</label>
      <button class="btn btn-gold auth-submit">ورود به حساب</button>
    </form>
    <p class="auth-switch">حساب ندارید؟ <a href="{{ route('register') }}">ثبت‌نام کنید</a></p>
  </div>
</div>
@endsection
