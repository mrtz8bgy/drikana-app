@extends('layouts.app')
@section('title','گزارش محصولات — DRIKANA')
@section('content')
<h1>گزارش محصولات (بر اساس بازدید)</h1>
<table>
<tr><th>محصول</th><th>فروشگاه</th><th>عیار</th><th>وزن</th><th>بازدید</th><th>موجودی</th></tr>
@foreach($products as $p)
<tr>
<td>{{ $p->title }}</td><td>{{ $p->store?->name ?? 'DRIKANA' }}</td>
<td>{{ $p->karat }} عیار</td><td>{{ $p->weight }} گرم</td>
<td>{{ $p->views }}</td>
<td>{{ $p->variants->first()?->inventory?->quantity ?? 0 }} عدد</td>
</tr>
@endforeach
</table>{{ $products->links() }}
<a class="btn btn-line" href="{{ route('admin.reports.index') }}">بازگشت ←</a>
