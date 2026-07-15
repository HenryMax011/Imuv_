(function () {
  'use strict';

  const phone = (document.body.dataset.waPhone || '').replace(/\D/g, '');
  let prefetched = false;
  const prefetchWa = () => {
    if (prefetched || !phone) return;
    prefetched = true;
    const link = document.createElement('link');
    link.rel = 'prefetch';
    link.href = 'https://wa.me/' + phone;
    document.head.appendChild(link);
  };

  document.querySelectorAll('a[href*="wa.me"]').forEach((el) => {
    el.addEventListener('mouseenter', prefetchWa, { once: true, passive: true });
    el.addEventListener('focus', prefetchWa, { once: true, passive: true });
  });

  document.querySelectorAll('[data-wa-topic]').forEach((el) => {
    el.addEventListener('click', () => {
      const topic = el.getAttribute('data-wa-topic') || 'geral';
      try {
        window.dispatchEvent(
          new CustomEvent('imuv:whatsapp-click', { detail: { topic } })
        );
      } catch (_) {
        /* noop */
      }
    });
  });
})();
