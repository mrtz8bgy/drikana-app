@extends('layouts.app')
@section('title', $product->title.' — DRIKANA')
@section('content')
@php
  $variants = $product->variants->where('is_active', true)->values();
  $firstVariant = $variants->first();
  $availableStock = $variants->sum(fn ($variant) => max(0, (int)($variant->inventory?->quantity ?? 0) - (int)($variant->inventory?->reserved ?? 0)));
  $price = $product->base_price ?: ($firstVariant?->price_override ?? 0);
  $discountActive = $product->isDiscountActive();
  $reviews = $product->reviews ?? collect();
@endphp
<div class="admin-page product-page">
  <nav class="crumb product-breadcrumb" aria-label="مسیر صفحه">
    <a href="{{ route('home') }}">خانه</a><span>/</span>
    <a href="{{ route('shop.index') }}">فروشگاه</a>
    @if($product->category)
      <span>/</span>
      @if($product->category->parent)
        <a href="{{ route('shop.index',['category'=>$product->category->parent->id]) }}">{{ $product->category->parent->name }}</a><span>/</span>
      @endif
      <a href="{{ route('shop.index',['category'=>$product->category->id]) }}">{{ $product->category->name }}</a>
    @endif
    <span>/</span>
    <span>{{ $product->title }}</span>
  </nav>
  <div class="product-detail-layout">
    <section class="product-gallery" aria-label="تصاویر محصول">
      <div class="product-media-main">
        @if($product->featured_image)
          <img src="{{ asset('storage/'.$product->featured_image) }}" alt="{{ $product->title }}">
        @else
          <div class="product-image-placeholder" aria-hidden="true"><span>◇</span><small>{{ $product->category?->name ?? 'DRIKANA' }}</small></div>
        @endif
      </div>
      @if(count((array)$product->gallery))
        <div class="product-gallery-strip">
          @foreach((array)$product->gallery as $image)
            <img src="{{ asset('storage/'.$image) }}" alt="نمای دیگر {{ $product->title }}">
          @endforeach
        </div>
      @endif
    </section>

    <section class="product-overview-card">
      <div class="product-overview-top">
        <span class="product-kicker">{{ $product->category?->parent ? $product->category->parent->name.' / ' : '' }}{{ $product->category?->name ?? 'کالکشن DRIKANA' }}</span>
        <span class="product-stock {{ $availableStock > 0 ? 'is-available' : 'is-unavailable' }}">
          <i></i>{{ $availableStock > 0 ? 'موجود در انبار' : 'ناموجود' }}
        </span>
      </div>
      <h1>{{ $product->title }}</h1>
      <p class="product-summary">{{ $product->short_description ?: ($product->description ?? 'زیورآلاتی با طراحی ماندگار و کیفیت ممتاز.') }}</p>
      <div class="product-price-block">
        <small>قیمت محصول</small>
        @if($price <= 0)
          <strong>قیمت پس از تکمیل اطلاعات</strong>
        @else
          @if($discountActive)
            <del class="product-original-price" data-product-original-price>{{ number_format($price) }}</del>
          @else
            <del class="product-original-price" data-product-original-price hidden></del>
          @endif
          <strong><span data-product-current-price>{{ number_format($discountActive ? $product->priceAfterDiscount((float)$price) : (float)$price) }}</span> <span>تومان</span></strong>
        @endif
      </div>
      @if(count((array)$product->colors))
        <div class="product-color-list">
          <span>رنگ‌بندی</span>
          <div>@foreach((array)$product->colors as $color)<span class="product-color-tag">{{ $color }}</span>@endforeach</div>
        </div>
      @endif
      @if($firstVariant && $availableStock > 0)
        <form method="POST" action="{{ route('cart.store') }}" class="product-buy-form">
          @csrf
          @if($variants->count() > 1)
            <div class="field">
              <label for="variant_id">انتخاب سایز / مدل</label>
              <select id="variant_id" name="variant_id" data-product-variant-select required>
                @foreach($variants as $variant)
                  @php($variantPrice=(float)($variant->price_override ?: $price))
                  <option value="{{ $variant->id }}" data-original-price="{{ $variantPrice }}" data-sale-price="{{ $discountActive ? $product->priceAfterDiscount($variantPrice) : $variantPrice }}" data-has-discount="{{ $discountActive ? 'true' : 'false' }}" @selected($loop->first)>
                    {{ $variant->size ? 'سایز '.$variant->size : 'مدل '.$loop->iteration }}
                    {{ $variant->weight ? ' · '.$variant->weight.' گرم' : '' }}
                    {{ $variant->price_override ? ' · '.number_format($discountActive ? $product->priceAfterDiscount((float)$variant->price_override) : (float)$variant->price_override).' تومان' : '' }}
                  </option>
                @endforeach
              </select>
            </div>
          @else
            <input type="hidden" name="variant_id" value="{{ $firstVariant->id }}">
            <p class="selected-variant">{{ $firstVariant->size ? 'سایز '.$firstVariant->size : 'مدل استاندارد' }}{{ $firstVariant->weight ? ' · '.$firstVariant->weight.' گرم' : '' }}</p>
          @endif
          <div class="field">
            <label for="quantity">تعداد</label>
            <input id="quantity" name="quantity" type="number" min="1" value="1" required>
          </div>
          <button class="btn btn-gold product-buy-button" type="submit">افزودن به سبد خرید</button>
        </form>
      @else
        <p class="product-unavailable-note">این محصول در حال حاضر برای خرید موجود نیست.</p>
      @endif
      @auth
        <form method="POST" action="{{ route('customer.wishlist.store') }}" class="product-wishlist-form">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <button class="btn btn-line product-wishlist-button" type="submit">افزودن به علاقه‌مندی‌ها <span aria-hidden="true">♡</span></button>
        </form>
      @endauth
      <div class="product-promises">
        <span>✦ ضمانت اصالت کالا</span><span>✦ بسته‌بندی امن و لوکس</span>
      </div>
    </section>
  </div>

  <div class="product-extra-grid">
    <section class="product-info-card">
      <span class="product-kicker">جزئیات محصول</span>
      <h2>مشخصات فنی</h2>
      <dl class="product-spec-list">
        <div><dt>عیار</dt><dd>{{ (float)$product->karat > 0 ? $product->karat.' عیار' : '—' }}</dd></div>
        <div><dt>وزن</dt><dd>{{ (float)$product->weight > 0 ? $product->weight.' گرم' : '—' }}</dd></div>
        <div><dt>جنس</dt><dd>{{ $product->material ?: '—' }}</dd></div>
        <div><dt>سنگ / نگین</dt><dd>{{ $product->gemstone ?: '—' }}</dd></div>
        <div><dt>ابعاد</dt><dd>{{ $product->dimensions ?: '—' }}</dd></div>
        <div><dt>فروشگاه</dt><dd>{{ $product->store?->name ?? 'DRIKANA' }}</dd></div>
      </dl>
    </section>
    <section class="product-info-card">
      <span class="product-kicker">مراقبت و اصالت</span>
      <h2>اطلاعات تکمیلی</h2>
      <p>{{ $product->care_info ?: 'برای حفظ درخشش، زیورآلات را از مواد شیمیایی دور نگه دارید و در جعبه مخصوص نگهداری کنید.' }}</p>
      <div class="product-stock-detail"><span>موجودی قابل سفارش</span><strong>{{ number_format($availableStock) }} عدد</strong></div>
    </section>
  </div>

  <section class="product-reviews">
    <div class="product-section-heading">
      <div><span class="product-kicker">تجربه مشتریان</span><h2>نظرات و امتیازها</h2></div>
      <div class="product-rating"><strong>{{ number_format((float)($reviews->avg('rating') ?? 0), 1) }}</strong><span>★</span><small>{{ $reviews->count() }} نظر</small></div>
    </div>
    @auth
      <form class="product-review-form" method="POST" action="{{ route('review.store',$product) }}">
        @csrf
        <div class="field"><label for="rating">امتیاز شما</label><select id="rating" name="rating"><option value="5">۵ ستاره</option><option value="4">۴ ستاره</option><option value="3">۳ ستاره</option><option value="2">۲ ستاره</option><option value="1">۱ ستاره</option></select></div>
        <div class="field"><label for="comment">نظر شما</label><textarea id="comment" name="comment" rows="3" placeholder="تجربه خود را درباره این محصول بنویسید…"></textarea></div>
        <button class="btn btn-gold" type="submit">ثبت نظر</button>
      </form>
    @else
      <div class="product-login-note"><span>برای ثبت دیدگاه، وارد حساب کاربری خود شوید.</span><a class="btn btn-line" href="{{ route('login') }}">ورود به حساب</a></div>
    @endauth
    <div class="product-review-list">
      @forelse($reviews->where('is_approved',true) as $review)
        <article class="product-review-card">
          <div class="product-review-meta"><strong>{{ $review->user->name ?? 'کاربر' }}</strong><span>{{ $review->created_at?->format('Y/m/d') }}</span></div>
          <div class="product-review-stars" aria-label="{{ $review->rating }} از ۵ ستاره">{{ str_repeat('★', (int)$review->rating) }}</div>
          <p>{{ $review->comment }}</p>
        </article>
      @empty
        <div class="product-empty-reviews">هنوز دیدگاهی برای این محصول ثبت نشده است.</div>
      @endforelse
    </div>
  </section>
  <x-product-carousel :products="$relatedProducts" title="محصولات مرتبط" kicker="شاید این‌ها را هم بپسندید" id="related-products" />
</div>
@endsection
