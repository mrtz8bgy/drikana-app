@extends('layouts.app')
@section('title','مشاهده محصول — DRIKANA')
@section('content')
<div class="admin-page">
  <div class="admin-header"><div><span class="admin-eyebrow">جزئیات محصول</span><h1>{{ $product->title }}</h1><p>{{ $product->sku ?: $product->slug }}</p></div><div class="header-actions"><a class="btn btn-line" href="{{ route('marketplace.products.index') }}">بازگشت</a><a class="btn btn-gold" href="{{ route('marketplace.products.edit',$product) }}">ویرایش محصول</a></div></div>
  <div class="detail-grid"><div class="detail-card"><span>وضعیت</span><strong>{{ $product->status==='published'?'منتشرشده':'پیش‌نویس' }}</strong></div><div class="detail-card"><span>عیار</span><strong>{{ $product->karat }}</strong></div><div class="detail-card"><span>وزن</span><strong>{{ $product->weight }} گرم</strong></div><div class="detail-card"><span>بازدید</span><strong>{{ $product->views }}</strong></div></div>
    @if($product->featured_image)<div class="certificate-image"><img src="{{ asset('storage/'.$product->featured_image) }}" alt="{{ $product->title }}"></div>@endif
  <div class="admin-form-section"><div class="section-title"><strong>اطلاعات کامل</strong></div><div class="detail-list"><div><span>دسته‌بندی</span><strong>{{ $product->category?->name ?: '—' }}</strong></div><div><span>فروشگاه</span><strong>{{ $product->store?->name ?: '—' }}</strong></div><div><span>اجرت ساخت</span><strong>{{ $product->labor_fee_percent }}٪</strong></div><div><span>حاشیه سود</span><strong>{{ $product->profit_percent }}٪</strong></div></div></div>
  @if($product->description)<div class="admin-form-section"><div class="section-title"><strong>توضیحات</strong></div><p>{{ $product->description }}</p></div>@endif
</div>
@endsection
