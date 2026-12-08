@extends('layouts.app')
@section('title','نقش‌ها — DRIKANA')
@section('content')
<h1>نقش‌ها</h1><a class="btn btn-gold" href="{{ route('admin.roles.create') }}">+ نقش جدید</a>
<table><tr><th>نام</th><th>اسلاگ</th><th>مجوزها</th><th>عملیات</th></tr>
@foreach($roles as $r)<tr><td>{{ $r->name }}</td><td>{{ $r->slug }}</td><td>{{ $r->permissions->count() }} مجوز</td>
<td><a href="{{ route('admin.roles.edit',$r) }}">ویرایش</a>
<form method="POST" action="{{ route('admin.roles.destroy',$r) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line">حذف</button></form></td></tr>@endforeach</table>
{{ $roles->links() }}
@endsection
