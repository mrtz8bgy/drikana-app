@extends('layouts.app')
@section('title','نوتیفیکیشن‌ها — DRIKANA')
@section('content')
<h2>نوتیفیکیشن‌ها</h2>
<a class="btn btn-gold" href="{{ route('customer.notifications.read-all') }}" style="margin-bottom:12px">علامت‌گذاری همه به عنوان خوانده شده</a>
<table>
<tr><th>نوع</th><th>عنوان</th><th>پیام</th><th>وضعیت</th><th>تاریخ</th><th>عملیات</th></tr>
@forelse($notifications as $n)
<tr>
<td>{{ $n->type }}</td><td>{{ $n->title }}</td><td>{{ $n->message }}</td>
<td>{{ $n->is_read?'خوانده شده':'خوانده نشده' }}</td>
<td>{{ $n->created_at?->format('Y/m/d H:i') }}</td>
<td>
@if(!$n->is_read)
<a class="btn btn-line" href="{{ route('customer.notifications.read',$n) }}" style="padding:4px 10px">خوانده شد</a>
@else—
@endif
</td>
</tr>
@empty
<tr><td colspan="6" style="text-align:center">نوتیفیکیشنی نیست.</td></tr>
@endforelse
</table>{{ $notifications->links() }}
<a class="btn btn-line" href="{{ route('customer.dashboard') }}">بازگشت به داشبورد</a>
@endsection
