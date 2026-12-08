@extends('layouts.app')
@section('title','مجله زرین — DRIKANA')
@section('content')
@php($featuredArticle = $articles->first())
<div class="blog-page">
  <header class="blog-masthead">
    <div>
      <span class="blog-eyebrow">DRIKANA JOURNAL</span>
      <h1>مجله زرین</h1>
      <p>روایت طلا، هنر ساخت و دانشی برای انتخابی ماندگار</p>
    </div>
    <form class="blog-search" action="{{ route('blog.index') }}" method="GET" role="search">
      @if(request()->filled('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
      <label class="sr-only" for="blog-search-input">جستجو در مقالات</label>
      <input id="blog-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="جستجو در مقاله‌ها...">
      <button type="submit" aria-label="جستجو">⌕</button>
    </form>
  </header>

  <nav class="blog-categories" aria-label="دسته‌بندی مقالات">
    <a class="{{ request()->filled('category') ? '' : 'active' }}" href="{{ route('blog.index', request()->only('q')) }}">همه مقاله‌ها</a>
    @foreach($categories as $category)
      <a class="{{ (string) request('category') === (string) $category->id ? 'active' : '' }}"
         href="{{ route('blog.index', array_filter(['category' => $category->id, 'q' => request('q')])) }}">
        {{ $category->name }}
      </a>
    @endforeach
  </nav>

  @if($featuredArticle)
    <article class="blog-featured-article">
      <a class="blog-featured-image" href="{{ route('blog.show', $featuredArticle) }}" aria-label="خواندن مقاله {{ $featuredArticle->title }}">
        <img src="{{ $featuredArticle->cover_url }}" alt="{{ $featuredArticle->title }}" fetchpriority="high">
      </a>
      <div class="blog-featured-copy">
        <span class="blog-featured-label">خواندنی امروز</span>
        <span class="blog-article-category">{{ $featuredArticle->category?->name ?? 'مجله زرین' }}</span>
        <h2><a href="{{ route('blog.show', $featuredArticle) }}">{{ $featuredArticle->title }}</a></h2>
        <p>{{ $featuredArticle->excerpt }}</p>
        <div class="blog-article-meta">
          <span>{{ $featuredArticle->published_at?->format('Y/m/d') }}</span>
          <span>{{ number_format($featuredArticle->views) }} بازدید</span>
        </div>
        <a class="blog-read-link" href="{{ route('blog.show', $featuredArticle) }}">مطالعه مقاله <span aria-hidden="true">←</span></a>
      </div>
    </article>
  @endif

  @if($articles->count() > 1)
    <section class="blog-latest-section">
      <div class="blog-section-heading">
        <div><span class="blog-eyebrow">تازه‌های مجله</span><h2>بیشتر بخوانید</h2></div>
        <span>{{ $articles->total() }} مقاله</span>
      </div>
      <div class="blog-article-grid">
        @foreach($articles->skip(1) as $article)
          <article class="blog-article-card">
            <a class="blog-card-image" href="{{ route('blog.show', $article) }}" aria-label="خواندن مقاله {{ $article->title }}">
              <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" loading="lazy">
              <span class="blog-image-arrow" aria-hidden="true">↗</span>
            </a>
            <div class="blog-card-copy">
              <div class="blog-card-meta">
                <span>{{ $article->category?->name ?? 'مجله زرین' }}</span>
                <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->format('Y/m/d') }}</time>
              </div>
              <h3><a href="{{ route('blog.show', $article) }}">{{ $article->title }}</a></h3>
              <p>{{ $article->excerpt }}</p>
              <a class="blog-read-link" href="{{ route('blog.show', $article) }}">ادامه مطلب <span aria-hidden="true">←</span></a>
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @elseif(!$featuredArticle)
    <div class="blog-empty-state">
      <span aria-hidden="true">◇</span>
      <h2>مقاله‌ای برای نمایش پیدا نشد</h2>
      <p>دسته‌بندی دیگری را انتخاب کنید یا عبارت جستجو را تغییر دهید.</p>
      <a class="btn btn-gold" href="{{ route('blog.index') }}">مشاهده همه مقاله‌ها</a>
    </div>
  @endif

  @if($articles->hasPages())
    <div class="blog-pagination">{{ $articles->links() }}</div>
  @endif
</div>
@endsection
