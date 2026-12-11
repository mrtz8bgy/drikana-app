@extends('layouts.app')
@section('title','محصول جدید — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">کاتالوگ کالا</span><h1>ثبت محصول جدید</h1><p>اطلاعات اصلی، دسته‌بندی، مشخصات فنی و وضعیت انتشار را وارد کنید.</p></div><a class="btn btn-line" href="{{ route('marketplace.products.index') }}">بازگشت</a></div>
  <form method="POST" action="{{ route('marketplace.products.store') }}" class="admin-form" enctype="multipart/form-data">@csrf
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات اصلی</strong><span>نام، شناسه و توضیحات محصول</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>عنوان محصول *</label><input name="title" value="{{ old('title') }}" required></div>
        <div class="field"><label>اسلاگ *</label><input name="slug" value="{{ old('slug') }}" placeholder="gold-ring-princess" required></div>
        <div class="field"><label>کد SKU</label><input name="sku" value="{{ old('sku') }}"></div>
        <div class="field"><label>دسته‌بندی</label><select name="category_id"><option value="">بدون دسته</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->parent ? $c->parent->name.' / ' : '' }}{{ $c->name }}</option>@endforeach</select></div>
        <div class="field"><label>فروشگاه</label><select name="vendor_store_id"><option value="">بدون فروشگاه</option>@foreach($stores as $s)<option value="{{ $s->id }}" {{ old('vendor_store_id')==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach</select></div>
        <div class="field field-wide"><label>توضیح کوتاه (خلاصه کارت محصول)</label><textarea name="short_description" rows="2">{{ old('short_description') }}</textarea></div>
        <div class="field field-wide"><label>توضیحات کامل محصول</label><textarea name="description" rows="5">{{ old('description') }}</textarea></div>
      </div>
    </div>
    <div class="admin-form-section"><div class="section-title"><strong>مشخصات فنی و قیمت‌گذاری</strong><span>عیار، وزن و درصدها</span></div>
      <div class="admin-form-grid">
        <div class="field"><label>عیار *</label><input name="karat" type="number" step="0.01" value="{{ old('karat',18) }}" required></div>
        <div class="field"><label>وزن (گرم) *</label><input name="weight" type="number" step="0.001" value="{{ old('weight',0) }}" required></div>
        <div class="field"><label>قیمت فروش (تومان) *</label><input name="base_price" type="number" step="1" value="{{ old('base_price') }}" required></div>
        <div class="field"><label>تخفیف محصول (%)</label><input name="discount_percent" type="number" min="0.01" max="99.99" step="0.01" value="{{ old('discount_percent') }}" placeholder="مثلاً ۱۵"></div>
        <div class="field"><label>شروع تخفیف</label><input name="discount_starts_at" type="datetime-local" value="{{ old('discount_starts_at') }}"></div>
        <div class="field"><label>پایان تخفیف</label><input name="discount_ends_at" type="datetime-local" value="{{ old('discount_ends_at') }}"></div>
        <div class="field field-wide"><small class="form-help">درصد را برای فعال‌کردن تخفیف وارد کنید؛ زمان شروع و پایان اختیاری هستند. خالی‌گذاشتن درصد، تخفیف را غیرفعال می‌کند.</small></div>
        <div class="field"><label>موجودی کلی</label><input name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity',0) }}"></div>
        <div class="field"><label>اجرت ساخت (%)</label><input name="labor_fee_percent" type="number" step="0.01" value="{{ old('labor_fee_percent',7) }}"></div>
        <div class="field"><label>حاشیه سود (%)</label><input name="profit_percent" type="number" step="0.01" value="{{ old('profit_percent',7) }}"></div>
        <div class="field"><label>جنس / فلز</label><input name="material" value="{{ old('material','طلای ۱۸ عیار') }}"></div>
        <div class="field"><label>سنگ / نگین</label><input name="gemstone" value="{{ old('gemstone') }}" placeholder="برلیان، زمرد، بدون نگین..."></div>
        <div class="field"><label>ابعاد / سایز</label><input name="dimensions" value="{{ old('dimensions') }}" placeholder="مثلاً ۵ × ۳ میلی‌متر"></div>
        <div class="field field-wide"><label>راهنمای نگهداری</label><textarea name="care_info" rows="3">{{ old('care_info') }}</textarea></div>
        <div class="field field-wide"><label>رنگ‌ها</label><div class="color-inputs"><label><input type="checkbox" name="colors[]" value="طلایی"> طلایی</label><label><input type="checkbox" name="colors[]" value="سفید"> سفید</label><label><input type="checkbox" name="colors[]" value="رزگلد"> رزگلد</label></div></div>
        <div class="field"><label>سایز متغیر</label><input name="variant_size" value="{{ old('variant_size') }}" placeholder="مثلاً ۱۴ یا Free Size"></div>
        <div class="field"><label>وزن متغیر (گرم)</label><input name="variant_weight" type="number" step="0.001" value="{{ old('variant_weight') }}"></div>
        <div class="field"><label>قیمت متغیر (تومان)</label><input name="variant_price" type="number" step="1" value="{{ old('variant_price') }}"></div>
        <div class="field"><label>تعداد متغیر</label><input name="variant_quantity" type="number" min="0" value="{{ old('variant_quantity',0) }}"></div>
        <div class="field"><label>وضعیت انتشار</label><select name="status"><option value="draft">پیش‌نویس</option><option value="published">منتشرشده</option></select></div>
        <div class="field check-field"><label>ویژگی محصول</label><label class="switch-row"><input type="checkbox" name="is_special" value="1"><span>محصول ویژه</span></label></div>
        <div class="field check-field"><label>نمایش در صفحه اصلی</label><label class="switch-row"><input type="checkbox" name="is_featured" value="1"><span>نمایش در محصولات ویژه</span></label></div>
        <div class="field field-wide"><label>تصویر اصلی محصول</label><input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp"></div>
        <div class="field field-wide"><label>گالری تصاویر (چند تصویر)</label><input type="file" name="gallery[]" accept="image/jpeg,image/png,image/webp" multiple></div>
      </div>
    </div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('marketplace.products.index') }}">انصراف</a><button class="btn btn-gold" type="submit">ثبت محصول</button></div>
  </form>
</div>
@endsection
