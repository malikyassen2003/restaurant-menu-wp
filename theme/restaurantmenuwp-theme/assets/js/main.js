/**
 * RestaurantMenuWP — main.js
 *
 * Covers:
 *  1. Header scroll shadow
 *  2. Mobile hamburger toggle
 *  3. Sticky section tab filtering (menu page)
 *  4. Smooth scroll to section on tab click
 *  5. Active tab highlight on scroll (IntersectionObserver)
 *  6. Item card reveal on scroll
 */

(function () {
  'use strict';

  /* ─── 1. Header scroll state ──────────────────────────────── */
  const header = document.querySelector('.rmwp-header');
  if (header) {
    const onScroll = () =>
      header.classList.toggle('rmwp-header--scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ─── 2. Mobile hamburger ─────────────────────────────────── */
  const hamburger = document.querySelector('.rmwp-hamburger');
  const nav       = document.querySelector('.rmwp-nav');

  if (hamburger && nav) {
    hamburger.addEventListener('click', () => {
      const expanded = hamburger.getAttribute('aria-expanded') === 'true';
      hamburger.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('is-open', !expanded);
      document.body.style.overflow = expanded ? '' : 'hidden';
    });

    // Close on outside click
    document.addEventListener('click', (e) => {
      if (!header.contains(e.target) && nav.classList.contains('is-open')) {
        hamburger.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
        document.body.style.overflow = '';
      }
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        hamburger.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
        document.body.style.overflow = '';
        hamburger.focus();
      }
    });
  }

  /* ─── Menu page only ──────────────────────────────────────── */
  const menuPage = document.querySelector('.rmwp-menu-page');
  if (!menuPage) return;

  const tabs       = document.querySelectorAll('.rmwp-section-tab');
  const sections   = document.querySelectorAll('.rmwp-menu-section');
  const emptyState = document.getElementById('rmwp-empty');
  const stickyNav  = document.getElementById('rmwp-tabs');

  /* ─── 3. Tab click → filter sections ─────────────────────── */
  function setActiveTab(target) {
    tabs.forEach((t) => t.classList.toggle('rmwp-section-tab--active', t.dataset.target === target));

    let visible = 0;
    sections.forEach((sec) => {
      const show = target === 'all' || sec.dataset.section === target;
      sec.hidden = !show;
      if (show) visible++;
    });

    if (emptyState) emptyState.hidden = visible > 0;
  }

  tabs.forEach((tab) => {
    tab.addEventListener('click', (e) => {
      e.preventDefault();
      const target = tab.dataset.target;
      setActiveTab(target);

      // Smooth scroll to section (skip for "all")
      if (target !== 'all') {
        const dest = document.getElementById('section-' + target);
        if (dest) {
          const offset = (header?.offsetHeight || 68) + (stickyNav?.offsetHeight || 52) + 24;
          const top    = dest.getBoundingClientRect().top + window.scrollY - offset;
          window.scrollTo({ top, behavior: 'smooth' });
        }
      } else {
        window.scrollTo({ top: menuPage.offsetTop - 20, behavior: 'smooth' });
      }
    });
  });

  /* ─── 4. Scroll → highlight correct tab ──────────────────── */
  if ('IntersectionObserver' in window && sections.length) {
    const headerH = (header?.offsetHeight || 68) + (stickyNav?.offsetHeight || 52) + 32;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const slug   = entry.target.dataset.section;
            const active = document.querySelector(`.rmwp-section-tab[data-target="${slug}"]`);
            if (active) {
              tabs.forEach((t) => t.classList.remove('rmwp-section-tab--active'));
              active.classList.add('rmwp-section-tab--active');
              // Scroll tab into view inside the sticky nav
              active.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            }
          }
        });
      },
      {
        rootMargin: `-${headerH}px 0px -55% 0px`,
        threshold: 0,
      }
    );

    sections.forEach((sec) => observer.observe(sec));
  }

  /* ─── 5. Item card reveal on scroll ──────────────────────── */
  if ('IntersectionObserver' in window) {
    const cardObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.style.animationPlayState = 'running';
            cardObserver.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08 }
    );

    document.querySelectorAll('.rmwp-item').forEach((card) => {
      // Pause animation until in view
      card.style.animationPlayState = 'paused';
      cardObserver.observe(card);
    });
  }

})();
