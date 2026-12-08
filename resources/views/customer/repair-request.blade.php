@extends('layouts.app')
@section('title','درخواست تعمیر — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">درخواست تعمیر مشتری</span><h1>ثبت درخواست تعمیر و نگهداری</h1><p>کالا، محل انجام و بازه زمانی تعمیر را مشخص کنید.</p></div><a class="btn btn-line" href="{{ route('customer.repair.requests.index') }}">درخواست‌های من</a></div>
  <form method="POST" action="{{ route('customer.repair.store') }}" enctype="multipart/form-data" class="admin-form">@csrf
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات و محل انجام</strong></div><div class="admin-form-grid">
      <div class="field"><label>نام مشتری</label><input value="{{ auth()->user()->name }}" readonly></div>
      <div class="field"><label>شماره تماس *</label><input name="customer_phone" value="{{ auth()->user()->mobile }}" required></div>
      <div class="field"><label>محل انجام *</label><select name="service_location" id="customer-repair-location"><option value="workshop">در کارگاه</option><option value="customer">در محل من</option></select></div>
      <div class="field customer-repair-workshop"><label>انتخاب کارگاه *</label><select name="workshop_id"><option value="">انتخاب کارگاه</option>@foreach($workshops as $w)<option value="{{ $w->id }}">{{ $w->name }} — {{ $w->address }}</option>@endforeach</select></div>
      <div class="field customer-repair-address" style="display:none"><label>آدرس محل من *</label><textarea name="customer_address" rows="2"></textarea></div>
      <div class="field"><label>عنوان درخواست *</label><input name="title" required></div>
      <div class="field"><label>شروع پیشنهادی</label><input name="scheduled_start" type="date"></div>
      <div class="field"><label>پایان تقریبی</label><input name="scheduled_end" type="date"></div>
      <div class="field field-wide"><label>شرح مشکل کالا *</label><textarea name="problem_description" rows="4" required></textarea></div>
      <div class="field field-wide"><label>توضیحات اضافی</label><textarea name="description" rows="3"></textarea></div>
      <div class="field field-wide"><label>تصاویر کالا (حداکثر ۶ تصویر)</label><input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple></div>
    </div></div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('customer.dashboard') }}">انصراف</a><button class="btn btn-gold" type="submit">ثبت درخواست تعمیر</button></div>
  </form>
</div>
<script>
const customerRepairLocation=document.getElementById('customer-repair-location');
function updateCustomerRepair(){document.querySelector('.customer-repair-workshop').style.display=customerRepairLocation.value==='workshop'?'':'none';document.querySelector('.customer-repair-address').style.display=customerRepairLocation.value==='customer'?'':'none';}
customerRepairLocation?.addEventListener('change',updateCustomerRepair);updateCustomerRepair();
</script>
@endsection
