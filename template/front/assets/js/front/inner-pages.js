/* Shared, progressively enhanced navigation for TDesk inner pages. */
(() => {
  'use strict';
  const header = document.querySelector('.site-header');
  const toggle = document.getElementById('site-menu-toggle');
  const nav = document.getElementById('site-navigation');
  const mobile = matchMedia('(max-width: 960px)');
  const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
  const closeMenu = (restoreFocus = false) => {
    if (!toggle || !nav) return;
    const wasOpen = nav.classList.contains('is-open');
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open navigation');
    if (wasOpen && restoreFocus) toggle.focus();
  };
  if (header && toggle && nav) {
    header.classList.add('is-enhanced');
    toggle.addEventListener('click', () => {
      const open = !nav.classList.contains('is-open');
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
    });
    nav.addEventListener('click', event => {
      if (event.target.closest('a:not([data-shell-dialog])')) closeMenu();
    });
    mobile.addEventListener('change', () => {
      if (mobile.matches && nav.contains(document.activeElement)) toggle.focus();
      closeMenu();
    });
    document.addEventListener('click', event => { if (!header.contains(event.target)) closeMenu(); });
  }
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      if (document.querySelector('dialog[open]')) return;
      closeMenu(true);
      document.querySelectorAll('.account-menu[open]').forEach(menu => {
        menu.open = false;
        menu.querySelector('summary').focus();
      });
    }
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      document.querySelector('[data-shell-dialog="shell-search-dialog"]')?.click();
    }
  });
  let opener = null;
  document.querySelectorAll('[data-shell-dialog]').forEach(trigger => {
    trigger.addEventListener('click', event => {
      const dialog = document.getElementById(trigger.dataset.shellDialog);
      if (!dialog?.showModal) return;
      event.preventDefault();
      const accountMenu = trigger.closest('.account-menu');
      opener = accountMenu?.querySelector('summary') || trigger;
      if (accountMenu) accountMenu.open = false;
      dialog.showModal();
      document.body.classList.add('dialog-open');
      if (dialog.id === 'shell-search-dialog') dialog.querySelector('input')?.focus();
    });
  });
  document.querySelectorAll('.shell-dialog').forEach(dialog => {
    dialog.querySelector('[data-shell-close]')?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
      if (event.target !== dialog) return;
      const rect = dialog.getBoundingClientRect();
      if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
    });
    dialog.addEventListener('close', () => {
      if (!document.querySelector('dialog[open]')) document.body.classList.remove('dialog-open');
      opener?.focus();
    });
  });
  document.addEventListener('click', event => {
    document.querySelectorAll('.account-menu[open]').forEach(menu => {
      if (!menu.contains(event.target)) menu.open = false;
    });
  });
  const backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    const update = () => { backToTop.hidden = window.scrollY < 500; };
    window.addEventListener('scroll', update, { passive: true });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
      document.getElementById('main-content')?.focus({ preventScroll: true });
    });
    update();
  }
  if ('IntersectionObserver' in window && !reducedMotion.matches) {
    const reveal = element => element.classList.remove('is-pending');
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { reveal(entry.target); observer.unobserve(entry.target); }
    }), { threshold: 0.06 });
    document.querySelectorAll('.page-section, .account-stage').forEach(section => {
      // Reveal the whole section once; individual rows and controls remain stable.
      if (section.getBoundingClientRect().top < innerHeight) return;
      section.classList.add('inner-reveal', 'is-pending');
      section.addEventListener('focusin', () => reveal(section), { once: true });
      observer.observe(section);
    });
    reducedMotion.addEventListener('change', event => {
      if (event.matches) { document.querySelectorAll('.inner-reveal').forEach(reveal); observer.disconnect(); }
    });
  }
})();
