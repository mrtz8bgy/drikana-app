@extends('layouts.app')
@section('title','فروشنده جدید — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">مالکین و فروشگاه‌ها</span><h1>افزودن فروشنده</h1></div><a class="btn btn-line" href="{{ route('marketplace.vendors.index') }}">بازگشت</a></div>
<form method="POST" action="{{ route('marketplace.vendors.store') }}" class="admin-form">@csrf<div class="admin-form-section"><div class="admin-form-grid">
<div class="field"><label>نام فروشنده *</label><input name="name" value="{{ old('name') }}" required></div>
<div class="field"><label>کد ملی / شناسه</label><input name="national_id" value="{{ old('national_id') }}"></div>
<div class="field"><label>وضعیت</label><select name="status"><option value="active">فعال</option><option value="pending">در انتظار</option><option value="suspended">معلق</option></select></div>
<div class="field"><label>درصد کمیسیون</label><input name="commission_percent" type="number" step="0.01" value="{{ old('commission_percent',5) }}"></div>
<div class="field field-wide"><label>کاربر مرتبط</label><select name="user_id"><option value="">بدون کاربر مرتبط</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>@endforeach</select></div>
</div></div><div class="form-actions"><a class="btn btn-line" href="{{ route('marketplace.vendors.index') }}">انصراف</a><button class="btn btn-gold">ثبت فروشنده</button></div></form></div>
@endsection
