@extends('layouts.app')
@section('title','مقالات — DRIKANA')
@section('content')
<h1>مقالات طلا و جواهر</h1><a class="btn btn-gold" href="{{ route('admin.articles.create') }}">+ مقاله جدید</a>
<form method="GET"><input name="q" value="{{ request('q') }}" placeholder="جستجوی عنوان…"><button class="btn btn-gold" style="margin-top:8px">جستجو</button></form>
<table><tr><th>عنوان</th><th>دسته</th><th>وضعیت</th><th>بازدید</th><th>عملیات</th></tr>
@foreach($articles as $a)<tr><td>{{ $a->title }}</td><td>{{ $a->category?->name ?? '—' }}</td><td>{{ $a->status==='published'?'منتشرشده':'پیش‌نویس' }}</td><td>{{ $a->views }}</td>
<td><a href="{{ route('admin.articles.edit',$a) }}">ویرایش</a>
<form method="POST" action="{{ route('admin.articles.destroy',$a) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-line">حذف</button></form></td></tr>@endforeach</table>
{{ $articles->links() }}
@endsection
