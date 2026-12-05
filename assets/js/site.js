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

/* Circuit-board "electric charge" behind the navy cards on hover.
   Adds a faint circuit drawing to each card; when you point at a card, pulses
   of light run along the traces and a spark travels round the card's edge. */
(function () {
  var SVGNS = 'http://www.w3.org/2000/svg';
  // Traces drawn on a 400 x 400 board (right-angled lines, like a circuit board)
  var traces = [
    'M0 60 H120 V140 H260 V40 H400',
    'M0 200 H70 V260 H210 V180 H330 V230 H400',
    'M40 400 V320 H150 V370 H290 V300 H400',
    'M180 0 V90 H330 V150',
    'M0 330 H40 V290 H110',
    'M260 400 V340 H360 V280'
  ];
  var pads = [[120,140],[260,40],[70,260],[210,180],[330,230],[150,370],[290,300],[330,150],[110,290],[360,280],[180,90]];

  function board() {
    var svg = document.createElementNS(SVGNS, 'svg');
    svg.setAttribute('viewBox', '0 0 400 400');
    svg.setAttribute('preserveAspectRatio', 'xMidYMid slice');
    svg.setAttribute('class', 'psp-circuit');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    traces.forEach(function (d, i) {
      var base = document.createElementNS(SVGNS, 'path');
      base.setAttribute('d', d); base.setAttribute('class', 'psp-circuit__trace');
      svg.appendChild(base);
      var pulse = document.createElementNS(SVGNS, 'path');
      pulse.setAttribute('d', d); pulse.setAttribute('pathLength', '100');
      pulse.setAttribute('class', 'psp-circuit__pulse');
      pulse.style.animationDelay = (i * -0.45) + 's';
      pulse.style.animationDuration = (1.8 + (i % 3) * 0.5) + 's';
      svg.appendChild(pulse);
    });
    pads.forEach(function (p) {
      var c = document.createElementNS(SVGNS, 'circle');
      c.setAttribute('cx', p[0]); c.setAttribute('cy', p[1]); c.setAttribute('r', '3.2');
      c.setAttribute('class', 'psp-circuit__pad');
      svg.appendChild(c);
    });
    return svg;
  }

  document.querySelectorAll('.psp-navy .kit-card:not(.psp-cream-card), .psp-logo-box, .psp-navy .kit-prices').forEach(function (card) {
    card.classList.add('psp-charged');
    card.insertBefore(board(), card.firstChild);
    var spark = document.createElement('span');
    spark.className = 'psp-spark';
    spark.setAttribute('aria-hidden', 'true');
    card.appendChild(spark);
  });
})();
