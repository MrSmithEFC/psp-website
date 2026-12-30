/* Website review improvements (17 Dec 2026).
   Phones: the "Book a free call" bar slides up once you've scrolled past the top of the page,
   and tucks away again while a "Book a free consultation" button or the footer is on screen. */
(function () {
  var bar = document.querySelector('.psp-phonebar');
  if (!bar) return;
  bar.hidden = false;
  document.body.classList.add('psp-has-phonebar');
  var pastTop = false, blockers = 0;
  function show() { bar.classList.toggle('is-on', pastTop && blockers === 0); }
  function onScroll() { pastTop = window.scrollY > window.innerHeight * 0.8; show(); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (!('IntersectionObserver' in window)) return;
  var seen = new Set();
  var watcher = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) seen.add(e.target); else seen.delete(e.target);
    });
    blockers = seen.size;
    show();
  });
  document.querySelectorAll('.kit-cta, .kit-footer, .psp-hh .kit-btn').forEach(function (el) { watcher.observe(el); });
})();
