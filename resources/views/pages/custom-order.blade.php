@extends('layouts.app')
@section('title','سفارش‌سازی اختصاصی — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">طراحی اختصاصی</span><h1>سفارش‌سازی زیورآلات</h1><p>طراحی و ساخت محصول منحصر به فرد</p></div></div>
  <div class="cms-content"><p>{{ $content }}</p></div>
  <div class="grid grid-4">
    <div class="card cat-card"><strong>۱. مشاوره و ایده</strong><small>انتخاب سبک، مدل و بودجه</small></div>
    <div class="card cat-card"><strong>۲. طرح و پیش‌نمایش</strong><small>طراحی سه‌بعدی و تأیید نهایی</small></div>
    <div class="card cat-card"><strong>۳. ساخت و کنترل</strong><small>ساخت، پولیش و کنترل کیفیت</small></div>
    <div class="card cat-card"><strong>۴. تحویل و گواهی</strong><small>تحویل همراه با شناسنامه دیجیتال</small></div>
  </div>
  <div style="margin-top:20px"><a class="btn btn-gold" href="{{ route('pages.contact') }}">درخواست مشاوره اختصاصی</a></div>
</div>
@endsection
