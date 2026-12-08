@extends('layouts.app')
@section('title','پیام‌های تماس — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">ارتباط با مشتریان</span><h1>پیام‌های تماس</h1><p>مدیریت درخواست‌ها و پاسخ‌ها</p></div></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>فرستنده</th><th>موضوع</th><th>پیام</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>
@forelse($messages as $message)
<tr><td><strong>{{ $message->name }}</strong><small>{{ $message->phone ?: $message->email }}</small></td><td>{{ $message->subject ?: 'بدون موضوع' }}</td><td>{{ \Illuminate\Support\Str::limit($message->message,80) }}</td><td><form method="POST" action="{{ route('admin.contact.update',$message) }}" class="quantity-form">@csrf @method('PATCH')<select name="status" onchange="this.form.submit()"><option value="new" {{ $message->status==='new'?'selected':'' }}>جدید</option><option value="read" {{ $message->status==='read'?'selected':'' }}>خوانده‌شده</option><option value="replied" {{ $message->status==='replied'?'selected':'' }}>پاسخ‌داده‌شده</option><option value="closed" {{ $message->status==='closed'?'selected':'' }}>بسته‌شده</option></select></form></td><td><form method="POST" action="{{ route('admin.contact.destroy',$message) }}" onsubmit="return confirm('پیام حذف شود؟')">@csrf @method('DELETE')<button class="action-btn danger">حذف</button></form></td></tr>
@empty<tr><td colspan="5"><div class="empty-state"><strong>پیامی ثبت نشده است</strong></div></td></tr>
@endforelse</tbody></table></div></div>{{ $messages->links() }}</div>
@endsection
