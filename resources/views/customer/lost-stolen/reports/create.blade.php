@extends('layouts.app')
@section('title','ثبت گزارش جدید — DRIKANA')
@section('content')
<h1>ثبت گزارش مفقودی یا سرقت</h1>
<form method="POST" action="{{ route('customer.lost-stolen.reports.store') }}">@csrf
<label>انتخاب کالا (بر اساس شناسانه)</label>
<select name="origin_certificate_id" required>
  <option value="">انتخاب کالا</option>
  @foreach($certs as $c)
  <option value="{{ $c->id }}">{{ $c->origin_id }} — {{ $c->product?->title ?? 'بدون نام' }}</option>
  @endforeach
</select>
<label>نوع حادثه</label><select name="incident_type" required>
  <option value="lost">مفقودی</option><option value="stolen">سرقت</option>
</select>
<label>تاریخ وقوع حادثه</label><input name="incident_date" type="date" required>
<label>ساعت تقریبی</label><input name="incident_time" type="time" required>
<label>استان</label><input name="province" required>
<label>شهر</label><input name="city" required>
<label>آدرس دقیق</label><textarea name="exact_address" rows="2" required></textarea>
<label>شرح کامل اتفاق</label><textarea name="incident_description" rows="4" required></textarea>
<label>نام گزارش‌دهنده</label><input name="reporter_name" required>
<label>تلفن گزارش‌دهنده</label><input name="reporter_phone" required>
<label>شماره گزارش پلیس (اختیاری)</label><input name="police_report_number">
<label>یادداشت تکمیلی</label><textarea name="additional_notes" rows="2"></textarea>
<label><input type="checkbox" name="is_draft" value="1" checked style="width:auto"> ذخیره به‌صورت پیش‌نویس</label>
<button class="btn btn-gold" style="margin-top:12px">ثبت گزارش</button>
</form>
<a class="btn btn-line" href="{{ route('customer.lost-stolen.reports.index') }}">بازگشت به لیست ←</a>
@endsection
