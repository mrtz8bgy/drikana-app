@extends('layouts.app')
@section('title','ویرایش سازمان — DRIKANA')
@section('content')
<div class="card">
  <h2>✏️ ویرایش سازمان</h2>
  <form method="POST" action="{{ route('admin.organizations.update', $organization) }}">
    @csrf @method('PUT')
    <div class="form-group">
      <label>نام سازمان *</label>
      <input type="text" name="name" required value="{{ old('name', $organization->name) }}">
    </div>
    <div class="form-group">
      <label>نوع سازمان *</label>
      <select name="type" required>
        <option value="police" {{ old('type', $organization->type)=='police' ? 'selected' : '' }}>پلیس</option>
        <option value="central-bank" {{ old('type', $organization->type)=='central-bank' ? 'selected' : '' }}>بانک مرکزی</option>
        <option value="gold-union" {{ old('type', $organization->type)=='gold-union' ? 'selected' : '' }}>اصناف طلا و جواهر</option>
        <option value="other" {{ old('type', $organization->type)=='other' ? 'selected' : '' }}>سایر</option>
      </select>
    </div>
    <div class="form-group">
      <label>کد ملی / شناسه ملی</label>
      <input type="text" name="national_id" value="{{ old('national_id', $organization->national_id) }}">
    </div>
    <div class="form-group">
      <label>شماره ثبت</label>
      <input type="text" name="registration_no" value="{{ old('registration_no', $organization->registration_no) }}">
    </div>
    <div class="form-group">
      <label>آدرس</label>
      <input type="text" name="address" value="{{ old('address', $organization->address) }}">
    </div>
    <div class="form-group">
      <label>نام مدیر</label>
      <input type="text" name="manager_name" value="{{ old('manager_name', $organization->manager_name) }}">
    </div>
    <div class="form-group">
      <label>وضعیت *</label>
      <select name="status" required>
        <option value="pending" {{ old('status', $organization->status)=='pending' ? 'selected' : '' }}>در انتظار تایید</option>
        <option value="active" {{ old('status', $organization->status)=='active' ? 'selected' : '' }}>فعال</option>
        <option value="suspended" {{ old('status', $organization->status)=='suspended' ? 'selected' : '' }}>متوقف</option>
      </select>
    </div>
    <button class="btn btn-gold" type="submit">به‌روزرسانی سازمان</button>
    <a class="btn btn-line" href="{{ route('admin.organizations.show', $organization) }}">لغو</a>
  </form>
</div>
@endsection
