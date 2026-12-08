@extends('layouts.app')
@section('title','نقش جدید — DRIKANA')
@section('content')
<h1>نقش جدید</h1>
<form method="POST" action="{{ route('admin.roles.store') }}">@csrf
<label>نام</label><input name="name" required>
<label>اسلاگ (انگلیسی)</label><input name="slug" required>
<label>توضیح</label><input name="description">
<label>مجوزها</label>
@foreach($permissions as $p)<label><input type="checkbox" name="permissions[]" value="{{ $p->id }}" style="width:auto"> {{ $p->name }} ({{ $p->slug }})</label>@endforeach
<button class="btn btn-gold" style="margin-top:12px">ذخیره</button></form>
@endsection
