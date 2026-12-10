@extends('layouts.app')
@section('title','جزئیات سفارش تعمیر — DRIKANA')
@section('content')
<h1>سفارش تعمیر #{{ $order->repair_number }}</h1>
@if($order->images)
<div class="grid grid-4">@foreach($order->images as $image)<div class="card"><img src="{{ asset('storage/'.$image) }}" style="width:100%;height:150px;object-fit:cover;border-radius:10px" alt="تصویر تعمیر"></div>@endforeach</div>
@endif
<div class="grid grid-4">
  <div class="card"><div class="art">🏭</div><strong>کارگاه</strong><div>{{ $order->workshop?->name ?? 'در محل مشتری' }}</div></div>
  <div class="card"><div class="art">👤</div><strong>مشتری</strong><div>{{ $order->customer?->name ?? $order->customer_name ?? 'مهمان' }}</div></div>
  <div class="card"><div class="art">🆔</div><strong>شناسه کالا</strong><div>{{ $order->certificate?->origin_id ?? '—' }}</div></div>
  <div class="card"><div class="art">📋</div><strong>وضعیت</strong><div>{{ $order->status }}</div></div>
  <div class="card"><div class="art">💳</div><strong>وضعیت پرداخت</strong><div>{{ ['unpaid'=>'پرداخت‌نشده','paid'=>'پرداخت‌شده','refunded'=>'مستردشده'][$order->payment_status] ?? $order->payment_status }}</div></div>
  <div class="card"><div class="art">💰</div><strong>هزینه بررسی</strong><div class="price">{{ number_format($order->assessment_fee ?? 0) }} تومان</div></div>
  <div class="card"><div class="art">💰</div><strong>هزینه تعمیر</strong><div class="price">{{ number_format($order->repair_cost ?? 0) }} تومان</div></div>
  <div class="card"><div class="art">📅</div><strong>تاریخ دریافت</strong><div>{{ $order->received_at?->format('Y/m/d') ?? '—' }}</div></div>
  <div class="card"><div class="art">👨‍🔧</div><strong>کارشناس</strong><div>{{ $order->assignedUser?->name ?? 'تعیین نشده' }}</div></div>
  <div class="card"><div class="art">📍</div><strong>محل انجام</strong><div>{{ $order->service_location==='customer'?'محل مشتری':'کارگاه' }}</div></div>
  <div class="card"><div class="art">☎️</div><strong>تماس مشتری</strong><div>{{ $order->customer_phone ?? $order->customer?->mobile ?? '—' }}</div></div>
  <div class="card"><div class="art">📅</div><strong>بازه تقریبی</strong><div>{{ $order->scheduled_start?->format('Y/m/d') ?? '—' }} تا {{ $order->scheduled_end?->format('Y/m/d') ?? '—' }}</div></div>
</div>
@if($order->customer_address)<h2>آدرس مشتری</h2><p>{{ $order->customer_address }}</p>@endif
<h2>شرح مشکل</h2><p>{{ $order->problem_description ?? '—' }}</p>
<h2>توضیحات</h2><p>{{ $order->description ?? '—' }}</p>
<h2>کنترل کیفیت (QC)</h2>
@if($order->qc)
<div class="alert alert-ok">نتیجه QC: {{ $order->qc->result }} · گواهی: {{ $order->qc->certificate_issued?'تایید شده':'منتظر' }}</div>
@else
<form method="POST" action="{{ route('production.qc.store') }}">@csrf
<input name="repair_order_id" value="{{ $order->id }}">
<label>كشفकर</label><select name="inspection_type"><option value="visual">Visual</option><option value="dimensional">بعدی</option><option value="weight">وزن</option><option value="karat">عیار</option><option value="full">کامل</option></select>
<label>نتیجه</label><select name="result"><option value="pending">در انتظار</option><option value="passed">تایید شده</option><option value="failed">رد شده</option><option value="rework">به réforme</option></select>
<label>نقص یافت شده</label><textarea name="defects_found" rows="2"></textarea>
<label><input type="checkbox" name="certificate_issued" value="1" style="width:auto"> صدور گواهی کیفیت</label>
<button class="btn btn-gold" style="margin-top:12px">ثبت بررسی QC</button>
</form>
@endif
<form method="POST" action="{{ url('/admin/production/repairs/'.$order->id) }}" style="margin-top:20px">@csrf @method('PUT')
<label>وضعیت جدید</label><select name="status" style="padding:6px"><option value="pending" {{ $order->status=='pending'?'selected':'' }}>در انتظار</option><option value="assessment" {{ $order->status=='assessment'?'selected':'' }}>بررسی اولیه</option><option value="in_repair" {{ $order->status=='in_repair'?'selected':'' }}>در حال تعمیر</option><option value="qc" {{ $order->status=='qc'?'selected':'' }}>کنترل کیفیت</option><option value="completed" {{ $order->status=='completed'?'selected':'' }}>تکمیل شده</option><option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>لغو شده</option><option value="delivered" {{ $order->status=='delivered'?'selected':'' }}>تحویل داده شده</option></select>
<label>وضعیت پرداخت</label><select name="payment_status" style="padding:6px"><option value="unpaid" {{ $order->payment_status=='unpaid'?'selected':'' }}>پرداخت‌نشده</option><option value="paid" {{ $order->payment_status=='paid'?'selected':'' }}>پرداخت تأیید شده</option><option value="refunded" {{ $order->payment_status=='refunded'?'selected':'' }}>مستردشده</option></select>
<label>تکنسین / کارشناس مسئول</label><select name="assigned_user_id"><option value="">تعیین نشده</option>@foreach($technicians as $u)<option value="{{ $u->id }}" {{ $order->assigned_user_id==$u->id?'selected':'' }}>{{ $u->name }} — {{ $u->mobile }}</option>@endforeach</select>
<label>بازه تقریبی</label><div class="admin-form-grid"><input name="scheduled_start" type="date" value="{{ $order->scheduled_start?->format('Y-m-d') }}"><input name="scheduled_end" type="date" value="{{ $order->scheduled_end?->format('Y-m-d') }}"></div>
<label>هزینه ارزیابی (مبنای کمیسیون)</label><input name="assessment_fee" type="number" min="0" step="0.01" value="{{ $order->assessment_fee ?? 0 }}">
<label>هزینه تعمیر نهایی</label><input name="repair_cost" type="number" min="0" step="0.01" value="{{ $order->repair_cost ?? '' }}">
<p>پس از تحویل و تأیید پرداخت، مجموع هزینه ارزیابی و تعمیر پس از کسر کمیسیون سراسری به کیف پول تعمیرکار واریز می‌شود.</p>
<button class="btn btn-gold" style="margin-top:12px">بروزرسانی تعمیر</button>
</form>
<a class="btn btn-line" href="{{ route('production.repairs.index') }}">بازگشت به لیست ←</a>
@endsection
