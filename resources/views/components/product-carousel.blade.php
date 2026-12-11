@props(['products', 'title', 'kicker', 'id'])
@if($products->isNotEmpty())
  <section class="product-carousel-section" aria-labelledby="{{ $id }}-title">
    <div class="home-section-heading">
      <div><span class="home-kicker">{{ $kicker }}</span><h2 id="{{ $id }}-title">{{ $title }}</h2></div>
      <div class="product-carousel-actions">
        <a href="{{ route('shop.index') }}">مشاهده همه <span aria-hidden="true">←</span></a>
        @if($products->count() > 1)
          <div class="product-carousel-controls" role="group" aria-label="پیمایش {{ $title }}">
            <button type="button" data-product-carousel-prev aria-controls="{{ $id }}-track" aria-label="محصولات قبلی">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </button>
            <button type="button" data-product-carousel-next aria-controls="{{ $id }}-track" aria-label="محصولات بعدی">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </button>
          </div>
        @endif
      </div>
    </div>
    <div class="product-carousel-track" id="{{ $id }}-track" data-product-carousel-track tabindex="0" aria-label="محصولات {{ $title }}">
      @foreach($products as $product)
        @php
          $listPrice=(float)($product->base_price ?: ($product->variants->first()?->price_override ?: 0));
          $discountActive=$product->isDiscountActive();
          $specifications=collect([
            (float)$product->karat > 0 ? $product->karat.' عیار' : null,
            (float)$product->weight > 0 ? $product->weight.' گرم' : null,
          ])->filter()->implode(' · ');
        @endphp
        <a class="home-product-card carousel-product-card" href="{{ route('shop.show',$product) }}">
          <div class="home-product-image">
            <img src="{{ $product->featured_image ? asset('storage/'.$product->featured_image) : asset('images/article-gold-purity.jpg') }}" alt="{{ $product->title }}" loading="lazy">
            @if($discountActive)
              <span class="product-card-badge product-card-discount">{{ rtrim(rtrim(number_format((float)$product->discount_percent,2,'.',''),'0'),'.') }}٪ تخفیف</span>
            @elseif($product->is_special)
              <span class="product-card-badge">ویژه</span>
            @endif
            <span class="home-product-favorite" aria-hidden="true">♡</span>
            <span class="home-product-quick">مشاهده محصول <b aria-hidden="true">↗</b></span>
          </div>
          <div class="home-product-details">
            @if($product->category)
              <small class="home-product-category">{{ $product->category->parent ? $product->category->parent->name.' / ' : '' }}{{ $product->category->name }}</small>
            @endif
            @if($specifications)<small>{{ $specifications }}</small>@endif
            <strong>{{ $product->title }}</strong>
            @if($listPrice <= 0)
              <span class="home-product-price">قیمت پس از تکمیل اطلاعات</span>
            @elseif($discountActive)
              <span class="home-product-prices">
                <del class="home-product-old-price">{{ number_format($listPrice) }} <small>تومان</small></del>
                <span class="home-product-price">{{ number_format($product->priceAfterDiscount($listPrice)) }} <small>تومان</small></span>
              </span>
            @else
              <span class="home-product-price">{{ number_format($listPrice) }} <small>تومان</small></span>
            @endif
          </div>
        </a>
      @endforeach
    </div>
  </section>
@endif
