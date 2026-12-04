/* PSP site: gentle "float in" as you scroll.
   Anything already on screen when the page opens stays put (no flicker);
   everything further down fades and rises into place as it comes into view.
   Skipped for visitors whose device asks for less motion, and without
   JavaScript everything simply shows as normal. */
(function () {
  if (!('IntersectionObserver' in window)) return;
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var selectors = [
    '.kit-section-head', '.kit-intro__inner > *', '.kit-split__media', '.kit-split__body',
    '.kit-grid > *', '.kit-step', '.kit-prices', '.kit-panel', '.kit-cta .kit-container > *',
    '.kit-legal__section', '.kit-legal__toc', '.kit-404__panel', '.kit-note',
    '.kit-container--narrow > .kit-card', '.kit-footer__grid > *'
  ];
  var items = Array.prototype.slice.call(document.querySelectorAll(selectors.join(',')));
  var fold = window.innerHeight * 0.92;

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('psp-in'); io.unobserve(e.target); }
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

  items.forEach(function (el) {
    if (el.getBoundingClientRect().top < fold) return;      // already visible: leave it alone
    // Stagger items that sit side by side (cards in a row, steps)
    var parent = el.parentElement, i = 0;
    if (parent && (parent.classList.contains('kit-grid') || parent.classList.contains('kit-steps'))) {
      i = Array.prototype.indexOf.call(parent.children, el) % 3;
    }
    el.style.setProperty('--psp-delay', (i * 0.12) + 's');
    el.classList.add('psp-reveal');
    io.observe(el);
  });
})();
