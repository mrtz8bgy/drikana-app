@extends('layouts.app')
@section('title','DRIKANA — زیبایی ماندگار')
@section('content')
@php
  $categoryImage = asset('images/article-gold-purity.jpg');
@endphp
<div class="home-page">
  <section class="home-hero" aria-label="کالکشن ویژه DRIKANA">
    @if($sliders->isNotEmpty())
      <div class="home-slides" data-home-slider>
        @foreach($sliders as $slider)
          @php
            $sliderLink=$slider->link ?: route('shop.index');
            if ($slider->link && !preg_match('/^https?:\/\//i',$slider->link)) {
              $sliderLink=url(ltrim($slider->link,'/'));
            }
          @endphp
          <article class="home-slide{{ $loop->first ? ' is-active' : '' }}" data-home-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
            <img class="home-hero-image" src="{{ $slider->imageUrl() }}" alt="{{ $slider->title ?: 'زیورآلات طلای DRIKANA' }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
            <div class="home-hero-copy">
              <span class="home-kicker">درخشش اصیل، طراحی ماندگار</span>
              <h1>{{ $slider->title ?: 'زیبایی ماندگار' }}</h1>
              @if($slider->subtitle)<p>{{ $slider->subtitle }}</p>@endif
              <a class="btn btn-gold" href="{{ $sliderLink }}">مشاهده محصولات <span aria-hidden="true">←</span></a>
              <div class="home-slide-indicators" role="group" aria-label="انتخاب اسلاید">
                @foreach($sliders as $indicator)
                  <button type="button" class="{{ $loop->first ? 'active' : '' }}" data-home-slide-to="{{ $loop->index }}" aria-label="نمایش اسلاید {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @else
      <img class="home-hero-image" src="{{ $categoryImage }}" alt="زیورآلات طلای DRIKANA">
      <div class="home-hero-copy">
        <span class="home-kicker">درخشش اصیل، طراحی ماندگار</span>
        <h1>زیبایی<br><span>ماندگار</span></h1>
        <p>زیورآلاتی برای لحظه‌هایی که همیشه به یاد می‌مانند.</p>
        <a class="btn btn-gold" href="{{ route('shop.index') }}">مشاهده محصولات <span aria-hidden="true">←</span></a>
      </div>
    @endif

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

    <aside class="home-price-card" aria-label="قیمت‌های بازار">
      <div class="home-price-heading">
        <strong>قیمت لحظه‌ای بازار</strong>
        <small>آخرین نرخ‌های ثبت‌شده</small>
      </div>
      @foreach($marketPrices as $marketPrice)
        <div class="home-price-row">
          <span class="rate-icon">{{ $marketPrice['icon'] }}</span>
          <span>
            <small>{{ $marketPrice['label'] }}</small>
            <strong>{{ $marketPrice['value'] > 0 ? number_format($marketPrice['value']) : 'ثبت نشده' }}</strong>
            <em>{{ $marketPrice['unit'] }}</em>
          </span>
        </div>
      @endforeach
      <a href="{{ route('shop.index') }}">مشاهده محصولات <span aria-hidden="true">←</span></a>
    </aside>
  </section>

  <section class="home-category-section">
    <div class="home-section-heading">
      <div><span class="home-kicker">انتخاب بر اساس سلیقه شما</span><h2>دسته‌بندی‌های محبوب</h2></div>
      <a href="{{ route('shop.index') }}">مشاهده همه <span aria-hidden="true">←</span></a>
    </div>
    <div class="home-category-grid">
      @forelse($categories as $category)
        <article class="home-category-card" style="--category-image:url('{{ $category->imageUrl() }}')">
          <a class="home-category-main" href="{{ route('shop.index',['category'=>$category->id]) }}">
            <span>{{ $category->name }}</span>
            @if($category->description)<p>{{ $category->description }}</p>@endif
            <small>مشاهده مجموعه <b aria-hidden="true">↗</b></small>
          </a>
          @if($category->children->isNotEmpty())
            @php
              $visibleChildren = $category->children->take(2);
              $remainingChildren = $category->children->count() - $visibleChildren->count();
            @endphp
            <div class="home-category-children">
              @foreach($visibleChildren as $child)
                <a href="{{ route('shop.index',['category'=>$child->id]) }}">{{ $child->name }}</a>
              @endforeach
              @if($remainingChildren > 0)
                <a class="home-category-more" href="{{ route('shop.categories.index') }}" aria-label="مشاهده همه زیر‌دسته‌های {{ $category->name }}" title="مشاهده همه زیر‌دسته‌ها">+{{ $remainingChildren }}</a>
              @endif
            </div>
          @endif
        </article>
      @empty
        <article class="home-category-card" style="--category-image:url('{{ $categoryImage }}')">
          <a class="home-category-main" href="{{ route('shop.index') }}">
            <span>زیورآلات طلا</span><small>مشاهده مجموعه <b aria-hidden="true">↗</b></small>
          </a>
        </article>
      @endforelse
    </div>
  </section>

  <div class="home-products-section">
    <x-product-carousel :products="$featuredProducts" title="محصولات ویژه" kicker="گزیده‌ای از کالکشن" id="featured-products" />
    <x-product-carousel :products="$bestSellingProducts" title="پرفروش‌ترین‌ها" kicker="محبوب میان مشتریان" id="best-selling-products" />
    <x-product-carousel :products="$discountedProducts" title="فرصت‌های ویژه" kicker="تخفیف‌های فعال" id="discounted-products" />
    <aside class="home-investment-card home-investment-banner">
      <div><span class="home-kicker">انتخابی برای ماندگاری</span><h3>سرمایه‌گذاری هوشمندانه</h3><p>زیبایی امروز، ارزشی برای فردا</p><a class="btn btn-gold" href="{{ route('shop.index') }}">مشاهده مجموعه</a></div>
    </aside>
  </div>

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
