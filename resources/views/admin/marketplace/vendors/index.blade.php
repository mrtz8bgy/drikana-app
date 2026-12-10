@extends('layouts.app')
@section('title','فروشندگان — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">مالکین و فروشگاه‌ها</span><h1>فروشندگان و مالکین</h1><p>مدیریت واحدهای تجاری و صاحبان مالکیت</p></div><a class="btn btn-gold" href="{{ route('marketplace.vendors.create') }}">＋ فروشنده جدید</a></div>
@if($errors->any())<div class="alert alert-err">{{ $errors->first() }}</div>@endif
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>نام فروشنده</th><th>کد ملی</th><th>وضعیت</th><th>موجودی کیف پول</th><th>کاربر مرتبط</th><th>عملیات</th></tr></thead><tbody>
@forelse($vendors as $v)<tr><td><strong>{{ $v->name }}</strong></td><td>{{ $v->national_id ?? '—' }}</td><td><span class="status-chip {{ $v->status==='active'?'success':'neutral' }}">{{ $v->status }}</span></td><td>{{ number_format((float) ($v->wallet?->balance ?? 0)) }} تومان</td><td>{{ $v->user?->name ?? '—' }}</td><td><div class="table-actions"><a class="action-btn" href="{{ route('marketplace.vendors.edit',$v) }}">ویرایش</a><form method="POST" action="{{ route('marketplace.vendors.destroy',$v) }}" onsubmit="return confirm('فروشنده حذف شود؟')">@csrf @method('DELETE')<button class="action-btn danger">حذف</button></form></div></td></tr>
@empty<tr><td colspan="6"><div class="empty-state"><strong>فروشنده‌ای ثبت نشده است</strong></div></td></tr>@endforelse
</tbody></table></div></div>{{ $vendors->links() }}</div>
@endsection
