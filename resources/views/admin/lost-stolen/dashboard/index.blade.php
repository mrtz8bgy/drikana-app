@extends('layouts.app')
@section('title','داشبورد مفقودی و مسروقه — DRIKANA')
@section('content')
<h1>داشبورد مدیریت اشیای قیمتی مفقودی و مسروقه</h1>
<div class="grid grid-4">
  <div class="card"><div class="art">📉</div><strong>مفقودی کل</strong><div class="price">{{ $stats['total_lost'] }}</div></div>
  <div class="card"><div class="art">🚨</div><strong>سرقت کل</strong><div class="price">{{ $stats['total_stolen'] }}</div></div>
  <div class="card"><div class="art">⏳</div><strong>در انتظار بررسی</strong><div class="price">{{ $stats['pending_review'] }}</div></div>
  <div class="card"><div class="art">✅</div><strong>تأیید داخلی</strong><div class="price">{{ $stats['internal_approved'] }}</div></div>
  <div class="card"><div class="art">🔍</div><strong>در حال پیگیری</strong><div class="price">{{ $stats['in_progress'] }}</div></div>
  <div class="card"><div class="art">🔍</div><strong>پیدا شده</strong><div class="price">{{ $stats['found'] }}</div></div>
  <div class="card"><div class="art">📦</div><strong>تتحویل شده</strong><div class="price">{{ $stats['delivered'] }}</div></div>
  <div class="card"><div class="art">📋</div><strong>مختومه</strong><div class="price">{{ $stats['closed'] }}</div></div>
</div>
<div class="sec-head"><h2>گزارش‌های اخیر</h2></div>
<table>
<tr><th>شماره گزارش</th><th>شماره شناسانه</th><th>نوع حادثه</th><th>وضعیت</th><th> گزارش‌دهنده</th><th>تاریخ</th></tr>
@foreach($recent as $r)
<tr>
<td><strong>{{ $r->report_number }}</strong></td>
<td>{{ $r->originCertificate->origin_id }}</td>
<td>{{ $r->incident_type=='stolen'?'سرقت':'مفقودی' }}</td>
<td>{{ $r->status }}</td>
<td>{{ $r->reporter->name }}</td>
<td>{{ $r->created_at?->format('Y/m/d H:i') }}</td>
</tr>
@endforeach
</table>
<a class="btn btn-line" href="{{ route('lost-stolen.reports.index') }}">مشاهده همه گزارش‌ها ←</a>
@endsection
