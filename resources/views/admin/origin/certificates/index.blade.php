@extends('layouts.app')
@section('title','شماره شناسانه — DRIKANA')
@section('content')
<div class="admin-page">
<div class="admin-header"><div><span class="admin-eyebrow">گواهی اصالت و رهگیری</span><h1>شماره شناسانه طلا و جواهر</h1><p>مدیریت شناسنامه‌ها، مالکان و گزارش‌های PDF</p></div><a class="btn btn-gold" href="{{ route('origin.certificates.create') }}">＋ صدور شناسانه جدید</a></div>
<div class="admin-toolbar"><form method="GET" class="search-inline"><span>⌕</span><input name="q" value="{{ request('q') }}" placeholder="جستجو شناسانه، سریال یا محصول"><button class="btn btn-line">جستجو</button></form></div>
<div class="table-card"><div class="table-responsive"><table>
<thead>
<tr><th>شماره شناسانه</th><th>سریال</th><th>محصول</th><th>عیار</th><th>وزن</th><th>وضعیت</th><th>مالک فعلی</th><th>عملیات</th></tr>
</thead><tbody>
@forelse($certs as $c)
<tr>
<td><strong>{{ $c->origin_id }}</strong></td>
<td>{{ $c->serial }}</td>
<td>{{ $c->product?->title ?? '—' }}</td>
<td>{{ $c->karat ?? '—' }}</td>
<td>{{ $c->weight }} گرم</td>
<td>{{ $c->status }}</td>
<td>{{ $c->currentOwner()?->owned_by_name ?? '—' }}</td>
<td><div class="table-actions"><a class="action-btn" href="{{ route('origin.certificates.show',$c) }}">مشاهده</a><a class="action-btn" href="{{ route('origin.certificates.pdf',$c) }}">PDF</a></div></td>
</tr>
@empty
<tr><td colspan="8" class="table-empty-state">شناسنامه‌ای ثبت نشده است. برای شروع از «صدور شناسانه جدید» استفاده کنید.</td></tr>
@endforelse
</tbody></table></div></div>{{ $certs->links() }}
</div>
@endsection
