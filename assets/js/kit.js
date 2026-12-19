/* ==========================================================================
   PSP LAYOUT KIT: SMALL SCRIPT
   Loaded with  <script src="js/kit.js" defer></script>  (no inline scripts,
   so it works under a strict Content Security Policy).
   Everything still works without it: the FAQ uses <details>, the menu
   links are ordinary links, and the magazine shows all its pages in a row.

   What it does:
     1. Phone menu: the hamburger button opens and closes the menu.
     2. Drop-down menus: the small arrow opens a menu item's sub-menu.
     3. FAQ: optionally keeps only one answer open (data-kit-faq-single).
     4. Gallery filter tabs (data-kit-filter / data-kit-cat).
     5. Magazine feature: two pages at a time (one on phones), Previous/Next.
     6. Contact form: in the kit only, says the form isn't connected yet.
   ========================================================================== */
(function () {
  'use strict';

  var body = document.body;
  body.classList.add('kit-js');

  /* ---- 1. Phone menu ---------------------------------------------------- */
  var header = document.querySelector('.kit-header');
  var toggle = document.querySelector('.kit-menu-toggle');
  function setMenu(open) {
    if (!header || !toggle) { return; }
    header.classList.toggle('kit-nav-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (toggle) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        toggle.focus();
      }
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth > 960) { setMenu(false); }
    });
  }

  /* ---- 2. Drop-down menus ---------------------------------------------- */
  var subToggles = document.querySelectorAll('.kit-nav__sub-toggle');
  function closeSubs(except) {
    subToggles.forEach(function (b) {
      if (b === except) { return; }
      b.setAttribute('aria-expanded', 'false');
      b.parentNode.classList.remove('kit-nav__item--open');
    });
  }
  subToggles.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = btn.getAttribute('aria-expanded') !== 'true';
      closeSubs(btn);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.parentNode.classList.toggle('kit-nav__item--open', open);
    });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest || !e.target.closest('.kit-nav__item')) { closeSubs(null); }
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeSubs(null); }
  });

  /* ---- 3. FAQ: only one answer open at a time (optional) ---------------- */
  document.querySelectorAll('[data-kit-faq-single]').forEach(function (faq) {
    var items = faq.querySelectorAll('details');
    items.forEach(function (d) {
      d.addEventListener('toggle', function () {
        if (!d.open) { return; }
        items.forEach(function (other) { if (other !== d) { other.open = false; } });
      });
    });
  });

  /* ---- 4. Gallery filter tabs ------------------------------------------- */
  document.querySelectorAll('[data-kit-filters]').forEach(function (tabs) {
    var gallery = document.getElementById(tabs.getAttribute('data-kit-filters'));
    if (!gallery) { return; }
    var buttons = tabs.querySelectorAll('[data-kit-filter]');
    tabs.hidden = false;
    buttons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var want = btn.getAttribute('data-kit-filter');
        buttons.forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
        gallery.querySelectorAll('[data-kit-cat]').forEach(function (item) {
          item.hidden = want !== 'all' && item.getAttribute('data-kit-cat') !== want;
        });
      });
    });
  });

  /* ---- 5. Magazine feature ("Issue 01") ---------------------------------- */
  document.querySelectorAll('.kit-issue__spread').forEach(function (spread) {
    var pages = spread.querySelectorAll('.kit-issue__page');
    var prev = spread.querySelector('[data-kit-issue-prev]');
    var next = spread.querySelector('[data-kit-issue-next]');
    var count = spread.querySelector('.kit-issue__count');
    var pagesBox = spread.querySelector('.kit-issue__pages');
    var start = 0;
    function perView() { return window.innerWidth <= 600 ? 1 : 2; }
    function show() {
      var n = perView();
      if (start > pages.length - 1) { start = Math.max(0, pages.length - n); }
      start = start - (start % n);
      pages.forEach(function (p, i) { p.hidden = i < start || i >= start + n; });
      if (pagesBox) { pagesBox.classList.toggle('kit-issue__pages--single', n === 1); }
      var last = Math.min(start + n, pages.length);
      if (count) { count.textContent = 'Pages ' + (start + 1) + (last > start + 1 ? '–' + last : '') + ' of ' + pages.length; }
      if (prev) { prev.disabled = start === 0; }
      if (next) { next.disabled = start + n >= pages.length; }
    }
    if (prev) { prev.addEventListener('click', function () { start = Math.max(0, start - perView()); show(); }); }
    if (next) { next.addEventListener('click', function () { start = start + perView(); show(); }); }
    window.addEventListener('resize', show);
    show();
  });

  /* ---- 6. Contact form (kit only: not connected to anything) ------------- */
  document.querySelectorAll('form[data-kit-demo-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = form.querySelector('.kit-form__sent');
      if (msg) { msg.hidden = false; msg.focus(); }
    });
  });
}());
