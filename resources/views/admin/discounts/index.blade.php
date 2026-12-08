@extends('layouts.app')
@section('title','کد تخفیف — DRIKANA')
@section('content')
<h1>مدیریت کد تخفیف</h1>
<form method="POST" action="{{ route('admin.discounts.store') }}">@csrf
<label>کد</label><input name="code" required>
<label>عنوان</label><input name="title" required>
<label>نوع</label><select name="type"><option value="percent">درصدی</option><option value="fixed">مبلغی</option></select>
<label>مقدار</label><input name="value" type="number" step="0.01" required>
<label>حداقل سفارش</label><input name="min_order" type="number" step="0.01">
<label>حداکثر تخفیف</label><input name="max_discount" type="number" step="0.01">
<label>تاریخ انقضا</label><input name="expires_at" type="date">
<label>محدودیت استفاده</label><input name="usage_limit" type="number">
<label><input type="checkbox" name="is_active" value="1" checked style="width:auto"> فعال</label>
<button class="btn btn-gold" style="margin-top:12px">ثبت کد تخفیف</button>
</form>
<h2 style="margin-top:30px">کدهای ثبت‌شده</h2>
<table>
<tr><th>کد</th><th>عنوان</th><th>نوع</th><th>مقدار</th><th>فعال</th><th>استفاده</th><th>عملیات</th></tr>
@foreach($discounts as $d)
<tr>
<td>{{ $d->code }}</td><td>{{ $d->title }}</td><td>{{ $d->type }}</td><td>{{ $d->value }}</td>
<td>{{ $d->is_active?'بله':'خیر' }}</td><td>{{ $d->used_count }}</td>
<td>
<form method="POST" action="{{ route('admin.discounts.update',$d) }}" style="display:inline">@csrf @method('PATCH')
<label><input type="checkbox" name="is_active" value="1" {{ $d->is_active?'checked':'' }} onchange="this.form.submit()"> فعال</label>
</form>
<form method="POST" action="{{ route('admin.discounts.destroy',$d) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line" style="padding:4px 10px">حذف</button></form>
</td>
</tr>
@endforeach
</table>{{ $discounts->links() }}
@endsection
