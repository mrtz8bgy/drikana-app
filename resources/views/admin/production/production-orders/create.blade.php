@extends('layouts.app')
@section('title','سفارش ساخت جدید — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">تولید اختصاصی</span><h1>ثبت سفارش ساخت جدید</h1><p>مشتری، طراح یا تکنسین، محل، زمان و تصاویر طرح را تعیین کنید.</p></div><a class="btn btn-line" href="{{ route('production.orders.index') }}">بازگشت</a></div>
  <form method="POST" action="{{ route('production.orders.store') }}" enctype="multipart/form-data" class="admin-form">@csrf
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات مشتری و سفارش</strong></div><div class="admin-form-grid">
      <div class="field"><label>مشتری ثبت‌شده</label><select name="customer_id"><option value="">مشتری مهمان / بدون حساب</option>@foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->name }} — {{ $c->mobile }}</option>@endforeach</select></div>
      <div class="field"><label>نام مشتری مهمان</label><input name="customer_name" value="{{ old('customer_name') }}" placeholder="اگر مشتری حساب ندارد"></div>
      <div class="field"><label>شماره تماس *</label><input name="customer_phone" value="{{ old('customer_phone') }}" required></div>
      <div class="field"><label>عنوان سفارش *</label><input name="title" value="{{ old('title') }}" required></div>
      <div class="field"><label>متغیر محصول</label><select name="product_variant_id"><option value="">بدون متغیر</option>@foreach($variants as $v)<option value="{{ $v->id }}">{{ $v->product->title }} - {{ $v->size ?? 'سایز' }}</option>@endforeach</select></div>
      <div class="field"><label>تکنسین / طراح مسئول</label><select name="assigned_user_id"><option value="">تعیین‌نشده</option>@foreach($technicians as $u)<option value="{{ $u->id }}">{{ $u->name }} — {{ $u->user_type }}</option>@endforeach</select></div>
      <div class="field field-wide"><label>شرح طرح و خواسته‌ها</label><textarea name="description" rows="4">{{ old('description') }}</textarea></div>
      <div class="field field-wide"><label>یادداشت مشتری</label><textarea name="customer_notes" rows="2">{{ old('customer_notes') }}</textarea></div>
    </div></div>
    <div class="admin-form-section"><div class="section-title"><strong>مشخصات فنی و زمان‌بندی</strong></div><div class="admin-form-grid">
      <div class="field"><label>عیار</label><input name="karat" type="number" step="0.01" value="{{ old('karat',18) }}"></div>
      <div class="field"><label>وزن تقریبی (گرم)</label><input name="weight" type="number" step="0.001" value="{{ old('weight',0) }}"></div>
      <div class="field"><label>تعداد *</label><input name="quantity" type="number" min="1" value="{{ old('quantity',1) }}" required></div>
      <div class="field"><label>هزینه تقریبی</label><input name="estimated_cost" type="number" step="0.01" value="{{ old('estimated_cost') }}"></div>
      <div class="field"><label>شروع پروژه</label><input name="scheduled_start" type="date" value="{{ old('scheduled_start') }}"></div>
      <div class="field"><label>پایان تقریبی</label><input name="scheduled_end" type="date" value="{{ old('scheduled_end') }}"></div>
      <div class="field"><label>تاریخ انجام</label><input name="due_date" type="date" value="{{ old('due_date') }}"></div>
      <div class="field"><label>وضعیت</label><select name="status"><option value="pending">در انتظار</option><option value="in_production">در حال تولید</option><option value="qc">کنترل کیفیت</option><option value="completed">تکمیل شده</option></select></div>
      <div class="field"><label>محل انجام *</label><select name="service_location" id="admin-production-location"><option value="workshop">در کارگاه</option><option value="customer">در محل مشتری</option></select></div>
      <div class="field admin-production-workshop"><label>کارگاه *</label><select name="workshop_id"><option value="">انتخاب کارگاه</option>@foreach($workshops as $w)<option value="{{ $w->id }}">{{ $w->name }}</option>@endforeach</select></div>
      <div class="field admin-production-address" style="display:none"><label>آدرس محل مشتری *</label><textarea name="customer_address" rows="2">{{ old('customer_address') }}</textarea></div>
      <div class="field field-wide"><label>تصاویر طرح یا نمونه (حداکثر ۶ تصویر)</label><input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
    </div></div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('production.orders.index') }}">انصراف</a><button class="btn btn-gold" type="submit">ثبت سفارش ساخت</button></div>
  </form>
</div>
<script>
const adminProductionLocation=document.getElementById('admin-production-location');
function updateAdminProduction(){document.querySelector('.admin-production-workshop').style.display=adminProductionLocation.value==='workshop'?'':'none';document.querySelector('.admin-production-address').style.display=adminProductionLocation.value==='customer'?'':'none';}
adminProductionLocation?.addEventListener('change',updateAdminProduction);updateAdminProduction();
</script>
@endsection
