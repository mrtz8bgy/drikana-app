@extends('layouts.app')
@section('title','گزارش {{$incidentReport->report_number}} — DRIKANA')
@section('content')
<div class="admin-header">
  <div><span class="admin-eyebrow">پیگیری گزارش</span><h1>گزارش #{{ $incidentReport->report_number }}</h1><p>وضعیت فعلی: <span class="status-chip {{ $incidentReport->status==='found' ? 'success' : 'neutral' }}">{{ $incidentReport->statusLabel() }}</span></p></div>
  @if($incidentReport->canBeMarkedFound())
    <form method="POST" action="{{ route('customer.lost-stolen.reports.found',$incidentReport) }}">@csrf<button class="btn btn-gold" type="submit">اعلام پیدا شدن کالا</button></form>
  @endif
</div>
<div class="grid grid-4">
  <div class="card"><div class="art">🆔</div><strong>شماره گزارش</strong><div class="price">{{ $incidentReport->report_number }}</div></div>
  <div class="card"><div class="art">💎</div><strong>شناسه کالا</strong><div class="price">{{ $incidentReport->originCertificate->origin_id }}</div></div>
  <div class="card"><div class="art">📊</div><strong>نوع حادثه</strong><div>{{ $incidentReport->incidentTypeLabel() }}</div></div>
  <div class="card"><div class="art">📋</div><strong>وضعیت</strong><div>{{ $incidentReport->statusLabel() }}</div></div>
</div>
<h2>شرح حادثه</h2><p>{{ $incidentReport->incident_description ?: 'شرحی برای این حادثه ثبت نشده است.' }}</p>
<h2>پیوست‌ها</h2>
<table>
<tr><th>نام فایل</th><th>نوع</th><th>حجم</th><th>تاریخ بارگذاری</th></tr>
@forelse($incidentReport->attachments as $a)
<tr>
<td>{{ $a->original_filename }}</td><td>{{ $a->attachment_type }}</td>
<td>{{ number_format($a->file_size/1024,2) }} کیلوبایت</td>
<td>{{ $a->uploaded_at?->format('Y/m/d H:i') }}</td>
</tr>
@empty
<tr><td colspan="4" class="table-empty-state">هنوز مدرکی برای این گزارش بارگذاری نشده است.</td></tr>
@endforelse
</table>
<a class="btn btn-line" href="{{ route('customer.lost-stolen.reports.index') }}">بازگشت به لیست ←</a>
@endsection
