(function($){
  function whenSwiperReady(run, tries){
    tries = typeof tries === 'number' ? tries : 60; // ~6s
    if (window.Swiper) { run(); return; }
    if (tries <= 0) { console.warn('Swiper not found'); return; }
    setTimeout(function(){ whenSwiperReady(run, tries - 1); }, 100);
  }

  function parseConfigs(root){
  var out = [];
  var scope = root || document;
  // читаємо data-скрипти, які надруковані через wp_print_inline_script_tag()
  var nodes = scope.querySelectorAll('script[type="application/json"][id^="psukcssfe-cfg-"]');
  nodes.forEach(function(n){
    try {
      var cfg = JSON.parse(n.textContent || '{}');
      if (cfg && cfg.sliderId) out.push(cfg);
    } catch(e){}
  });
  return out;
}


  function initOne(cfg){
    var root = document.getElementById(cfg.sliderId);
    if (!root) return;
    if (root.dataset.psukcssfeInit === '1') return;
    var el = root.querySelector('.swiper');
    if (!el) return;

    root.dataset.psukcssfeInit = '1';

    var options = {
      loop: cfg.loop,
      centeredSlides: cfg.centeredSlides,
      autoHeight: cfg.autoHeight,
      autoplay: cfg.autoplay,
      slidesPerGroup: cfg.slidesPerGroup,
      loopFillGroupWithBlank: true,
      spaceBetween: cfg.spaceBetween,
      effect: cfg.effect,
      observer: true,
      observeParents: true,
      pagination: cfg.pagination,
      navigation: cfg.navigation,
      breakpoints: {
        1025: { slidesPerView: cfg.slidesPc,    slidesPerGroup: cfg.slidesPerGroup,        spaceBetween: cfg.spaceBetween,        grid: { rows: cfg.rows } },
        768:  { slidesPerView: cfg.slidesTablet,slidesPerGroup: cfg.slidesPerGroupTablet,  spaceBetween: cfg.spaceBetweenTablet,  grid: { rows: cfg.rowsTablet } },
        0:    { slidesPerView: cfg.slidesMobile,slidesPerGroup: cfg.slidesPerGroupMobile,  spaceBetween: cfg.spaceBetweenMobile,  grid: { rows: cfg.rowsMobile } }
      }
    };
    if (cfg.rows > 1) options.grid = { rows: cfg.rows, fill: cfg.gridFill };

    new Swiper(el, options);
  }

  function bootIn(scope){
    whenSwiperReady(function(){
      parseConfigs(scope || document).forEach(initOne);
    });
  }

  // фронт
  $(function(){ bootIn(document); });

  // редактор Elementor: ініціалізувати при рендері віджета
  $(window).on('elementor/frontend/init', function(){
    elementorFrontend.hooks.addAction(
      'frontend/element_ready/psukcssfe_custom_swiper_slider_template.default',
      function(scope){ bootIn(scope[0]); }
    );
    // підстраховка: глобальний хук теж перевіряє DOM у вставленому шматку
    elementorFrontend.hooks.addAction('frontend/element_ready/global', function(scope){ bootIn(scope[0]); });
  });
})(jQuery);
