@extends('layouts.app')
@section('title','ویرایش نقش — DRIKANA')
@section('content')
<h1>ویرایش نقش: {{ $role->name }}</h1>
<form method="POST" action="{{ route('admin.roles.update',$role) }}">@csrf @method('PUT')
<label>نام</label><input name="name" value="{{ $role->name }}" required>
<label>توضیح</label><input name="description" value="{{ $role->description }}">
<label>مجوزها</label>
@foreach($permissions as $p)<label><input type="checkbox" name="permissions[]" value="{{ $p->id }}" style="width:auto" {{ $role->permissions->contains($p->id) ? 'checked' : '' }}> {{ $p->name }} ({{ $p->slug }})</label>@endforeach
<button class="btn btn-gold" style="margin-top:12px">ذخیره</button></form>
@endsection
