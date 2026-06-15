/**
 * RestaurantMenuWP — Frontend JS
 *
 * Lightweight vanilla JS:
 *  - Animated item reveal on scroll (IntersectionObserver)
 *  - Category tab filtering (optional — add [data-rmwp-tabs] wrapper)
 */

(function () {
  'use strict';

  /* ---- Scroll reveal ----------------------------------------- */
  function initReveal() {
    if (!('IntersectionObserver' in window)) return;

    const items = document.querySelectorAll('.rmwp-item');
    if (!items.length) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry, i) => {
          if (entry.isIntersecting) {
            entry.target.style.transitionDelay = (i % 6) * 60 + 'ms';
            entry.target.classList.add('rmwp-item--visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );

    items.forEach((el) => {
      el.classList.add('rmwp-item--hidden');
      observer.observe(el);
    });
  }

  /* ---- Inject reveal CSS dynamically (keeps CSS file clean) -- */
  function injectRevealCSS() {
    const style = document.createElement('style');
    style.textContent = `
      .rmwp-item--hidden   { opacity:0; transform:translateY(18px); }
      .rmwp-item--visible  { opacity:1; transform:translateY(0);
                              transition: opacity .45s ease, transform .45s ease; }
    `;
    document.head.appendChild(style);
  }

  /* ---- Category tabs ----------------------------------------- */
  function initTabs() {
    const wrappers = document.querySelectorAll('[data-rmwp-tabs]');
    if (!wrappers.length) return;

    wrappers.forEach((wrapper) => {
      const tabsEl   = wrapper.querySelector('.rmwp-tabs__nav');
      const listEl   = wrapper.querySelector('.rmwp-menu__list');
      if (!tabsEl || !listEl) return;

      const tabs  = tabsEl.querySelectorAll('[data-category]');
      const items = listEl.querySelectorAll('.rmwp-item');

      tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
          const cat = tab.dataset.category;

          // Update active tab
          tabs.forEach((t) => t.classList.remove('rmwp-tab--active'));
          tab.classList.add('rmwp-tab--active');

          // Filter items
          items.forEach((item) => {
            const cats = (item.dataset.categories || '').split(',');
            const show = cat === 'all' || cats.includes(cat);
            item.style.display = show ? '' : 'none';
          });
        });
      });
    });
  }

  /* ---- Boot --------------------------------------------------- */
  function init() {
    injectRevealCSS();
    initReveal();
    initTabs();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
