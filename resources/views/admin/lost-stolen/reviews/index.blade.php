@extends('layouts.app')
@section('title','بررسی گزارش‌ها — DRIKANA')
@section('content')
<h1>بررسی و تأیید گزارش‌های مفقودی و مسروقه</h1>
<table>
<tr><th>شماره گزارش</th><th>شناسه کالا</th><th>نوع حادثه</th><th>وضعیت فعلی</th><th>گزارش‌دهنده</th><th>تاریخ ثبت</th><th>عملیات</th></tr>
@foreach($reviews as $r)
<tr>
<td><strong>{{ $r->report->report_number }}</strong></td>
<td>{{ $r->report->originCertificate->origin_id }}</td>
<td>{{ $r->report->incident_type=='stolen'?'سرقت':'مفقودی' }}</td>
<td>{{ $r->report->status }}</td>
<td>{{ $r->report->reporter->name }}</td>
<td>{{ $r->report->created_at?->format('Y/m/d H:i') }}</td>
<td><a class="btn btn-line" href="{{ route('lost-stolen.reports.show',$r->report) }}" style="padding:4px 10px">بررسی →</a></td>
</tr>
@endforeach
</table>{{ $reviews->links() }}
<a class="btn btn-line" href="{{ route('lost-stolen.dashboard') }}">بازگشت به داشبورد ←</a>
@endsection
