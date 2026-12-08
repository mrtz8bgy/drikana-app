@extends('layouts.app')
@section('title','سفارشات تعمیر — DRIKANA')
@section('content')
<div class="admin-page"><div class="admin-header"><div><span class="admin-eyebrow">تعمیر و نگهداری</span><h1>سفارشات تعمیر</h1><p>پشتیبانی مشتریان مهمان و اعضا، کارشناس و زمان‌بندی</p></div><a class="btn btn-gold" href="{{ route('production.repairs.create') }}">＋ سفارش تعمیر جدید</a></div>
<div class="table-card"><div class="table-responsive"><table><thead><tr><th>شماره</th><th>کارگاه / محل</th><th>مشتری</th><th>کارشناس</th><th>عنوان</th><th>وضعیت</th><th>بازه</th><th>عملیات</th></tr></thead><tbody>
@foreach($orders as $o)
<tr>
<td><strong>{{ $o->repair_number }}</strong></td>
<td>{{ $o->workshop?->name ?? 'محل مشتری' }}</td>
<td>{{ $o->customer?->name ?? $o->customer_name ?? 'مهمان' }}<small>{{ $o->customer_phone }}</small></td>
<td>{{ $o->assignedUser?->name ?? 'تعیین نشده' }}</td>
<td>{{ $o->title }}</td>
<td>{{ $o->status }}</td>
<td>{{ $o->scheduled_start?->format('Y/m/d') ?? '—' }} تا {{ $o->scheduled_end?->format('Y/m/d') ?? '—' }}</td>
<td><a class="action-btn" href="{{ route('production.repairs.show',$o) }}">مشاهده</a></td>
</tr>
@endforeach
</tbody></table></div></div>{{ $orders->links() }}
</div>
@endsection
