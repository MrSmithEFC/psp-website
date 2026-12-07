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

  // A board of its own for the About blueprint (800 x 1000, same shape as the
  // drawing). Traces run through the open spaces between the drawing's boxes.
  var planTraces = [
    'M0 100 H180 V240 H250',
    'M240 0 V120 H150 V60',
    'M560 0 V60 H620 V170 H560',
    'M800 260 H620 V380 H520',
    'M800 420 H720 V300',
    'M0 420 H140 V500 H310',
    'M800 520 H700 V500 H560',
    'M0 900 H200 V720 H260',
    'M800 780 H600 V720 H540',
    'M400 1000 V880 H300 V860',
    'M0 620 H60 V560 H100'
  ];
  var planPads = [[250,240],[180,240],[150,60],[560,170],[620,60],[520,380],[620,380],[720,300],[310,500],[140,500],[560,500],[260,720],[200,720],[540,720],[600,720],[300,860],[100,560]];

  function board(tr, pd, w, h, r) {
    tr = tr || traces; pd = pd || pads; w = w || 400; h = h || 400; r = r || '3.2';
    var svg = document.createElementNS(SVGNS, 'svg');
    svg.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
    svg.setAttribute('preserveAspectRatio', 'xMidYMid slice');
    svg.setAttribute('class', 'psp-circuit');
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    tr.forEach(function (d, i) {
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
    pd.forEach(function (p) {
      var c = document.createElementNS(SVGNS, 'circle');
      c.setAttribute('cx', p[0]); c.setAttribute('cy', p[1]); c.setAttribute('r', r);
      c.setAttribute('class', 'psp-circuit__pad');
      svg.appendChild(c);
    });
    return svg;
  }

  // Only two circuit boards now (Mr Smith, 7 Dec 2026, after his daughter found them too distracting on
  // her phone): the main PSP logo box at the top of every page, and the "Before" box on the Dashboards
  // page (marked psp-keep-circuit). Every other card, menu panel and photo has none.
  document.querySelectorAll('.psp-logo-box:not(.psp-client-box), .psp-keep-circuit').forEach(function (card) {
    card.classList.add('psp-charged');
    if (card.classList.contains('psp-about-plan-wrap')) {
      var plan = board(planTraces, planPads, 800, 1000, '5');
      plan.querySelectorAll('.psp-circuit__pulse').forEach(function (el, i) {
        el.style.animationDuration = (3.2 + (i % 4) * 0.7) + 's';
        el.style.animationDelay = (i * -0.9) + 's';
      });
      card.insertBefore(plan, card.firstChild);
      return; // no edge spark here: it looked like a flicker round the drawing
    }
    card.insertBefore(board(), card.firstChild);
    var spark = document.createElement('span');
    spark.className = 'psp-spark';
    spark.setAttribute('aria-hidden', 'true');
    card.appendChild(spark);
  });
})();

/* ---------------------------------------------------------------------------
   Visual effects (5 Dec 2026): play-on-scroll, counters, photo switch,
   before/after slider and the soft spotlight on navy sections.
   --------------------------------------------------------------------------- */
(function () {
  var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var doc = document.documentElement;
  doc.classList.add('psp-fx-on');
  if (still) doc.classList.add('psp-still');

  function fmt(n, prefix) {
    return (prefix || '') + String(Math.round(n)).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  }
  function count(el) {
    var target = parseFloat(el.getAttribute('data-count')) || 0;
    var prefix = el.getAttribute('data-prefix');
    if (prefix === null) prefix = el.closest('.kit-prices') ? '£' : '';
    if (still) { el.textContent = fmt(target, prefix); return; }
    var start = null, dur = 1300;
    function step(t) {
      if (!start) start = t;
      var p = Math.min(1, (t - start) / dur), eased = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt(target * eased, prefix);
      if (p < 1) requestAnimationFrame(step);
    }
    el.textContent = fmt(0, prefix);
    requestAnimationFrame(step);
  }
  function play(el) {
    el.classList.add('psp-play');
    el.querySelectorAll('[data-count]').forEach(count);
  }

  var targets = document.querySelectorAll('.psp-fx, .psp-counter, .psp-connect');
  if (!('IntersectionObserver' in window) || still) {
    targets.forEach(play);
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { play(e.target); io.unobserve(e.target); } });
    }, { threshold: 0.35 });
    targets.forEach(function (t) { io.observe(t); });
  }

  // Photo switch on the home page teaser
  document.querySelectorAll('[data-psp-photos]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var on = btn.getAttribute('aria-checked') !== 'true';
      btn.setAttribute('aria-checked', on ? 'true' : 'false');
      var box = btn.closest('.psp-teaser');
      box.classList.toggle('psp-photos-on', on);
      btn.querySelector('.psp-switch__text').textContent = on ? 'Hide photos' : 'Show photos';
    });
  });

  // Before and after slider
  document.querySelectorAll('[data-psp-ba]').forEach(function (ba) {
    var range = ba.querySelector('.psp-ba__range'), frame = ba.querySelector('.psp-ba__frame');
    function set() { frame.style.setProperty('--pos', range.value + '%'); }
    range.addEventListener('input', function () { ba.classList.add('psp-touched'); set(); });
    set();
  });

  // Soft spotlight that follows the mouse across navy sections (mouse only)
  if (!still && window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('.psp-navy').forEach(function (sec) {
      sec.classList.add('psp-spot');
      sec.addEventListener('pointermove', function (ev) {
        var r = sec.getBoundingClientRect();
        sec.style.setProperty('--mx', (ev.clientX - r.left) + 'px');
        sec.style.setProperty('--my', (ev.clientY - r.top) + 'px');
        sec.classList.add('psp-spot--on');
      });
      sec.addEventListener('pointerleave', function () { sec.classList.remove('psp-spot--on'); });
    });
  }
})();

/* Dashboard gallery: click a screen to see it full size.
   Without JavaScript the link simply opens the image. */
(function () {
  var links = document.querySelectorAll('[data-psp-zoom]');
  if (!links.length || typeof HTMLDialogElement !== 'function') return;
  var dlg = document.createElement('dialog');
  dlg.className = 'psp-zoom';
  dlg.innerHTML = '<div class="psp-zoom__bar"><span class="psp-zoom__title"></span>' +
    '<button type="button" class="psp-zoom__close">Close</button></div>' +
    '<div class="psp-zoom__frame"><img alt=""></div>';
  document.body.appendChild(dlg);
  var img = dlg.querySelector('img'), title = dlg.querySelector('.psp-zoom__title');
  dlg.querySelector('.psp-zoom__close').addEventListener('click', function () { dlg.close(); });
  dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
  Array.prototype.forEach.call(links, function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      img.src = a.getAttribute('href');
      img.alt = 'Dashboard screen: ' + a.getAttribute('data-caption');
      title.textContent = a.getAttribute('data-caption');
      dlg.querySelector('.psp-zoom__frame').scrollTop = 0;
      dlg.showModal();
    });
  });
})();

/* Where did this visitor first come from? ("first touch")
   On the first page of a visit, note the ad tags (?utm_source=linkedin etc.), the site
   that sent them and whether an ad click ID was present (only which network, never the ID).
   Kept in sessionStorage, which empties when the tab closes; only sent to us if they send
   an enquiry, as hidden fields. Skipped when the browser asks not to be tracked. */
(function () {
  var KEY = 'psp_first_touch';
  var gpc = navigator.globalPrivacyControl === true || navigator.doNotTrack === '1' || window.doNotTrack === '1';
  var store; try { store = window.sessionStorage; } catch (e) { store = null; }
  if (gpc || !store) return;

  var ft = null;
  try { ft = JSON.parse(store.getItem(KEY) || 'null'); } catch (e) { ft = null; }
  if (!ft) {
    var q = new URLSearchParams(location.search), ref = '';
    try {
      if (document.referrer && new URL(document.referrer).host !== location.host) ref = document.referrer.split('#')[0].slice(0, 300);
    } catch (e) {}
    var click = q.has('gclid') || q.has('gbraid') || q.has('wbraid') ? 'google'
      : q.has('fbclid') ? 'meta' : q.has('msclkid') ? 'microsoft'
      : q.has('li_fat_id') ? 'linkedin' : q.has('ttclid') ? 'tiktok' : '';
    var get = function (k) { return (q.get(k) || '').slice(0, 120); };
    ft = {
      source: get('utm_source'), medium: get('utm_medium'), campaign: get('utm_campaign'),
      term: get('utm_term'), content: get('utm_content'), referrer: ref,
      landing_page: location.pathname.slice(0, 300), first_seen_at: new Date().toISOString(), ad_click: click
    };
    try { store.setItem(KEY, JSON.stringify(ft)); } catch (e) {}
  }
  Array.prototype.forEach.call(document.querySelectorAll('[data-psp-ft]'), function (box) {
    Object.keys(ft).forEach(function (k) {
      var input = box.querySelector('input[name="ft_' + k + '"]');
      if (input) input.value = ft[k] || '';
    });
  });
})();

/* Drop-down menus: nudge each panel onto whole screen pixels, so the icons and
   words inside are drawn crisply (a panel that starts half a pixel across makes
   thin lines look as if pixels are missing). Mr Smith, 5 Dec 2026. */
(function () {
  var panels = document.querySelectorAll('.psp-mega');
  if (!panels.length) return;
  function snap() {
    var wide = window.matchMedia('(min-width: 961px)').matches;
    panels.forEach(function (el) {
      el.style.marginLeft = ''; el.style.marginTop = '';
      if (!wide) return;
      var cs = getComputedStyle(el);
      var ml = parseFloat(cs.marginLeft) || 0, mt = parseFloat(cs.marginTop) || 0;
      var r = el.getBoundingClientRect();
      var dx = Math.round(r.left) - r.left, dy = Math.round(r.top) - r.top;
      if (dx) el.style.marginLeft = (ml + dx) + 'px';
      if (dy) el.style.marginTop = (mt + dy) + 'px';
    });
  }
  snap();
  window.addEventListener('load', snap);
  window.addEventListener('resize', snap);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(snap);
  document.querySelectorAll('.kit-nav__item').forEach(function (li) {
    li.addEventListener('pointerenter', snap);
    li.addEventListener('focusin', snap);
  });
})();

/* Phones and tablets have no mouse to "point at" a box, so the circuit board
   never lit up there (Mr Smith, 6 Dec 2026). On touch screens, each box lights
   up while it sits in the middle part of the screen as you scroll. */
(function () {
  if (!window.matchMedia || !window.matchMedia('(hover: none)').matches || !('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) { en.target.classList.toggle('psp-lit', en.isIntersecting); });
  }, { rootMargin: '-25% 0px -25% 0px' });
  setTimeout(function () {
    document.querySelectorAll('.psp-charged').forEach(function (el) { io.observe(el); });
  }, 0);
})();
