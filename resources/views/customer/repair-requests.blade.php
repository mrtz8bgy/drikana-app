@extends('layouts.app')
@section('title','درخواست‌های تعمیر من — DRIKANA')
@section('content')
<h1>درخواست‌های تعمیر من</h1>
<a class="btn btn-gold" href="{{ route('customer.repair.request') }}" style="margin-bottom:12px">+ درخواست تعمیر جدید</a>
<table>
<tr><th>شماره</th><th>کارگاه</th><th>عنوان</th><th>مشکل</th><th>وضعیت</th><th>تاریخ</th></tr>
@forelse($repairs as $r)
<tr>
<td><strong>{{ $r->repair_number }}</strong></td>
<td>{{ $r->workshop?->name ?? 'در محل مشتری' }}</td>
<td>{{ $r->title }}</td>
<td>{{ $r->problem_description }}</td>
<td>{{ $r->status }}</td>
<td>{{ $r->created_at?->format('Y/m/d H:i') }}</td>
</tr>
@empty
<tr><td colspan="6" style="text-align:center">درخواست تعمیر ثبت نشده است.</td></tr>
@endforelse
</table>{{ $repairs->links() }}
<a class="btn btn-line" href="{{ route('customer.dashboard') }}">بازگشت به داشبورد ←</a>
@endsection
