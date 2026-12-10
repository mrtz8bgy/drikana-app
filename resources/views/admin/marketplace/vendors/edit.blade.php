@extends('layouts.app')
@section('title','ویرایش فروشنده — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">مالکین و فروشگاه‌ها</span><h1>ویرایش فروشنده {{ $vendor->name }}</h1></div><a class="btn btn-line" href="{{ route('marketplace.vendors.index') }}">بازگشت</a></div>
<form method="POST" action="{{ route('marketplace.vendors.update',$vendor) }}" class="admin-form">@csrf @method('PUT')<div class="admin-form-section"><div class="admin-form-grid">
<div class="field"><label>نام فروشنده *</label><input name="name" value="{{ old('name',$vendor->name) }}" required></div>
<div class="field"><label>کد ملی / شناسه</label><input name="national_id" value="{{ old('national_id',$vendor->national_id) }}"></div>
<div class="field"><label>وضعیت</label><select name="status"><option value="active" {{ $vendor->status==='active'?'selected':'' }}>فعال</option><option value="pending" {{ $vendor->status==='pending'?'selected':'' }}>در انتظار</option><option value="suspended" {{ $vendor->status==='suspended'?'selected':'' }}>معلق</option></select></div>
<div class="field field-wide"><label>کاربر ورود فروشنده</label><select name="user_id"><option value="">بدون کاربر مرتبط</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ old('user_id',$vendor->user_id)==$u->id?'selected':'' }}>{{ $u->name }} — {{ $u->email }}</option>@endforeach</select><small>درصد کمیسیون از تنظیمات سراسری مارکت‌پلیس مدیریت می‌شود.</small></div>
</div></div><div class="form-actions"><a class="btn btn-line" href="{{ route('marketplace.vendors.index') }}">انصراف</a><button class="btn btn-gold">ذخیره تغییرات</button></div></form></div>
@endsection
