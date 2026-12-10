@extends('layouts.app')
@section('title','مشاهده کاربر — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">پروفایل کاربر</span><h1>{{ $user->name }}</h1><p>{{ $user->email }}</p></div><div class="header-actions"><a class="btn btn-line" href="{{ route('admin.users.index') }}">بازگشت</a><a class="btn btn-gold" href="{{ route('admin.users.edit',$user) }}">ویرایش</a></div></div>
  <div class="detail-grid">
    <div class="detail-card"><span>وضعیت حساب</span><strong>{{ $user->status==='active'?'فعال':'معلق' }}</strong></div>
    <div class="detail-card"><span>نوع کاربر</span><strong>{{ ['admin'=>'مدیر','store-manager'=>'مدیر فروشگاه','customer'=>'مشتری','vendor'=>'فروشنده','maker'=>'سازنده','repairer'=>'تعمیرکار'][$user->user_type] ?? $user->user_type }}</strong></div>
    <div class="detail-card"><span>تأیید هویت</span><strong>{{ $user->is_verified?'تأیید شده':'تأیید نشده' }}</strong></div>
    <div class="detail-card"><span>تعداد نقش‌ها</span><strong>{{ $user->roles->count() }}</strong></div>
  </div>
  <div class="admin-form-section"><div class="section-title"><strong>اطلاعات تماس و نقش‌ها</strong></div><div class="detail-list"><div><span>موبایل</span><strong>{{ $user->mobile ?: '—' }}</strong></div><div><span>کد ملی</span><strong>{{ $user->national_code ?: '—' }}</strong></div><div><span>نقش‌ها</span><strong>{{ $user->roles->pluck('name')->join('، ') ?: 'بدون نقش' }}</strong></div><div><span>تاریخ عضویت</span><strong>{{ $user->created_at?->format('Y/m/d') }}</strong></div></div></div>
</div>
@endsection
