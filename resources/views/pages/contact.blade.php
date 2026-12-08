@extends('layouts.app')
@section('title','تماس با ما — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">پشتیبانی اختصاصی</span><h1>تماس با DRIKANA</h1><p>سوال، پیشنهاد یا درخواست خود را برای ما ارسال کنید</p></div></div>
  <div class="cart-layout">
    <form method="POST" action="{{ route('pages.contact.store') }}" class="admin-form">@csrf
      <div class="admin-form-section"><div class="admin-form-grid">
        <div class="field"><label>نام و نام خانوادگی *</label><input name="name" value="{{ old('name') }}" required></div>
        <div class="field"><label>ایمیل</label><input type="email" name="email" value="{{ old('email') }}"></div>
        <div class="field"><label>تلفن</label><input name="phone" value="{{ old('phone') }}"></div>
        <div class="field"><label>موضوع</label><input name="subject" value="{{ old('subject') }}"></div>
        <div class="field field-wide"><label>پیام *</label><textarea name="message" rows="6" required>{{ old('message') }}</textarea></div>
      </div></div>
      <div class="form-actions"><button class="btn btn-gold" type="submit">ارسال پیام</button></div>
    </form>
    <aside class="cart-summary"><h2>اطلاعات تماس</h2><div class="summary-row"><span>تلفن</span><strong>{{ $phone }}</strong></div><div class="summary-row"><span>ایمیل</span><strong>{{ $email }}</strong></div><div class="summary-row"><span>آدرس</span><strong>{{ $address }}</strong></div></aside>
  </div>
</div>
@endsection
