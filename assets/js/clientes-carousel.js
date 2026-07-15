(function () {
  'use strict';

  const viewport = document.querySelector('[data-clientes-carousel]');
  if (!viewport || typeof window.EmblaCarousel !== 'function') return;

  const track = viewport.querySelector('.clientes-belt__track');
  if (!track) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function trackOverflows() {
    return track.scrollWidth > viewport.clientWidth + 8;
  }

  function initCarousel() {
    if (viewport.dataset.clientesReady === '1') {
      return;
    }

    const shouldScroll = trackOverflows() && !reducedMotion;

    const plugins = [];
    if (shouldScroll && typeof window.EmblaCarouselAutoScroll === 'function') {
      plugins.push(
        window.EmblaCarouselAutoScroll({
          playOnInit: true,
          speed: 1.2,
          stopOnInteraction: false,
          stopOnMouseEnter: true,
        })
      );
    }

    window.EmblaCarousel(
      viewport,
      {
        loop: shouldScroll,
        align: shouldScroll ? 'start' : 'center',
        dragFree: shouldScroll,
        containScroll: shouldScroll ? false : 'trimSnaps',
        watchDrag: shouldScroll,
      },
      plugins
    );

    viewport.dataset.clientesReady = '1';
    viewport.classList.add('clientes-belt__viewport--ready');
    viewport.classList.toggle('clientes-belt__viewport--static', !shouldScroll);
  }

  if (document.readyState === 'complete') {
    initCarousel();
  } else {
    window.addEventListener('load', initCarousel, { once: true });
  }
})();
