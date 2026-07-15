(function () {
  'use strict';

  /* Sticky WhatsApp: esconde quando painel hero ou CTA final estão visíveis */
  const sticky = document.getElementById('sticky-cta');
  const waTargets = ['orcamento', 'contato']
    .map((id) => document.getElementById(id))
    .filter(Boolean);
  if (sticky && waTargets.length && 'IntersectionObserver' in window) {
    const visible = new Set();
    const obs = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) visible.add(e.target.id);
          else visible.delete(e.target.id);
        });
        sticky.classList.toggle('is-hidden', visible.size > 0);
      },
      { threshold: 0.1 }
    );
    waTargets.forEach((el) => obs.observe(el));
  }

  const header = document.getElementById('site-header');
  const navToggle = document.getElementById('nav-toggle');
  const mobileNav = document.getElementById('mobile-nav');

  /* Header scroll */
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 20);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Mobile menu */
  if (navToggle && mobileNav) {
    const closeMenu = () => {
      navToggle.setAttribute('aria-expanded', 'false');
      mobileNav.hidden = true;
      document.body.style.overflow = '';
    };

    navToggle.addEventListener('click', () => {
      const open = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', open ? 'false' : 'true');
      mobileNav.hidden = open;
      document.body.style.overflow = open ? '' : 'hidden';
    });

    mobileNav.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', closeMenu);
    });
  }

  /* Scroll suave + atualiza # na barra de endereço (sitelinks) */
  function scrollToSection(hash, behavior) {
    if (!hash || hash === '#') return false;
    const target = document.querySelector(hash);
    if (!target) return false;
    const headerH = header ? header.offsetHeight : 0;
    const top = target.getBoundingClientRect().top + window.scrollY - headerH - 12;
    window.scrollTo({ top, behavior: behavior || 'smooth' });
    return true;
  }

  function setSectionHash(hash) {
    if (!hash || hash === '#') return;
    const next = hash.startsWith('#') ? hash : '#' + hash;
    if (window.location.hash === next) return;
    history.pushState(null, '', next);
  }

  document.querySelectorAll('a[href*="#"]').forEach((anchor) => {
    anchor.addEventListener('click', (e) => {
      const href = anchor.getAttribute('href');
      if (!href || href === '#') return;
      const hashIndex = href.indexOf('#');
      if (hashIndex === -1) return;
      const hash = href.slice(hashIndex);
      const path = href.slice(0, hashIndex) || window.location.pathname;
      const samePage =
        path === '' ||
        path === window.location.pathname ||
        path === window.location.pathname.replace(/\/$/, '') ||
        (path.endsWith('/') && path.slice(0, -1) === window.location.pathname.replace(/\/$/, ''));
      if (!samePage) return;
      if (!document.querySelector(hash)) return;
      e.preventDefault();
      if (scrollToSection(hash, 'smooth')) {
        setSectionHash(hash);
      }
      if (mobileNav && navToggle && !mobileNav.hidden) {
        navToggle.setAttribute('aria-expanded', 'false');
        mobileNav.hidden = true;
        document.body.style.overflow = '';
      }
    });
  });

  if (window.location.hash) {
    requestAnimationFrame(() => {
      scrollToSection(window.location.hash, 'auto');
    });
  }

  window.addEventListener('hashchange', () => {
    if (window.location.hash) {
      scrollToSection(window.location.hash, 'smooth');
    }
  });

  /* Pros/cons mobile tabs */
  const prosCons = document.querySelector('[data-pros-cons]');
  if (prosCons) {
    const panels = prosCons.querySelectorAll('[data-panel]');
    const tabs = prosCons.querySelectorAll('[data-pros-tab]');

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const index = tab.getAttribute('data-pros-tab');
        tabs.forEach((t) => {
          const active = t.getAttribute('data-pros-tab') === index;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        panels.forEach((panel) => {
          const show = panel.getAttribute('data-panel') === index;
          panel.classList.toggle('is-active', show);
          panel.hidden = !show;
        });
      });
    });
  }

  /* Stats counter */
  const statsBlock = document.querySelector('[data-stats]');
  if (statsBlock && 'IntersectionObserver' in window) {
    const counters = statsBlock.querySelectorAll('[data-target]');
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const format = (n) => `+${Math.round(n).toLocaleString('pt-BR')}`;

    const run = () => {
      if (prefersReduced) {
        counters.forEach((el) => {
          el.textContent = format(Number(el.dataset.target));
        });
        return;
      }

      const duration = 1200;
      const targets = [...counters].map((el) => Number(el.dataset.target));
      const start = performance.now();

      const tick = (now) => {
        const p = Math.min((now - start) / duration, 1);
        const eased = 1 - (1 - p) ** 3;
        counters.forEach((el, i) => {
          el.textContent = format(targets[i] * eased);
        });
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
      (entries) => {
        if (entries.some((e) => e.isIntersecting)) {
          run();
          observer.disconnect();
        }
      },
      { threshold: 0.2 }
    );
    observer.observe(statsBlock);
  }

  /* Accordion: only one open per group (optional UX) */
  document.querySelectorAll('[data-accordion-group]').forEach((group) => {
    const items = group.querySelectorAll('.accordion-item');
    items.forEach((item) => {
      item.addEventListener('toggle', () => {
        if (!item.open) return;
        items.forEach((other) => {
          if (other !== item) other.open = false;
        });
      });
    });
  });
})();
