@extends('layouts.app')
@section('title','کاربر جدید — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">کاربران و دسترسی‌ها</span><h1>افزودن کاربر جدید</h1><p>حساب کاربری، اطلاعات تماس و سطح دسترسی را تعیین کنید.</p></div><a class="btn btn-line" href="{{ route('admin.users.index') }}">بازگشت</a></div>
  <form method="POST" action="{{ route('admin.users.store') }}" class="admin-form">@csrf
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات اصلی</strong><span>حساب و اطلاعات هویتی</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>نام و نام خانوادگی *</label><input name="name" value="{{ old('name') }}" required></div>
        <div class="field"><label>ایمیل *</label><input type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="field"><label>موبایل</label><input name="mobile" value="{{ old('mobile') }}"></div>
        <div class="field"><label>کد ملی</label><input name="national_code" value="{{ old('national_code') }}"></div>
        <div class="field"><label>رمز عبور *</label><input type="password" name="password" minlength="8" required></div>
        <div class="field"><label>نوع حساب</label><select name="user_type"><option value="customer" {{ old('user_type','customer')==='customer'?'selected':'' }}>مشتری</option><option value="store-manager" {{ old('user_type')==='store-manager'?'selected':'' }}>مدیر فروشگاه</option><option value="admin" {{ old('user_type')==='admin'?'selected':'' }}>مدیر</option><option value="vendor" {{ old('user_type')==='vendor'?'selected':'' }}>فروشنده</option><option value="maker" {{ old('user_type')==='maker'?'selected':'' }}>سازنده</option><option value="repairer" {{ old('user_type')==='repairer'?'selected':'' }}>تعمیرکار</option></select></div>
        <div class="field"><label>وضعیت</label><select name="status"><option value="active">فعال</option><option value="suspended">معلق</option></select></div>
        <div class="field check-field"><label>احراز هویت</label><label class="switch-row"><input type="checkbox" name="is_verified" value="1"><span>کاربر تأیید شده است</span></label></div>
        <div class="field field-wide"><label>دسترسی‌های تکمیلی</label><p class="form-help">نقش عملیاتی فروشنده، سازنده یا تعمیرکار با توجه به نوع حساب به‌صورت خودکار و یکتا تعیین می‌شود.</p><div class="role-grid">@foreach($roles as $r)<label class="choice-card"><input type="checkbox" name="roles[]" value="{{ $r->id }}" {{ in_array($r->id,old('roles',[]))?'checked':'' }}><span>{{ $r->name }}</span><small>{{ $r->slug }}</small></label>@endforeach</div></div>
      </div>
    </div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('admin.users.index') }}">انصراف</a><button class="btn btn-gold" type="submit">ایجاد کاربر</button></div>
  </form>
</div>
@endsection
