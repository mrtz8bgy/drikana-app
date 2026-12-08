@extends('layouts.app')
@section('title','مجوزها — DRIKANA')
@section('content')
<h1>مجوزها</h1>
<form method="POST" action="{{ route('admin.permissions.store') }}">@csrf
<label>نام</label><input name="name" required>
<label>اسلاگ</label><input name="slug" required placeholder="product.view">
<label>ماژول</label><input name="module">
<button class="btn btn-gold" style="margin-top:8px">افزودن مجوز</button></form>
<table><tr><th>نام</th><th>اسلاگ</th><th>ماژول</th></tr>
@foreach($permissions as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->slug }}</td><td>{{ $p->module }}</td></tr>@endforeach</table>
{{ $permissions->links() }}
@endsection
