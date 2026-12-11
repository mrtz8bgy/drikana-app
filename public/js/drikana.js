(function(){
  var sidebarToggle = document.querySelector('[data-sidebar-toggle]');
  var sidebarCollapsed = localStorage.getItem('drikana-sidebar-collapsed') === 'true';
  document.querySelectorAll('.shell').forEach(function(shell){
    shell.classList.toggle('sidebar-collapsed', sidebarCollapsed);
  });
  if (sidebarToggle) {
    sidebarToggle.setAttribute('aria-expanded', sidebarCollapsed ? 'false' : 'true');
    sidebarToggle.setAttribute('aria-label', sidebarCollapsed ? 'نمایش منوی کناری' : 'پنهان کردن منوی کناری');
    sidebarToggle.addEventListener('click', function(){
      var isCollapsed = document.querySelector('.shell').classList.toggle('sidebar-collapsed');
      sidebarToggle.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
      sidebarToggle.setAttribute('aria-label', isCollapsed ? 'نمایش منوی کناری' : 'پنهان کردن منوی کناری');
      localStorage.setItem('drikana-sidebar-collapsed', isCollapsed ? 'true' : 'false');
    });
  }

  var saved = localStorage.getItem('drikana-theme');
  var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
  var theme = saved || (prefersDark ? 'dark' : 'light');
  document.documentElement.setAttribute('data-theme', theme);
  document.addEventListener('click', function(e){
    if (e.target.closest('[data-theme-toggle]')) {
      var cur = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', cur);
      localStorage.setItem('drikana-theme', cur);
    }
  });

  document.querySelectorAll('[data-category-menu]').forEach(function(menu){
    var toggle = menu.querySelector('[data-category-menu-toggle]');
    if (!toggle) return;

    toggle.addEventListener('click', function(){
      var isOpen = menu.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    document.addEventListener('click', function(event){
      if (!menu.contains(event.target)) {
        menu.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', function(event){
      if (event.key === 'Escape') {
        menu.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  });

  document.querySelectorAll('[data-home-slider]').forEach(function(slider){
    var slides = Array.from(slider.querySelectorAll('[data-home-slide]'));
    var indicators = Array.from(slider.querySelectorAll('[data-home-slide-to]'));
    if (slides.length < 2) return;

    var activeIndex = 0;
    var interval;
    function showSlide(index){
      activeIndex = index;
      slides.forEach(function(slide, slideIndex){
        var active = slideIndex === index;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });
      indicators.forEach(function(indicator, indicatorIndex){
        var active = indicatorIndex === index;
        indicator.classList.toggle('active', active);
        indicator.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
    }
    function startAutoplay(){
      interval = window.setInterval(function(){
        showSlide((activeIndex + 1) % slides.length);
      }, 5000);
    }

    indicators.forEach(function(indicator){
      indicator.addEventListener('click', function(){
        showSlide(Number(indicator.getAttribute('data-home-slide-to')));
        window.clearInterval(interval);
        startAutoplay();
      });
    });
    startAutoplay();
  });

  document.querySelectorAll('[data-product-carousel-track]').forEach(function(track){
    var section = track.closest('.product-carousel-section');
    var previous = section && section.querySelector('[data-product-carousel-prev]');
    var next = section && section.querySelector('[data-product-carousel-next]');
    var rtl = window.getComputedStyle(track).direction === 'rtl';
    var behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';

    function scrollDistance(){
      var card = track.querySelector('.carousel-product-card');
      if (!card) return track.clientWidth * 0.8;
      var gap = parseFloat(window.getComputedStyle(track).columnGap) || 0;
      return card.getBoundingClientRect().width + gap;
    }

    if (previous) {
      previous.addEventListener('click', function(){
        track.scrollBy({left: rtl ? scrollDistance() : -scrollDistance(), behavior: behavior});
      });
    }
    if (next) {
      next.addEventListener('click', function(){
        track.scrollBy({left: rtl ? -scrollDistance() : scrollDistance(), behavior: behavior});
      });
    }
  });

  document.querySelectorAll('[data-product-variant-select]').forEach(function(select){
    var price = document.querySelector('[data-product-current-price]');
    var originalPrice = document.querySelector('[data-product-original-price]');
    if (!price || !originalPrice) return;

    function updatePrice(){
      var option = select.options[select.selectedIndex];
      var salePrice = Number(option.getAttribute('data-sale-price'));
      var basePrice = Number(option.getAttribute('data-original-price'));
      price.textContent = salePrice.toLocaleString('en-US', {maximumFractionDigits: 0});
      originalPrice.textContent = basePrice.toLocaleString('en-US', {maximumFractionDigits: 0});
      originalPrice.hidden = option.getAttribute('data-has-discount') !== 'true';
    }

    select.addEventListener('change', updatePrice);
    updatePrice();
  });
})();
