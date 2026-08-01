(function($) {

    "use strict";

    $(document).ready(function() {

      initPortfolioFilter();

      if (typeof lightbox !== 'undefined') {
        lightbox.option({
          'resizeDuration': 200,
          'wrapAround': true,
          'fitImagesInViewport': true
        });
      }

      if (typeof Swiper !== 'undefined' && document.querySelector('.testimonial-swiper')) {
        new Swiper(".testimonial-swiper", {
          spaceBetween: 20,
          pagination: {
            el: ".testimonial-swiper-pagination",
            clickable: true,
          },
          breakpoints: {
            0: {
              slidesPerView: 1,
            },
            800: {
              slidesPerView: 3,
            },
            1400: {
              slidesPerView: 3,
            }
          },
        });
      }

    });

    /**
     * Homepage portfolio filter by database category slug (e.g. ai-automation).
     */
    function initPortfolioFilter() {
      var $section = $('#portfolio');
      if ($section.length === 0) {
        return;
      }

      var $items = $section.find('.portfolio-item[data-portfolio-category]');
      var $buttons = $section.find('a[data-portfolio-filter]');
      var $empty = $('#portfolio-empty');

      if ($items.length === 0 || $buttons.length === 0) {
        return;
      }

      function applyFilter(categorySlug) {
        var visibleCount = 0;
        var showAll = !categorySlug || categorySlug === '*';

        $items.each(function() {
          var $item = $(this);
          var itemCategory = ($item.attr('data-portfolio-category') || '').toLowerCase();
          var show = showAll || itemCategory === String(categorySlug).toLowerCase();
          $item.toggleClass('portfolio-item-hidden', !show);
          if (show) {
            visibleCount++;
          }
        });

        if ($empty.length) {
          if (visibleCount === 0) {
            $empty.removeClass('d-none');
          } else {
            $empty.addClass('d-none');
          }
        }
      }

      var initialCategory = $buttons.filter('.is-checked').attr('data-portfolio-filter');
      if (!initialCategory) {
        initialCategory = $buttons.first().attr('data-portfolio-filter');
        $buttons.removeClass('is-checked');
        $buttons.first().addClass('is-checked');
      }

      applyFilter(initialCategory);

      $buttons.on('click', function(e) {
        e.preventDefault();
        var categorySlug = $(this).attr('data-portfolio-filter');
        if (!categorySlug) {
          return;
        }
        $buttons.removeClass('is-checked');
        $(this).addClass('is-checked');
        applyFilter(categorySlug);
      });
    }

})(jQuery);
