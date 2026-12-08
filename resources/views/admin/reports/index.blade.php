@extends('layouts.app')
@section('title','گزارش‌ها — DRIKANA')
@section('content')
<h1>گزارش‌های سیستم</h1>
<a class="btn btn-gold" href="{{ route('admin.reports.dashboard') }}">داشبورد آنالیتیکس ←</a>
<table>
<tr><th>عنوان</th><th>نوع</th><th>دوره</th><th>مبلغ کل</th><th>تعداد رکورد</th><th>تولیدکننده</th><th>تاریخ</th><th>عملیات</th></tr>
@foreach($reports as $r)
<tr>
<td>{{ $r->title }}</td><td>{{ $r->type }}</td>
<td>{{ $r->period_from?->format('Y/m/d') }} تا {{ $r->period_to?->format('Y/m/d') }}</td>
<td>{{ number_format($r->total_amount) }} تومان</td>
<td>{{ $r->record_count }}</td>
<td>{{ $r->generatedBy->name ?? '—' }}</td>
<td>{{ $r->created_at?->format('Y/m/d H:i') }}</td>
<td><form method="POST" action="{{ route('admin.reports.destroy',$r) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line" style="padding:4px 10px">حذف</button></form></td>
</tr>
@endforeach
</table>{{ $reports->links() }}
