@extends('layouts.app')
@section('title',$article->title.' — DRIKANA')
@section('content')
<div class="blog-page blog-story-page">
  <nav class="blog-breadcrumb" aria-label="مسیر صفحه">
    <a href="{{ route('home') }}">خانه</a><span>/</span><a href="{{ route('blog.index') }}">مجله زرین</a><span>/</span><span>{{ $article->title }}</span>
  </nav>
  <article class="blog-story">
    <header class="blog-story-header">
      <span class="blog-article-category">{{ $article->category?->name ?? 'مجله زرین' }}</span>
      <h1>{{ $article->title }}</h1>
      @if($article->excerpt)<p>{{ $article->excerpt }}</p>@endif
      <div class="blog-article-meta">
        <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->format('Y/m/d') }}</time>
        <span>{{ number_format($article->views) }} بازدید</span>
      </div>
    </header>
    <figure class="blog-story-cover">
      <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" fetchpriority="high">
    </figure>
    <div class="blog-story-content">
      <div class="article-body">{!! $article->body !!}</div>
    </div>
  </article>

  @if($related->isNotEmpty())
    <section class="blog-related-section">
      <div class="blog-section-heading">
        <div><span class="blog-eyebrow">مطالعه بیشتر</span><h2>مقالات مرتبط</h2></div>
        <a href="{{ route('blog.index') }}">همه مقاله‌ها <span aria-hidden="true">←</span></a>
      </div>
      <div class="blog-related-grid {{ $related->count() === 1 ? 'blog-related-grid-single' : '' }}">
        @foreach($related as $relatedArticle)
          <article class="blog-article-card">
            <a class="blog-card-image" href="{{ route('blog.show', $relatedArticle) }}" aria-label="خواندن مقاله {{ $relatedArticle->title }}">
              <img src="{{ $relatedArticle->cover_url }}" alt="{{ $relatedArticle->title }}" loading="lazy">
              <span class="blog-image-arrow" aria-hidden="true">↗</span>
            </a>
            <div class="blog-card-copy">
              <span class="blog-card-category">{{ $relatedArticle->category?->name ?? 'مجله زرین' }}</span>
              <h3><a href="{{ route('blog.show', $relatedArticle) }}">{{ $relatedArticle->title }}</a></h3>
              <p>{{ $relatedArticle->excerpt }}</p>
              <a class="blog-read-link" href="{{ route('blog.show', $relatedArticle) }}">ادامه مطلب <span aria-hidden="true">←</span></a>
            </div>
          </article>
        @endforeach
      </div>
    </section>
  @endif
</div>
@endsection
