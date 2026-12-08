@extends('layouts.app')
@section('title','مدیریت نظرات — DRIKANA')
@section('content')
<h1>مدیریت نظرات محصولات</h1>
<table>
<tr><th>محصول</th><th>کاربر</th><th>امتیاز</th><th>نظر</th><th>تایید شده</th><th>تاریخ</th><th>عملیات</th></tr>
@foreach($reviews as $r)
<tr>
<td>{{ $r->product->title }}</td><td>{{ $r->user->name ?? '—' }}</td><td>{{ $r->rating }}</td>
<td>{{ $r->comment ?? '—' }}</td>
<td>
<form method="POST" action="{{ route('admin.reviews.update',$r) }}" style="display:inline">@csrf @method('PATCH')
<label><input type="checkbox" name="is_approved" value="1" {{ $r->is_approved?'checked':'' }} onchange="this.form.submit()"> تایید</label>
</form>
</td>
<td>{{ $r->created_at?->format('Y/m/d') }}</td>
<td><form method="POST" action="{{ route('admin.reviews.destroy',$r) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line" style="padding:4px 10px">حذف</button></form></td>
</tr>
@endforeach
</table>{{ $reviews->links() }}
@endsection
