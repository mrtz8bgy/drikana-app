@extends('layouts.app')
@section('title','پرونده‌های مفقودی و مسروقه — DRIKANA')
@section('content')
<h1>پرونده‌های ثبت‌شده</h1>
<form method="GET" style="margin-bottom:20px">
  <label>جستجو (شماره گزارش / شناسانه / وضعیت)</label>
  <input name="search" value="{{ request('search') }}" placeholder="جستجو…" style="width:260px;padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
  <label>وضعیت</label>
  <select name="status" style="padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
    <option value="">همه وضعیت‌ها</option>
    <option value="draft" {{ request('status')=='draft'?'selected':'' }}>پیش‌نویس</option>
    <option value="pending_review" {{ request('status')=='pending_review'?'selected':'' }}>در انتظار بررسی</option>
    <option value="internal_approved" {{ request('status')=='internal_approved'?'selected':'' }}>تأیید داخلی</option>
    <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>رد شده</option>
    <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>در حال پیگیری</option>
    <option value="found" {{ request('status')=='found'?'selected':'' }}>پیدا شده</option>
    <option value="closed" {{ request('status')=='closed'?'selected':'' }}>مختومه</option>
  </select>
  <label>نوع حادثه</label>
  <select name="incident_type" style="padding:8px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--ink)">
    <option value="">همه نوع‌ها</option>
    <option value="lost" {{ request('incident_type')=='lost'?'selected':'' }}>مفقودی</option>
    <option value="stolen" {{ request('incident_type')=='stolen'?'selected':'' }}>سرقت</option>
  </select>
  <button class="btn btn-gold" style="margin-top:8px">جستجو</button>
</form>
<table>
<tr><th>شماره گزارش</th><th>شماره شناسانه</th><th>نوع حادثه</th><th>وضعیت</th><th>گزارش‌دهنده</th><th>تاریخ حادثه</th><th>عملیات</th></tr>
@foreach($reports as $r)
<tr>
<td><strong>{{ $r->report_number }}</strong></td>
<td><a href="{{ route('origin.certificates.show',$r->originCertificate->id) }}">{{ $r->originCertificate->origin_id }}</a></td>
<td>{{ $r->incident_type=='stolen'?'سرقت':'مفقودی' }}</td>
<td>{{ $r->status }}</td>
<td>{{ $r->reporter->name }}</td>
<td>{{ $r->incident_date?->format('Y/m/d') }}</td>
<td><a class="btn btn-line" href="{{ route('lost-stolen.reports.show',$r) }}" style="padding:4px 10px">مشاهده</a></td>
</tr>
@endforeach
</table>{{ $reports->links() }}
<a class="btn btn-gold" href="{{ route('lost-stolen.reports.create') }}">+ ثبت گزارش جدید</a>
@endsection
