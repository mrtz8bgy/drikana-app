@extends('layouts.app')
@section('title','بررسی گزارش‌ها — DRIKANA')
@section('content')
<h1>بررسی و تأیید گزارش‌های مفقودی و مسروقه</h1>
<table>
<tr><th>شماره گزارش</th><th>شناسه کالا</th><th>نوع حادثه</th><th>وضعیت فعلی</th><th>گزارش‌دهنده</th><th>تاریخ ثبت</th><th>عملیات</th></tr>
@forelse($reviews as $r)
<tr>
<td><strong>{{ $r->report?->report_number ?? 'گزارش در دسترس نیست' }}</strong></td>
<td>{{ $r->report?->originCertificate?->origin_id ?? 'شناسنامه در دسترس نیست' }}</td>
<td>{{ $r->report?->incidentTypeLabel() ?? '—' }}</td>
<td>{{ $r->report?->statusLabel() ?? '—' }}</td>
<td>{{ $r->report?->reporter?->name ?? 'کاربر حذف‌شده' }}</td>
<td>{{ $r->report?->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
<td>@if($r->report)<a class="btn btn-line" href="{{ route('lost-stolen.reports.show',$r->report) }}" style="padding:4px 10px">بررسی</a>@else — @endif</td>
</tr>
@empty
<tr><td colspan="7" class="table-empty-state">گزارشی در انتظار بررسی نیست. موارد جدید پس از ثبت در این بخش ظاهر می‌شوند.</td></tr>
@endforelse
</table>{{ $reviews->links() }}
<a class="btn btn-line" href="{{ route('lost-stolen.dashboard') }}">بازگشت به داشبورد ←</a>
@endsection
