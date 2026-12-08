@extends('layouts.app')
@section('title','گزارش مشتریان — DRIKANA')
@section('content')
<h1>گزارش مشتریان (بر اساس تعداد سفارش)</h1>
<table>
<tr><th>مشتری</th><th>ایمیل</th><th>تعداد سفارشات</th><th>تاریخ عضویت</th></tr>
@foreach($customers as $c)
<tr>
<td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->orders_count }}</td><td>{{ $c->created_at?->format('Y/m/d') }}</td>
</tr>
@endforeach
</table>{{ $customers->links() }}
<a class="btn btn-line" href="{{ route('admin.reports.index') }}">بازگشت ←</a>
