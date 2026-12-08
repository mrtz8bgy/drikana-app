@extends('layouts.app')
@section('title','مدیریت نوتیفیکیشن‌ها — DRIKANA')
@section('content')
<h1>ارسال نوتیفیکیشن</h1>
<form method="POST" action="{{ route('admin.notifications.store') }}">@csrf
<label>کاربر (ID)</label><input name="user_id" type="number" value="1" required>
<label>عنوان</label><input name="title" required>
<label>پیام</label><textarea name="message" rows="2"></textarea>
<label>نوع</label><input name="type" value="info">
<label>لینک</label><input name="url" placeholder="/customer/dashboard">
<button class="btn btn-gold" style="margin-top:12px">ارسال</button>
</form>
<h2 style="margin-top:30px">آخرین نوتیفیکیشن‌ها</h2>
<table><tr><th>کاربر</th><th>عنوان</th><th>پیام</th><th>تاریخ</th></tr>
@foreach($notifications as $n)<tr><td>{{ $n->user->name ?? '—' }}</td><td>{{ $n->title }}</td><td>{{ $n->message }}</td><td>{{ $n->created_at?->format('Y/m/d H:i') }}</td></tr>@endforeach</table>
@endsection
