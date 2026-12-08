@extends('layouts.app')
@section('title','گزارش {{$incidentReport->report_number}} — DRIKANA')
@section('content')
<h1>گزارش #{{ $incidentReport->report_number }}</h1>
<div class="grid grid-4">
  <div class="card"><div class="art">🆔</div><strong>شماره گزارش</strong><div class="price">{{ $incidentReport->report_number }}</div></div>
  <div class="card"><div class="art">💎</div><strong>شناسه کالا</strong><div class="price">{{ $incidentReport->originCertificate->origin_id }}</div></div>
  <div class="card"><div class="art">📊</div><strong>نوع حادثه</strong><div>{{ $incidentReport->incident_type=='stolen'?'سرقت':'مفقودی' }}</div></div>
  <div class="card"><div class="art">📋</div><strong>وضعیت</strong><div>{{ $incidentReport->status }}</div></div>
</div>
<h2>شرح حادثه</h2><p>{{ $incidentReport->incident_description }}</p>
<h2>پیوست‌ها</h2>
<table>
<tr><th>نام فایل</th><th>نوع</th><th>حجم</th><th>تاریخ بارگذاری</th></tr>
@foreach($incidentReport->attachments as $a)
<tr>
<td>{{ $a->original_filename }}</td><td>{{ $a->attachment_type }}</td>
<td>{{ number_format($a->file_size/1024,2) }} کیلوبایت</td>
<td>{{ $a->uploaded_at?->format('Y/m/d H:i') }}</td>
</tr>
@endforeach
</table>
<a class="btn btn-line" href="{{ route('customer.lost-stolen.reports.index') }}">بازگشت به لیست ←</a>
@endsection
