@extends('layouts.app')
@section('title','سبد خرید — DRIKANA')
@section('content')
<div class="admin-page cart-page">
  <div class="admin-header">
    <div><span class="admin-eyebrow">فروشگاه DRIKANA</span><h1>سبد خرید</h1><p>مرور اقلام، تغییر تعداد و تکمیل سفارش</p></div>
    <a class="btn btn-line" href="{{ route('shop.index') }}">ادامه خرید</a>
  </div>
  @if(!$cart->items->count())
    <div class="empty-cart">
      <div class="empty-cart-icon">🛍️</div>
      <h2>سبد خرید شما خالی است</h2>
      <p>محصول موردنظر را از فروشگاه انتخاب کنید.</p>
      <a class="btn btn-gold" href="{{ route('shop.index') }}">مشاهده محصولات</a>
    </div>
  @else
    @php
      $total=$cart->items->sum(fn($i)=>(float)$i->unit_price*(int)$i->quantity);
    @endphp
    <div class="cart-layout">
      <div class="cart-items table-card">
        @foreach($cart->items as $item)
          @php $product=$item->variant?->product; @endphp
          <article class="cart-item">
            <div class="cart-item-image">{{ $item->variant?->size ? '💍' : '✨' }}</div>
            <div class="cart-item-info">
              <span class="cart-category">{{ $product?->category?->name ?: 'طلا و جواهر' }}</span>
              <h2>{{ $product?->title ?: 'محصول' }}</h2>
              <p>{{ $item->variant?->size ? 'سایز '.$item->variant->size.' · ' : '' }}{{ $product?->karat ?? 18 }} عیار · {{ $item->variant?->weight ?? $product?->weight ?? 0 }} گرم</p>
              @if($product?->isDiscountActive())
                <span class="cart-unit-price cart-unit-price-sale">
                  <del>{{ number_format((float)($item->variant?->price_override ?: ($product->base_price ?? 0))) }} تومان</del>
                  <strong>{{ number_format((float)$item->unit_price) }} تومان</strong>
                </span>
              @else
                <strong class="cart-unit-price">{{ number_format((float)$item->unit_price) }} تومان</strong>
              @endif
            </div>
            <div class="cart-item-controls">
              <form method="POST" action="{{ route('cart.update',$item) }}" class="quantity-form">
                @csrf @method('PATCH')
                <label>تعداد</label>
                <div class="quantity-box">
                  <button type="submit" name="quantity" value="{{ max(0,$item->quantity-1) }}" aria-label="کاهش">−</button>
                  <input name="quantity" type="number" min="0" value="{{ $item->quantity }}" readonly>
                  <button type="submit" name="quantity" value="{{ $item->quantity+1 }}" aria-label="افزایش">＋</button>
                </div>
              </form>
              <form method="POST" action="{{ route('cart.destroy',$item) }}" onsubmit="return confirm('این محصول از سبد حذف شود؟')">
                @csrf @method('DELETE')
                <button class="remove-cart-item" type="submit">حذف</button>
              </form>
            </div>
          </article>
        @endforeach
      </div>
      <aside class="cart-summary">
        <h2>خلاصه سفارش</h2>
        <div class="summary-row"><span>جمع اقلام</span><strong>{{ number_format($total) }} تومان</strong></div>
        <div class="summary-row"><span>هزینه ارسال</span><strong>توسط فروشگاه تعیین می‌شود</strong></div>
        <div class="summary-total"><span>مبلغ قابل پرداخت</span><strong>{{ number_format($total) }} تومان</strong></div>
        <form method="POST" action="{{ route('order.store') }}">
          @csrf
          @php
            $checkoutName = $defaultAddress?->recipient_name ?? auth()->user()->name;
            $checkoutNameParts = preg_split('/\s+/u', trim($checkoutName), 2) ?: [];
          @endphp
          <div class="admin-form-grid">
            <div class="field">
              <label for="customer_first_name">نام گیرنده</label>
              <input id="customer_first_name" name="customer_first_name" value="{{ old('customer_first_name', $checkoutNameParts[0] ?? '') }}" required maxlength="100">
            </div>
            <div class="field">
              <label for="customer_last_name">نام خانوادگی گیرنده</label>
              <input id="customer_last_name" name="customer_last_name" value="{{ old('customer_last_name', $checkoutNameParts[1] ?? '') }}" required maxlength="100">
            </div>
            <div class="field">
              <label for="customer_phone">شماره همراه</label>
              <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone', $defaultAddress?->phone ?? auth()->user()->mobile) }}" required maxlength="30" autocomplete="tel">
            </div>
            <div class="field">
              <label for="postal_code">کد پستی</label>
              <input id="postal_code" name="postal_code" value="{{ old('postal_code', $defaultAddress?->postal_code) }}" required maxlength="20" inputmode="numeric">
            </div>
            <div class="field">
              <label for="province">استان</label>
              <input id="province" name="province" value="{{ old('province', $defaultAddress?->province) }}" required maxlength="100">
            </div>
            <div class="field">
              <label for="city">شهر</label>
              <input id="city" name="city" value="{{ old('city', $defaultAddress?->city) }}" required maxlength="100">
            </div>
            <div class="field field-wide">
              <label for="address">نشانی کامل</label>
              <textarea id="address" name="address" rows="3" placeholder="خیابان، کوچه، پلاک و واحد" required maxlength="2000">{{ old('address', $defaultAddress?->address) }}</textarea>
            </div>
          </div>
          <button class="btn btn-gold" type="submit">ثبت سفارش و پرداخت</button>
        </form>
      </aside>
    </div>
  @endif
</div>
@endsection
