@if ($paginator->hasPages())
  <nav class="shop-pagination" role="navigation" aria-label="صفحه‌بندی محصولات">
    <p class="shop-pagination-summary">
      نمایش {{ $paginator->firstItem() }} تا {{ $paginator->lastItem() }} از {{ $paginator->total() }} محصول
    </p>

    <div class="shop-pagination-links">
      @if ($paginator->onFirstPage())
        <span class="shop-page-link is-disabled" aria-disabled="true">قبلی</span>
      @else
        <a class="shop-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">قبلی</a>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <span class="shop-page-ellipsis" aria-hidden="true">{{ $element }}</span>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page === $paginator->currentPage())
              <span class="shop-page-link is-current" aria-current="page">{{ $page }}</span>
            @else
              <a class="shop-page-link" href="{{ $url }}" aria-label="رفتن به صفحه {{ $page }}">{{ $page }}</a>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a class="shop-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">بعدی</a>
      @else
        <span class="shop-page-link is-disabled" aria-disabled="true">بعدی</span>
      @endif
    </div>
  </nav>
@endif
