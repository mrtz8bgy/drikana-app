@extends('layouts.app')
@section('title','سفارش تعمیر جدید — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">تعمیر و نگهداری</span><h1>ثبت سفارش تعمیر جدید</h1><p>مشتری، کارشناس، محل، بازه زمانی و تصاویر کالا را ثبت کنید.</p></div><a class="btn btn-line" href="{{ route('production.repairs.index') }}">بازگشت</a></div>
  <form method="POST" action="{{ route('production.repairs.store') }}" enctype="multipart/form-data" class="admin-form">@csrf
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات مشتری و کالا</strong></div><div class="admin-form-grid">
      <div class="field"><label>مشتری ثبت‌شده</label><select name="customer_id"><option value="">مشتری مهمان / بدون حساب</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }} — {{ $c->mobile }}</option>@endforeach</select></div>
      <div class="field"><label>نام مشتری مهمان</label><input name="customer_name" value="{{ old('customer_name') }}"></div>
      <div class="field"><label>شماره تماس *</label><input name="customer_phone" value="{{ old('customer_phone') }}" required></div>
      <div class="field"><label>شناسانه کالا</label><select name="origin_certificate_id"><option value="">بدون شناسانه</option>@foreach($certs as $c)<option value="{{ $c->id }}">{{ $c->origin_id }}</option>@endforeach</select></div>
      <div class="field"><label>عنوان تعمیر *</label><input name="title" value="{{ old('title') }}" required></div>
      <div class="field"><label>تکنسین / کارشناس مسئول</label><select name="assigned_user_id"><option value="">تعیین‌نشده</option>@foreach($technicians as $u)<option value="{{ $u->id }}">{{ $u->name }} — {{ $u->user_type }}</option>@endforeach</select></div>
      <div class="field field-wide"><label>شرح مشکل *</label><textarea name="problem_description" rows="4" required>{{ old('problem_description') }}</textarea></div>
      <div class="field field-wide"><label>توضیحات تکمیلی</label><textarea name="description" rows="3">{{ old('description') }}</textarea></div>
      <div class="field field-wide"><label>یادداشت مشتری</label><textarea name="customer_notes" rows="2">{{ old('customer_notes') }}</textarea></div>
    </div></div>
    <div class="admin-form-section"><div class="section-title"><strong>برنامه تعمیر و هزینه</strong></div><div class="admin-form-grid">
      <div class="field"><label>وضعیت</label><select name="status"><option value="pending">در انتظار</option><option value="assessment">بررسی اولیه</option><option value="in_repair">در حال تعمیر</option><option value="qc">کنترل کیفیت</option><option value="completed">تکمیل شده</option></select></div>
      <div class="field"><label>هزینه بررسی اولیه</label><input name="assessment_fee" type="number" step="0.01" value="{{ old('assessment_fee',0) }}"></div>
      <div class="field"><label>تاریخ دریافت</label><input name="received_at" type="date" value="{{ old('received_at') }}"></div>
      <div class="field"><label>تاریخ انجام</label><input name="due_date" type="date" value="{{ old('due_date') }}"></div>
      <div class="field"><label>شروع برآوردی</label><input name="scheduled_start" type="date" value="{{ old('scheduled_start') }}"></div>
      <div class="field"><label>پایان تقریبی</label><input name="scheduled_end" type="date" value="{{ old('scheduled_end') }}"></div>
      <div class="field"><label>محل انجام *</label><select name="service_location" id="admin-repair-location"><option value="workshop">در کارگاه</option><option value="customer">در محل مشتری</option></select></div>
      <div class="field admin-repair-workshop"><label>کارگاه *</label><select name="workshop_id"><option value="">انتخاب کارگاه</option>@foreach($workshops as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
      <div class="field admin-repair-address" style="display:none"><label>آدرس محل مشتری *</label><textarea name="customer_address" rows="2">{{ old('customer_address') }}</textarea></div>
      <div class="field field-wide"><label>تصاویر نقص یا وضعیت کالا (حداکثر ۶ تصویر)</label><input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
    </div></div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('production.repairs.index') }}">انصراف</a><button class="btn btn-gold" type="submit">ثبت سفارش تعمیر</button></div>
  </form>
</div>
<script>
const adminRepairLocation=document.getElementById('admin-repair-location');
function updateAdminRepair(){document.querySelector('.admin-repair-workshop').style.display=adminRepairLocation.value==='workshop'?'':'none';document.querySelector('.admin-repair-address').style.display=adminRepairLocation.value==='customer'?'':'none';}
adminRepairLocation?.addEventListener('change',updateAdminRepair);updateAdminRepair();
</script>
@endsection
