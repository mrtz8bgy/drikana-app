@extends('layouts.app')
@section('title','سفارش ساخت — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">سفارش‌سازی اختصاصی</span><h1>ثبت سفارش ساخت زیورآلات</h1><p>مشخصات، مکان، زمان و عکس‌های طرح را ثبت کنید.</p></div></div>
  <form method="POST" action="{{ route('pages.production.store') }}" enctype="multipart/form-data" class="admin-form">@csrf
    <div class="admin-form-section">
      <div class="section-title"><strong>اطلاعات مشتری</strong><span>برای پیگیری و هماهنگی</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>نام و نام خانوادگی *</label><input name="customer_name" value="{{ auth()->check()?auth()->user()->name:old('customer_name') }}" required></div>
        <div class="field"><label>شماره تماس *</label><input name="customer_phone" value="{{ auth()->check()?auth()->user()->mobile:old('customer_phone') }}" required></div>
      </div>
    </div>
    <div class="admin-form-section">
      <div class="section-title"><strong>مشخصات سفارش ساخت</strong><span>طرح، عیار، وزن و تعداد</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>عنوان سفارش *</label><input name="title" value="{{ old('title') }}" required></div>
        <div class="field"><label>تعداد *</label><input name="quantity" type="number" min="1" value="{{ old('quantity',1) }}" required></div>
        <div class="field"><label>عیار موردنظر</label><input name="karat" type="number" step="0.01" value="{{ old('karat',18) }}"></div>
        <div class="field"><label>وزن تقریبی (گرم)</label><input name="weight" type="number" step="0.001" value="{{ old('weight') }}"></div>
        <div class="field"><label>تکنسین یا طراح</label><select name="assigned_user_id"><option value="">تعیین‌نشده</option>@foreach($technicians as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
        <div class="field"><label>محل ساخت / تحویل *</label><select name="service_location" id="production-location"><option value="workshop" {{ old('service_location','workshop')==='workshop'?'selected':'' }}>کارگاه</option><option value="customer" {{ old('service_location')==='customer'?'selected':'' }}>در محل مشتری</option></select></div>
        <div class="field production-workshop"><label>انتخاب کارگاه *</label><select name="workshop_id"><option value="">انتخاب کارگاه</option>@foreach($workshops as $w)<option value="{{ $w->id }}">{{ $w->name }} — {{ $w->address }}</option>@endforeach</select></div>
        <div class="field production-address" style="display:none"><label>آدرس محل مشتری *</label><textarea name="customer_address" rows="2">{{ old('customer_address') }}</textarea></div>
        <div class="field"><label>شروع پروژه</label><input name="scheduled_start" type="date" value="{{ old('scheduled_start') }}"></div>
        <div class="field"><label>تحویل پیشنهادی</label><input name="scheduled_end" type="date" value="{{ old('scheduled_end') }}"></div>
        <div class="field field-wide"><label>شرح طرح و سفارش *</label><textarea name="description" rows="5" required>{{ old('description') }}</textarea></div>
        <div class="field field-wide"><label>یادداشت‌های تکمیلی</label><textarea name="customer_notes" rows="3">{{ old('customer_notes') }}</textarea></div>
        <div class="field field-wide"><label>طرح، نمونه یا تصاویر مرجع (حداکثر ۶ تصویر)</label><input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
      </div>
    </div>
    <div class="form-actions"><button class="btn btn-gold" type="submit">ثبت سفارش ساخت</button></div>
  </form>
</div>
<script>
const productionLocation=document.getElementById('production-location');
function updateProductionLocation(){document.querySelector('.production-workshop').style.display=productionLocation.value==='workshop'?'':'none';document.querySelector('.production-address').style.display=productionLocation.value==='customer'?'':'none';}
productionLocation?.addEventListener('change',updateProductionLocation);updateProductionLocation();
</script>
@endsection
