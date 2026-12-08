@extends('layouts.app')
@section('title','ویرایش کاربر — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">ویرایش حساب</span><h1>{{ $user->name }}</h1><p>اطلاعات فردی، سطح دسترسی و وضعیت کاربر را مدیریت کنید.</p></div><a class="btn btn-line" href="{{ route('admin.users.index') }}">بازگشت</a></div>
  <form method="POST" action="{{ route('admin.users.update',$user) }}" class="admin-form">
    @csrf @method('PUT')
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات اصلی</strong><span>اطلاعات هویتی و تماس</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>نام و نام خانوادگی</label><input name="name" value="{{ old('name',$user->name) }}" required></div>
        <div class="field"><label>ایمیل</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required></div>
        <div class="field"><label>موبایل</label><input name="mobile" value="{{ old('mobile',$user->mobile) }}"></div>
        <div class="field"><label>کد ملی</label><input name="national_code" value="{{ old('national_code',$user->national_code) }}"></div>
      </div>
    </div>
    <div class="admin-form-section"><div class="section-title"><strong>دسترسی و امنیت</strong><span>نوع حساب، نقش و وضعیت</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>نوع حساب</label><select name="user_type"><option value="customer" {{ $user->user_type==='customer'?'selected':'' }}>مشتری</option><option value="store-manager" {{ $user->user_type==='store-manager'?'selected':'' }}>مدیر فروشگاه</option><option value="admin" {{ $user->user_type==='admin'?'selected':'' }}>مدیر</option></select></div>
        <div class="field"><label>وضعیت</label><select name="status"><option value="active" {{ $user->status==='active'?'selected':'' }}>فعال</option><option value="suspended" {{ $user->status==='suspended'?'selected':'' }}>معلق</option></select></div>
        <div class="field"><label>رمز عبور جدید (اختیاری)</label><input type="password" name="password" placeholder="برای تغییر رمز وارد کنید"></div>
        <div class="field check-field"><label>احراز هویت</label><label class="switch-row"><input type="checkbox" name="is_verified" value="1" {{ $user->is_verified?'checked':'' }}><span>کاربر تأیید شده است</span></label></div>
        <div class="field field-wide"><label>نقش‌ها</label><div class="role-grid">@foreach($roles as $r)<label class="choice-card"><input type="checkbox" name="roles[]" value="{{ $r->id }}" {{ $user->roles->contains($r->id)?'checked':'' }}><span>{{ $r->name }}</span><small>{{ $r->slug }}</small></label>@endforeach</div></div>
      </div>
    </div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('admin.users.index') }}">انصراف</a><button class="btn btn-gold" type="submit">ذخیره تغییرات</button></div>
  </form>
</div>
@endsection
