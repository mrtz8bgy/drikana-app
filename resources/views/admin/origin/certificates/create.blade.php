@extends('layouts.app')
@section('title','صدور شناسانه جدید — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">نظام شناسنامه دیجیتال</span><h1>صدور شناسانه جدید</h1><p>اطلاعات کالا، مالک، تصویر و مشخصات صنعتی را ثبت کنید.</p></div><a class="btn btn-line" href="{{ route('origin.certificates.index') }}">بازگشت به لیست</a></div>
  <form method="POST" action="{{ route('origin.certificates.store') }}" enctype="multipart/form-data" class="admin-form">
    @csrf
    <div class="admin-form-section">
      <div class="section-title"><strong>۱. مشخصات شناسانه</strong><span>کدهای تولید و داده‌های اصلی</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>کد شهر *</label><input name="city_code" value="{{ old('city_code','THR') }}" maxlength="3" required></div>
        <div class="field"><label>کد کارگاه *</label><input name="workshop" type="number" min="1" value="{{ old('workshop','025') }}" required></div>
        <div class="field"><label>کد دسته کالا *</label><input name="category" type="number" min="1" value="{{ old('category','018') }}" required></div>
        <div class="field"><label>شماره گواهی داخلی</label><input name="certificate_number" value="{{ old('certificate_number') }}" placeholder="اختیاری"></div>
        <div class="field"><label>دسته‌بندی کالا</label><select name="category_id"><option value="">انتخاب دسته کالا</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach</select></div>
        <div class="field"><label>محصول مرتبط</label><select name="product_id"><option value="">بدون محصول</option>@foreach($products as $p)<option value="{{ $p->id }}" {{ old('product_id')==$p->id?'selected':'' }}>{{ $p->title }}</option>@endforeach</select></div>
      </div>
    </div>
    <div class="admin-form-section">
      <div class="section-title"><strong>۲. اطلاعات فنی کالا</strong><span>عیار، وزن، ساخت و نمونه‌کاری</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>متغیر/سایز محصول</label>
          <select name="variant_id">
            <option value="">بدون متغیر</option>
            @foreach($products as $p)
              @foreach($p->variants as $v)
                <option value="{{ $v->id }}" {{ old('variant_id')==$v->id?'selected':'' }}>{{ $p->title }} - {{ $v->size ?? 'سایز' }}</option>
              @endforeach
            @endforeach
          </select>
        </div>
        <div class="field"><label>عیار</label><input name="karat" value="{{ old('karat','18') }}"></div>
        <div class="field"><label>وزن (گرم)</label><input name="weight" type="number" step="0.001" value="{{ old('weight','0') }}"></div>
        <div class="field"><label>تاریخ ساخت</label><input name="manufacturing_date" type="date" value="{{ old('manufacturing_date') }}"></div>
        <div class="field"><label>کارخانه / سازنده</label><input name="manufacturer_name" value="{{ old('manufacturer_name') }}" placeholder="نام واحد تولید"></div>
        <div class="field"><label>کد رایج / نشانه</label><input name="hallmark" value="{{ old('hallmark') }}" placeholder="مثلاً 750 یا عیار طلای 18"></div>
        <div class="field field-wide"><label>توضیحات تکمیلی</label><textarea name="notes" rows="3" placeholder="جزئیات جنس، سنگ، سطح کاری، وزن خالص و سایر مشخصات">{{ old('notes') }}</textarea></div>
      </div>
    </div>
    <div class="admin-form-section">
      <div class="section-title"><strong>۳. تصویر و مالک اولیه</strong><span>ثبت عکس کالا و اطلاعات مالک یا فروشگاه</span></div>
      <div class="admin-form-grid">
        <div class="field field-wide"><label>تصویر کالا</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
        <div class="field"><label>نوع مالک *</label><select name="owned_by_type" id="owned_by_type"><option value="user">مالک شخصی</option><option value="vendor_store">فروشگاه / صنف</option></select></div>
        <div class="field owner-user"><label>انتخاب مالک</label><select name="user_id"><option value="">انتخاب کاربر</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }} — {{ $u->mobile }}</option>@endforeach</select></div>
        <div class="field owner-store" style="display:none"><label>انتخاب فروشگاه</label><select name="vendor_store_id"><option value="">انتخاب فروشگاه</option>@foreach($stores as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
        <div class="field"><label>نام مالک نمایشی</label><input name="owned_by_name" value="{{ old('owned_by_name') }}" placeholder="اگر خالی باشد از انتخاب بالا گرفته می‌شود"></div>
      </div>
    </div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('origin.certificates.index') }}">انصراف</a><button class="btn btn-gold" type="submit">صدور شناسانه دیجیتال</button></div>
  </form>
</div>
<script>
document.getElementById('owned_by_type')?.addEventListener('change',function(){
  document.querySelector('.owner-user').style.display=this.value==='user'?'':'none';
  document.querySelector('.owner-store').style.display=this.value==='vendor_store'?'':'none';
});
</script>
@endsection
