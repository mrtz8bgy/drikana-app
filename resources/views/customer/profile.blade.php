@extends('layouts.app')
@section('title','پروفایل و امنیت حساب — DRIKANA')
@section('content')
<div class="account-page">
  <header class="account-header">
    <div>
      <span class="admin-eyebrow">حساب کاربری DRIKANA</span>
      <h1>پروفایل و امنیت</h1>
      <p>اطلاعات شخصی، رمز عبور و نشانی‌های خود را مدیریت کنید.</p>
    </div>
    <a class="btn btn-line" href="{{ route('customer.dashboard') }}">بازگشت به حساب</a>
  </header>

  <section class="account-identity">
    <div class="account-avatar" aria-hidden="true">👤</div>
    <div class="account-identity-copy">
      <span>خوش آمدید</span>
      <h2>{{ $user->name }}</h2>
      <p>{{ $user->email }}</p>
    </div>
    <form method="POST" action="{{ route('logout') }}" class="account-logout">
      @csrf
      <button class="btn btn-line" type="submit">خروج از حساب</button>
    </form>
  </section>

  <div class="account-columns">
    <section class="account-card">
      <div class="account-section-title">
        <span class="account-section-icon">✦</span>
        <div><h2>اطلاعات شخصی</h2><p>مشخصات تماس و حساب خود را به‌روز نگه دارید.</p></div>
      </div>
      <form method="POST" action="{{ route('customer.profile.update') }}" class="account-form">
        @csrf
        <div class="account-form-grid">
          <div class="field">
            <label for="profile-name">نام و نام خانوادگی</label>
            <input id="profile-name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" required>
          </div>
          <div class="field">
            <label for="profile-email">ایمیل</label>
            <input id="profile-email" value="{{ $user->email }}" dir="ltr" disabled>
          </div>
          <div class="field">
            <label for="profile-mobile">شماره موبایل</label>
            <input id="profile-mobile" name="mobile" value="{{ old('mobile', $user->mobile ?? '') }}" inputmode="tel" autocomplete="tel">
          </div>
          <div class="field">
            <label for="profile-national-code">کد ملی</label>
            <input id="profile-national-code" name="national_code" value="{{ old('national_code', $user->national_code ?? '') }}" inputmode="numeric">
          </div>
        </div>
        <div class="account-form-actions"><button class="btn btn-gold" type="submit">ذخیره تغییرات</button></div>
      </form>
    </section>

    <section class="account-card">
      <div class="account-section-title">
        <span class="account-section-icon">⌑</span>
        <div><h2>تغییر رمز عبور</h2><p>برای امنیت بیشتر، رمز تازه‌ای انتخاب کنید.</p></div>
      </div>
      <form method="POST" action="{{ route('customer.profile.password') }}" class="account-form">
        @csrf
        <div class="field">
          <label for="current-password">رمز فعلی</label>
          <input id="current-password" type="password" name="current_password" autocomplete="current-password" required>
        </div>
        <div class="account-form-grid">
          <div class="field">
            <label for="new-password">رمز جدید</label>
            <input id="new-password" type="password" name="password" autocomplete="new-password" minlength="8" required>
          </div>
          <div class="field">
            <label for="password-confirmation">تکرار رمز جدید</label>
            <input id="password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
          </div>
        </div>
        <div class="account-form-actions"><button class="btn btn-dark" type="submit">ثبت رمز جدید</button></div>
      </form>
    </section>
  </div>

  <section class="account-card account-addresses">
    <div class="account-section-title">
      <span class="account-section-icon">⌖</span>
      <div><h2>نشانی‌های من</h2><p>نشانی‌های ثبت‌شده برای سفارش‌ها را مدیریت کنید.</p></div>
    </div>
    <form method="POST" action="{{ route('customer.address.store') }}" class="account-form">
      @csrf
      <div class="account-form-grid">
        <div class="field"><label for="address-title">عنوان</label><input id="address-title" name="title" value="{{ old('title', 'منزل') }}" required></div>
        <div class="field"><label for="recipient-name">نام گیرنده</label><input id="recipient-name" name="recipient_name" value="{{ old('recipient_name') }}" required></div>
        <div class="field"><label for="address-phone">تلفن</label><input id="address-phone" name="phone" value="{{ old('phone') }}" inputmode="tel" required></div>
        <div class="field"><label for="postal-code">کد پستی</label><input id="postal-code" name="postal_code" value="{{ old('postal_code') }}" inputmode="numeric" required></div>
        <div class="field"><label for="address-city">شهر</label><input id="address-city" name="city" value="{{ old('city', 'تهران') }}" required></div>
        <div class="field"><label for="address-province">استان</label><input id="address-province" name="province" value="{{ old('province', 'تهران') }}" required></div>
        <div class="field field-wide"><label for="address-full">نشانی کامل</label><textarea id="address-full" name="address" required>{{ old('address') }}</textarea></div>
      </div>
      <div class="account-address-actions">
        <label class="switch-row"><input type="checkbox" name="is_default" value="1" @checked(old('is_default'))><span>ثبت به‌عنوان نشانی پیش‌فرض</span></label>
        <button class="btn btn-gold" type="submit">افزودن نشانی</button>
      </div>
    </form>

    <div class="table-responsive account-address-table">
      <table>
        <thead><tr><th>عنوان</th><th>گیرنده</th><th>نشانی</th><th>وضعیت</th><th>عملیات</th></tr></thead>
        <tbody>
        @forelse($addresses as $address)
          <tr>
            <td>{{ $address->title }}</td>
            <td>{{ $address->recipient_name }}<small>{{ $address->phone }}</small></td>
            <td>{{ $address->province }}، {{ $address->city }}<small>{{ $address->address }}</small></td>
            <td>{{ $address->is_default ? 'پیش‌فرض' : '—' }}</td>
            <td>
              <form method="POST" action="{{ route('customer.address.destroy', $address) }}">
                @csrf
                @method('DELETE')
                <button class="action-btn danger" type="submit">حذف</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="account-empty">هنوز نشانی‌ای ثبت نکرده‌اید.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </section>
</div>
@endsection
