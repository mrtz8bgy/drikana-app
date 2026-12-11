@extends('layouts.app')
@section('title','ویرایش محصول — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">مدیریت محصول</span><h1>ویرایش {{ $product->title }}</h1><p>اطلاعات کاتالوگ و مشخصات فنی محصول را به‌روز کنید.</p></div><div class="header-actions"><a class="btn btn-line" href="{{ route('marketplace.products.show',$product) }}">مشاهده</a><a class="btn btn-line" href="{{ route('marketplace.products.index') }}">بازگشت</a></div></div>
  <form method="POST" action="{{ route('marketplace.products.update',$product) }}" class="admin-form" enctype="multipart/form-data">@csrf @method('PUT')
    <div class="admin-form-section"><div class="section-title"><strong>اطلاعات محصول</strong></div><div class="admin-form-grid">
      <div class="field"><label>عنوان محصول *</label><input name="title" value="{{ old('title',$product->title) }}" required></div>
      <div class="field"><label>اسلاگ *</label><input name="slug" value="{{ old('slug',$product->slug) }}" required></div>
      <div class="field"><label>کد SKU</label><input name="sku" value="{{ old('sku',$product->sku) }}"></div>
      <div class="field"><label>دسته‌بندی</label><select name="category_id"><option value="">بدون دسته</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$product->category_id)==$c->id)>{{ $c->parent ? $c->parent->name.' / ' : '' }}{{ $c->name }}</option>@endforeach</select></div>
      <div class="field"><label>فروشگاه</label><select name="vendor_store_id"><option value="">بدون فروشگاه</option>@foreach($stores as $s)<option value="{{ $s->id }}" {{ old('vendor_store_id',$product->vendor_store_id)==$s->id?'selected':'' }}>{{ $s->name }}</option>@endforeach</select></div>
      <div class="field field-wide"><label>توضیح کوتاه</label><textarea name="short_description" rows="2">{{ old('short_description',$product->short_description) }}</textarea></div>
      <div class="field field-wide"><label>توضیحات کامل محصول</label><textarea name="description" rows="5">{{ old('description',$product->description) }}</textarea></div>
    </div></div>
    <div class="admin-form-section"><div class="section-title"><strong>مشخصات فنی</strong></div><div class="admin-form-grid">
      <div class="field"><label>عیار *</label><input name="karat" type="number" step="0.01" value="{{ old('karat',$product->karat) }}" required></div>
      <div class="field"><label>وزن (گرم) *</label><input name="weight" type="number" step="0.001" value="{{ old('weight',$product->weight) }}" required></div>
      <div class="field"><label>قیمت فروش (تومان)</label><input name="base_price" type="number" step="1" value="{{ old('base_price',$product->base_price) }}"></div>
      <div class="field"><label>تخفیف محصول (%)</label><input name="discount_percent" type="number" min="0.01" max="99.99" step="0.01" value="{{ old('discount_percent',$product->discount_percent) }}" placeholder="مثلاً ۱۵"></div>
      <div class="field"><label>شروع تخفیف</label><input name="discount_starts_at" type="datetime-local" value="{{ old('discount_starts_at',$product->discount_starts_at?->format('Y-m-d\TH:i')) }}"></div>
      <div class="field"><label>پایان تخفیف</label><input name="discount_ends_at" type="datetime-local" value="{{ old('discount_ends_at',$product->discount_ends_at?->format('Y-m-d\TH:i')) }}"></div>
      <div class="field field-wide"><small class="form-help">درصد را برای فعال‌کردن تخفیف وارد کنید؛ زمان شروع و پایان اختیاری هستند. خالی‌گذاشتن درصد، تخفیف را غیرفعال می‌کند.</small></div>
      <div class="field"><label>موجودی کلی</label><input name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity',$product->stock_quantity) }}"></div>
      <div class="field"><label>اجرت ساخت (%)</label><input name="labor_fee_percent" type="number" step="0.01" value="{{ old('labor_fee_percent',$product->labor_fee_percent) }}"></div>
      <div class="field"><label>حاشیه سود (%)</label><input name="profit_percent" type="number" step="0.01" value="{{ old('profit_percent',$product->profit_percent) }}"></div>
      <div class="field"><label>جنس / فلز</label><input name="material" value="{{ old('material',$product->material) }}"></div>
      <div class="field"><label>سنگ / نگین</label><input name="gemstone" value="{{ old('gemstone',$product->gemstone) }}"></div>
      <div class="field"><label>ابعاد / سایز</label><input name="dimensions" value="{{ old('dimensions',$product->dimensions) }}"></div>
      <div class="field field-wide"><label>راهنمای نگهداری</label><textarea name="care_info" rows="3">{{ old('care_info',$product->care_info) }}</textarea></div>
      <div class="field field-wide"><label>رنگ‌ها</label><div class="color-inputs">@foreach(['طلایی','سفید','رزگلد'] as $color)<label><input type="checkbox" name="colors[]" value="{{ $color }}" {{ in_array($color,(array)$product->colors)?'checked':'' }}> {{ $color }}</label>@endforeach</div></div>
      <div class="field"><label>وضعیت انتشار</label><select name="status"><option value="draft" {{ $product->status==='draft'?'selected':'' }}>پیش‌نویس</option><option value="published" {{ $product->status==='published'?'selected':'' }}>منتشرشده</option></select></div>
      <div class="field check-field"><label>ویژگی محصول</label><label class="switch-row"><input type="checkbox" name="is_special" value="1" {{ $product->is_special?'checked':'' }}><span>محصول ویژه</span></label></div>
      <div class="field check-field"><label>نمایش در صفحه اصلی</label><label class="switch-row"><input type="checkbox" name="is_featured" value="1" {{ $product->is_featured?'checked':'' }}><span>نمایش در محصولات ویژه</span></label></div>
      @if($product->featured_image)<div class="field field-wide"><label>تصویر فعلی</label><img src="{{ asset('storage/'.$product->featured_image) }}" style="width:180px;height:180px;object-fit:cover;border-radius:12px"></div>@endif
      <div class="field field-wide"><label>تصویر اصلی جدید</label><input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp"></div>
      <div class="field field-wide"><label>گالری تصاویر جدید</label><input type="file" name="gallery[]" accept="image/jpeg,image/png,image/webp" multiple></div>
    </div></div>
    <div class="form-actions"><a class="btn btn-line" href="{{ route('marketplace.products.index') }}">انصراف</a><button class="btn btn-gold" type="submit">ذخیره تغییرات</button></div>
  </form>
</div>
@endsection
