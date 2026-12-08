@extends('layouts.app')
@section('title','کارگاه‌ها — DRIKANA')
@section('content')
<h1>مدیریت کارگاه‌ها</h1>
<form method="POST" action="{{ route('production.workshops.store') }}">@csrf
<label>نام کارگاه</label><input name="name" required>
<label>کد کارگاه</label><input name="code" required>
<label>مدیر</label><input name="manager_name">
<label>تلفن</label><input name="phone">
<label>آدرس</label><input name="address">
<label>وضعیت</label><select name="status"><option value="active">فعال</option><option value="inactive">غیرفعال</option><option value="maintenance">صیقل و تعمیر</option></select>
<button class="btn btn-gold" style="margin-top:12px">ثبت کارگاه</button>
</form>
<h2 style="margin-top:30px">لیست کارگاه‌ها</h2>
<table>
<tr><th>نام</th><th>کد</th><th>مدیر</th><th>تلفن</th><th>وضعیت</th><th>عملیات</th></tr>
@foreach($workshops as $w)
<tr>
<td>{{ $w->name }}</td><td>{{ $w->code }}</td><td>{{ $w->manager_name ?? '—' }}</td><td>{{ $w->phone ?? '—' }}</td>
<td>{{ $w->status }}</td>
<td>
<form method="POST" action="{{ route('production.workshops.update',$w) }}" style="display:inline">@csrf @method('PUT')
<select name="status" style="padding:4px"><option value="active" {{ $w->status=='active'?'selected':'' }}>فعال</option><option value="inactive" {{ $w->status=='inactive'?'selected':'' }}>غیرفعال</option><option value="maintenance" {{ $w->status=='maintenance'?'selected':'' }}>صیقل</option></select><button class="btn btn-line" style="padding:4px 10px">ذخیره</button></form>
<form method="POST" action="{{ route('production.workshops.destroy',$w) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line" style="padding:4px 10px">حذف</button></form>
</td>
</tr>
@endforeach
</table>{{ $workshops->links() }}
@endsection
