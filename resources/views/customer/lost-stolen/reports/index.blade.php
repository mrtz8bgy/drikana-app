@extends('layouts.app')
@section('title','گزارش‌های من — DRIKANA')
@section('content')
<h1>گزارش‌های مفقودی و مسروقه من</h1>
<a class="btn btn-gold" href="{{ route('customer.lost-stolen.reports.create') }}">+ ثبت گزارش جدید</a>
<table>
<tr><th>شماره گزارش</th><th>شناسه کالا</th><th>نوع حادثه</th><th>وضعیت</th><th>تاریخ ثبت</th></tr>
@foreach($reports as $r)
<tr>
<td><strong>{{ $r->report_number }}</strong></td>
<td>{{ $r->originCertificate->origin_id }}</td>
<td>{{ $r->incident_type=='stolen'?'سرقت':'مفقودی' }}</td>
<td>{{ $r->status }}</td>
<td>{{ $r->created_at?->format('Y/m/d H:i') }}</td>
</tr>
@endforeach
</table>{{ $reports->links() }}
<a class="btn btn-line" href="{{ route('customer.dashboard') }}">بازگشت به داشبورد ←</a>
@endsection
