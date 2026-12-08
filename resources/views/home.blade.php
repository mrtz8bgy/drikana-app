@extends('layouts.app')
@section('title','DRIKANA — زیبایی ماندگار')
@section('content')
@php
  $categoryImage = asset('images/article-gold-purity.jpg');
@endphp
<div class="home-page">
  <section class="home-hero" aria-label="کالکشن ویژه DRIKANA">
    <img class="home-hero-image" src="{{ $categoryImage }}" alt="زیورآلات طلای DRIKANA">
    <div class="home-hero-copy">
      <span class="home-kicker">درخشش اصیل، طراحی ماندگار</span>
      <h1>زیبایی<br><span>ماندگار</span></h1>
      <p>زیورآلاتی برای لحظه‌هایی که همیشه به یاد می‌مانند.</p>
      <a class="btn btn-gold" href="{{ route('shop.index') }}">مشاهده محصولات <span aria-hidden="true">←</span></a>
      <div class="home-slide-indicators" aria-label="اسلاید ۱ از ۳"><i class="active"></i><i></i><i></i></div>
    </div>

    <aside class="home-price-card" aria-label="نمونه قیمت‌های بازار">
      <div class="home-price-heading"><strong>قیمت لحظه‌ای بازار</strong><small>نمایش نمونه</small></div>
      <div class="home-price-row"><span class="rate-icon">Au</span><span><small>طلای ۱۸ عیار</small><strong>۷٬۲۵۰٬۰۰۰</strong><em>▲ ۱٫۳۵٪</em></span></div>
      <div class="home-price-row"><span class="rate-icon">◉</span><span><small>سکه تمام بهار آزادی</small><strong>۷۸٬۵۰۰٬۰۰۰</strong><em>▲ ۰٫۸٪</em></span></div>
      <div class="home-price-row"><span class="rate-icon">$</span><span><small>دلار</small><strong>۶۹٬۴۲۰</strong><em>▲ ۰٫۳۲٪</em></span></div>
      <a href="{{ route('shop.index') }}">مشاهده محصولات <span aria-hidden="true">←</span></a>
    </aside>

    <div class="home-phone-preview" aria-hidden="true">
      <div class="phone-speaker"></div>
      <div class="phone-screen">
        <div class="phone-topline"><span>۹:۴۱</span><span>●●●</span></div>
        <div class="phone-brand"><span>◆</span><strong>DRIKANA</strong><small>FINE JEWELRY</small></div>
        <div class="phone-hero-copy"><small>کالکشن جدید</small><strong>درخشش<br>ماندگار</strong><span>زیبایی برای همیشه</span></div>
        <span class="phone-cta">مشاهده محصولات</span>
        <div class="phone-bottom-nav"><i>⌂</i><i>◇</i><i>♡</i><i>☰</i></div>
      </div>
    </div>
  </section>

  <section class="home-category-section">
    <div class="home-section-heading">
      <div><span class="home-kicker">انتخاب بر اساس سلیقه شما</span><h2>دسته‌بندی‌های محبوب</h2></div>
      <a href="{{ route('shop.index') }}">مشاهده همه <span aria-hidden="true">←</span></a>
    </div>
    <div class="home-category-grid">
      @forelse($categories as $category)
        <a class="home-category-card" href="{{ route('shop.index',['category'=>$category->id]) }}" style="--category-image:url('{{ $categoryImage }}')">
          <span>{{ $category->name }}</span><small>مشاهده مجموعه <b aria-hidden="true">↗</b></small>
        </a>
      @empty
        <a class="home-category-card" href="{{ route('shop.index') }}" style="--category-image:url('{{ $categoryImage }}')">
          <span>زیورآلات طلا</span><small>مشاهده مجموعه <b aria-hidden="true">↗</b></small>
        </a>
      @endforelse
    </div>
  </section>

  <section class="home-products-section">
    <div class="home-section-heading">
      <div><span class="home-kicker">گزیده‌ای از کالکشن</span><h2>محصولات ویژه</h2></div>
      <a href="{{ route('shop.index') }}">مشاهده همه محصولات <span aria-hidden="true">←</span></a>
    </div>
    <div class="home-products-grid">
      @forelse($featuredProducts->take(4) as $product)
        <a class="home-product-card" href="{{ route('shop.show',$product) }}">
          <div class="home-product-image">
            <img src="{{ $product->featured_image ? asset('storage/'.$product->featured_image) : $categoryImage }}" alt="{{ $product->title }}" loading="lazy">
            <span class="home-product-favorite" aria-hidden="true">♡</span>
            <span class="home-product-quick">مشاهده محصول <b aria-hidden="true">↗</b></span>
          </div>
          <div class="home-product-details">
            <small>{{ $product->karat }} عیار · {{ $product->weight }} گرم</small>
            <strong>{{ $product->title }}</strong>
            <span class="home-product-price">{{ number_format($product->base_price ?: ($product->variants->first()?->price_override ?: 0)) }} <small>تومان</small></span>
          </div>
        </a>
      @empty
        <div class="home-empty-products">محصول ویژه‌ای برای نمایش ثبت نشده است.</div>
      @endforelse
      <aside class="home-investment-card">
        <div><span class="home-kicker">انتخابی برای ماندگاری</span><h3>سرمایه‌گذاری<br>هوشمندانه</h3><p>زیبایی امروز، ارزشی برای فردا</p><a class="btn btn-gold" href="{{ route('shop.index') }}">مشاهده مجموعه</a></div>
      </aside>
    </div>
  </section>

  @if(($featuredArticles ?? collect())->isNotEmpty())
    <section class="home-editorial-section">
      <div class="home-section-heading">
        <div><span class="home-kicker">مجله DRIKANA</span><h2>دانش و درخشش</h2></div>
        <a href="{{ route('blog.index') }}">همه مقاله‌ها <span aria-hidden="true">←</span></a>
      </div>
      <div class="home-editorial-grid">
        @foreach($featuredArticles as $article)
          <article class="home-editorial-card">
            <span>راهنمای جواهرات</span><h3>{{ $article->title }}</h3><p>{{ $article->excerpt }}</p>
            <a href="{{ route('blog.show',$article) }}">ادامه مطلب <b aria-hidden="true">←</b></a>
          </article>
        @endforeach
      </div>
    </section>
  @endif

  <section class="home-service-banner">
    <div><span class="home-kicker">خدمات تخصصی DRIKANA</span><h2>از انتخاب تا نگهداری، همراه شما هستیم</h2><p>برای تعمیر، سفارش ساخت یا دریافت راهنمایی تخصصی با ما در ارتباط باشید.</p></div>
    <a class="btn btn-gold" href="{{ route('pages.services') }}">آشنایی با خدمات</a>
  </section>
</div>
@endsection
