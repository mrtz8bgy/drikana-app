@extends('layouts.app')
@section('title','درخواست تعمیر — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">درخواست خدمات</span><h1>درخواست تعمیر زیورآلات</h1><p>مهمانان و اعضا می‌توانند درخواست خود را ثبت کنند.</p></div><a class="btn btn-line" href="{{ route('pages.services') }}">بازگشت</a></div>
  <form method="POST" action="{{ route('pages.repair.store') }}" enctype="multipart/form-data" class="admin-form">@csrf
    <div class="admin-form-section">
      <div class="section-title"><strong>اطلاعات مشتری</strong><span>اطلاعات برای تماس و پیگیری</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>نام و نام خانوادگی *</label><input name="customer_name" value="{{ auth()->check()?auth()->user()->name:old('customer_name') }}" required></div>
        <div class="field"><label>شماره تماس *</label><input name="customer_phone" value="{{ auth()->check()?auth()->user()->mobile:old('customer_phone') }}" required></div>
      </div>
    </div>
    <div class="admin-form-section">
      <div class="section-title"><strong>جزئیات تعمیر</strong><span>مشکل، محل انجام و زمان پیشنهادی</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>عنوان درخواست *</label><input name="title" value="{{ old('title') }}" required></div>
        <div class="field"><label>نوع محل انجام *</label><select name="service_location" id="repair-location"><option value="workshop" {{ old('service_location','workshop')==='workshop'?'selected':'' }}>در کارگاه</option><option value="customer" {{ old('service_location')==='customer'?'selected':'' }}>در محل مشتری</option></select></div>
        <div class="field repair-workshop"><label>انتخاب کارگاه *</label><select name="workshop_id"><option value="">انتخاب کارگاه</option>@foreach($workshops as $w)<option value="{{ $w->id }}">{{ $w->name }} — {{ $w->address }}</option>@endforeach</select></div>
        <div class="field repair-address" style="display:none"><label>آدرس محل مشتری *</label><textarea name="customer_address" rows="2">{{ old('customer_address') }}</textarea></div>
        <div class="field"><label>تکنسین یا کارشناس</label><select name="assigned_user_id"><option value="">تعیین‌نشده</option>@foreach($technicians as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
        <div class="field"><label>شروع پیشنهادی</label><input name="scheduled_start" type="date" value="{{ old('scheduled_start') }}"></div>
        <div class="field"><label>پایان تقریبی</label><input name="scheduled_end" type="date" value="{{ old('scheduled_end') }}"></div>
        <div class="field field-wide"><label>شرح مشکل *</label><textarea name="problem_description" rows="4" required>{{ old('problem_description') }}</textarea></div>
        <div class="field field-wide"><label>توضیحات تکمیلی</label><textarea name="description" rows="3">{{ old('description') }}</textarea></div>
        <div class="field field-wide"><label>یادداشت مشتری</label><textarea name="customer_notes" rows="2">{{ old('customer_notes') }}</textarea></div>
        <div class="field field-wide"><label>تصاویر کالا (حداکثر ۶ تصویر)</label><input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
      </div>
    </div>
    <div class="form-actions"><button class="btn btn-gold" type="submit">ثبت درخواست تعمیر</button></div>
  </form>
</div>
<script>
const repairLocation=document.getElementById('repair-location');
function updateRepairLocation(){document.querySelector('.repair-workshop').style.display=repairLocation.value==='workshop'?'':'none';document.querySelector('.repair-address').style.display=repairLocation.value==='customer'?'':'none';}
repairLocation?.addEventListener('change',updateRepairLocation);updateRepairLocation();
</script>
@endsection
