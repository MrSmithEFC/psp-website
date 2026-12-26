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
      else { el.style.minWidth = ''; el.style.textAlign = ''; }
    }
    // Keep the finished number's space while counting, so the lines around it never re-wrap and jolt the page
    if (el.classList.contains('kit-price__amount')) {
      el.style.minWidth = Math.ceil(el.getBoundingClientRect().width) + 'px';
      el.style.textAlign = 'right';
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

/* "Find your business" box on the Websites page (includes/business-finder.php).
   Matches what you type against keywords for each of the 25 categories (the same
   scoring as includes/business-search.php) and shows the best as buttons.
   No exact match: the nearest 2-3, plus "Book a free call". Pressing a button
   scrolls to that category and lights it up. */
(function () {
  var form = document.querySelector('.psp-finder');
  if (!form) return;
  var data; try { data = JSON.parse(form.getAttribute('data-finder')); } catch (e) { return; }
  var input = form.querySelector('.psp-finder__input');
  var out = form.querySelector('.psp-finder__results');
  var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function norm(s) {
    s = s.toLowerCase().replace(/&/g, ' and ').replace(/'/g, '');
    if (s.normalize) s = s.normalize('NFD').replace(/[̀-ͯ]/g, '');
    s = s.replace(/[^a-z0-9]+/g, ' ').trim();
    return s.split(' ').map(function (w) { return (w.length > 3 && /s$/.test(w) && !/ss$/.test(w)) ? w.slice(0, -1) : w; }).join(' ');
  }
  function lev(a, b) {
    var m = a.length, n = b.length, prev = [], cur, i, j;
    for (j = 0; j <= n; j++) prev[j] = j;
    for (i = 1; i <= m; i++) {
      cur = [i];
      for (j = 1; j <= n; j++) cur[j] = Math.min(prev[j] + 1, cur[j - 1] + 1, prev[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
      prev = cur;
    }
    return prev[n];
  }
  function sim(a, b) { var max = Math.max(a.length, b.length); return max ? 1 - lev(a, b) / max : 0; }
  function score(q, kw) {
    if (q === kw) return 100;
    var words = kw.split(' '), i, j, best;
    if (words.indexOf(q) !== -1) return 92;
    if (q.length >= 2 && kw.indexOf(q) === 0) return 85;
    for (i = 0; i < words.length; i++) if (q.length >= 3 && words[i].indexOf(q) === 0) return 80;
    if ((' ' + q + ' ').indexOf(' ' + kw + ' ') !== -1) return 60 + 30 * kw.length / q.length;
    best = sim(q, kw);
    for (i = 0; i < words.length; i++) best = Math.max(best, sim(q, words[i]));
    var qw = q.split(' ');
    for (j = 0; j < qw.length; j++) if (qw[j].length >= 3) for (i = 0; i < words.length; i++) best = Math.max(best, sim(qw[j], words[i]) - 0.05);
    return best >= 0.7 ? 30 + best * 30 : 0;
  }
  data.forEach(function (c) { c.nk = c.k.map(norm); });
  function matches(typed) {
    var q = norm(typed), list = [];
    if (q.length < 2) return [];
    data.forEach(function (c, i) {
      var best = 0;
      for (var k = 0; k < c.nk.length && best < 100; k++) best = Math.max(best, score(q, c.nk[k]));
      if (best > 0) list.push({ c: c, i: i, s: best });
    });
    list.sort(function (a, b) { return b.s - a.s || a.i - b.i; });
    return list.slice(0, 3);
  }
  function el(tag, cls, text) { var x = document.createElement(tag); if (cls) x.className = cls; if (text) x.textContent = text; return x; }
  function go(n) {
    var card = document.getElementById('cat-' + n);
    if (!card) return;
    document.querySelectorAll('.psp-example--found').forEach(function (x) { x.classList.remove('psp-example--found'); });
    card.classList.add('psp-in');
    card.scrollIntoView({ behavior: calm ? 'auto' : 'smooth', block: 'center' });
    card.classList.add('psp-example--found');
    card.focus({ preventScroll: true });
    if (history.replaceState) history.replaceState(null, '', '#cat-' + n);
  }
  function show() {
    var typed = input.value.trim();
    out.innerHTML = '';
    if (norm(typed).length < 2) return;
    var hits = matches(typed);
    var top = hits.length ? hits[0].s : 0;
    var good = hits.filter(function (h) { return h.s >= 70 && h.s >= top - 5; });
    var list = good.length ? good : hits;
    if (list.length) {
      out.appendChild(el('p', 'psp-finder__title', good.length ? (good.length > 1 ? 'Best matches' : 'Best match') : 'No exact match. Nearest matches:'));
      var box = el('div', 'psp-finder__buttons');
      list.forEach(function (h) {
        var a = el('a', 'kit-btn psp-finder__hit');
        a.href = '#cat-' + h.c.n;
        a.appendChild(el('span', 'psp-finder__num', h.c.n));
        a.appendChild(document.createTextNode(' ' + h.c.t));
        box.appendChild(a);
      });
      out.appendChild(box);
    } else {
      out.appendChild(el('p', 'psp-finder__title', 'We build for many more businesses than these.'));
    }
    var call = el('p', 'psp-finder__call', good.length ? 'Not quite right? ' : 'Not sure which fits? ');
    var btn = el('a', 'kit-btn kit-btn--outline-on-dark kit-btn--small', 'Book a free call');
    btn.href = '/contact';
    call.appendChild(btn);
    out.appendChild(call);
  }
  var t;
  input.addEventListener('input', function () { clearTimeout(t); t = setTimeout(show, 120); });
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var hits = matches(input.value.trim());
    show();
    if (hits.length && hits[0].s >= 70) go(hits[0].c.n);
  });
  out.addEventListener('click', function (e) {
    var a = e.target.closest('.psp-finder__hit');
    if (!a) return;
    e.preventDefault();
    go(a.getAttribute('href').slice(5));
  });
  // Arrived with a search already done (JavaScript was off when sent, or a shared link)
  var first = out.querySelector('.psp-finder__hit');
  if (first && document.querySelector('.psp-example--found')) setTimeout(function () { go(first.getAttribute('href').slice(5)); }, 300);
})();
/* "What do you do?" box on the forms (Mr Smith 16 Dec 2026). The visitor starts typing their job and picks it from
   the list (loaded from /job-list the first time they click into the box). Typo-friendly: the same scoring as the
   dashboard's job search. Not on the list? They just keep their own words. Up/down arrows and Enter work too. */
(function () {
  var inputs = document.querySelectorAll('input[data-jobpick]');
  if (!inputs.length) return;
  var data = null, loading = null;
  function load(url) {
    if (data || loading) return loading;
    loading = fetch(url, { headers: { Accept: 'application/json' } }).then(function (r) { return r.json(); })
      .then(function (d) { data = d && d.list ? d : { list: [], cats: {} }; })
      .catch(function () { data = { list: [], cats: {} }; });
    return loading;
  }
  function key(s) { return String(s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/&/g, 'and').replace(/[^a-z0-9]/g, ''); }
  function dist(a, b) {
    var n = a.length, m = b.length, r = [], i, j;
    for (i = 0; i <= n; i++) r[i] = [i];
    for (j = 0; j <= m; j++) r[0][j] = j;
    for (i = 1; i <= n; i++) for (j = 1; j <= m; j++) {
      var c = a[i - 1] === b[j - 1] ? 0 : 1;
      r[i][j] = Math.min(r[i - 1][j] + 1, r[i][j - 1] + 1, r[i - 1][j - 1] + c);
      if (i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) r[i][j] = Math.min(r[i][j], r[i - 2][j - 2] + 1);
    }
    return r[n][m];
  }
  function score(q, w) {
    if (!w) return 0;
    if (q === w) return 100;
    if (w.indexOf(q) === 0) return 90;
    if (q.length >= 3 && w.indexOf(q) >= 0) return 80;
    if (w.length >= 4 && q.indexOf(w) >= 0) return 75;
    var allow = q.length <= 4 ? 1 : (q.length <= 8 ? 2 : 3);
    var dd = Math.min(dist(q, w), w.length > q.length ? dist(q, w.slice(0, q.length)) : 99);
    return (dd <= allow && q.length >= 3) ? 70 - dd * 5 : 0;
  }
  function find(raw) {
    var q = key(raw), hits = [];
    if (!data || q.length < 2) return hits;
    data.list.forEach(function (j) {
      var best = 0;
      j.w.forEach(function (w) { best = Math.max(best, score(q, w)); });
      if (best) hits.push({ j: j, s: best });
    });
    hits.sort(function (a, b) { return b.s - a.s || a.j.n.length - b.j.n.length || (a.j.n < b.j.n ? -1 : 1); });
    if (hits.length && hits[0].s >= 90) hits = hits.filter(function (h) { return h.s >= 70; });
    return hits.slice(0, 7);
  }
  inputs.forEach(function (input, n) {
    var box = document.createElement('div');
    box.className = 'psp-jobpick__list'; box.id = 'psp-jobpick-' + n; box.setAttribute('role', 'listbox'); box.hidden = true;
    var note = document.createElement('p');
    note.className = 'kit-field__hint psp-jobpick__note'; note.setAttribute('aria-live', 'polite');
    input.setAttribute('role', 'combobox'); input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-controls', box.id); input.setAttribute('aria-expanded', 'false');
    input.insertAdjacentElement('afterend', box);
    box.insertAdjacentElement('afterend', note);
    var hits = [], at = -1;
    function close() { box.hidden = true; input.setAttribute('aria-expanded', 'false'); at = -1; }
    function pick(j) { input.value = j.n; close(); note.textContent = 'Thanks, that helps us suggest the right tools for you.'; input.dispatchEvent(new CustomEvent('psp:job', { bubbles: true, detail: { name: j.n, cat: j.c } })); }
    function mark() {
      var items = box.querySelectorAll('.psp-jobpick__item');
      items.forEach(function (b, i) { b.classList.toggle('is-on', i === at); b.setAttribute('aria-selected', i === at ? 'true' : 'false'); });
    }
    function show() {
      var raw = input.value.trim();
      box.innerHTML = ''; note.textContent = '';
      if (raw.length < 2) { close(); return; }
      if (!data) { load(input.getAttribute('data-jobpick')).then(show); return; }
      hits = find(raw); at = -1;
      if (!hits.length) { close(); note.textContent = 'Not on our list? That\'s fine, keep your own words.'; return; }
      hits.forEach(function (h) {
        var b = document.createElement('button');
        b.type = 'button'; b.className = 'psp-jobpick__item'; b.setAttribute('role', 'option');
        b.textContent = h.j.n;
        b.addEventListener('mousedown', function (ev) { ev.preventDefault(); });
        b.addEventListener('click', function () { pick(h.j); input.focus(); });
        box.appendChild(b);
      });
      box.hidden = false; input.setAttribute('aria-expanded', 'true');
    }
    input.addEventListener('focus', function () { load(input.getAttribute('data-jobpick')); });
    input.addEventListener('input', show);
    input.addEventListener('keydown', function (ev) {
      if (box.hidden) return;
      if (ev.key === 'ArrowDown') { ev.preventDefault(); at = Math.min(at + 1, hits.length - 1); mark(); }
      else if (ev.key === 'ArrowUp') { ev.preventDefault(); at = Math.max(at - 1, 0); mark(); }
      else if (ev.key === 'Enter') { ev.preventDefault(); pick(hits[Math.max(at, 0)].j); }
      else if (ev.key === 'Escape') close();
    });
    input.addEventListener('blur', function () { setTimeout(close, 150); });
  });
})();

/* Amber & Silk example on the home page: "The Curl Edit" magazine.
   Copied from Mr Smith's own amberandsilkhair.com (main.js section 6, A&S report
   17 Dec 2026) so it turns, times and behaves exactly the same. PSP changes only:
   no <head> safety timer (the plain grid shows until this starts), the photo viewer
   is a small copy of hers built into this block, and it looks for its own viewer. */
/* ---- 6. "The Curl Edit" — magazine page-turning gallery -------------------
   Shows the "My work" photos as a magazine: it opens from its cover, then the
   right-hand page turns every few seconds (setting 'curl_edit_interval').
   - Only runs while the magazine is on screen and the tab is visible.
   - Pauses while the mouse is over it, while a photo is open, or when the
     visitor presses pause or turns a page themselves (until they press play).
   - Phones / small screens: one page at a time. Swipe to turn.
   - "Reduce motion" setting: no turning or autoplay — the arrows crossfade.
   - Clicking a page photo (or "View all photos") opens the photo viewer.  */
(function () {
  'use strict';

  var root = document.querySelector('[data-curl-edit]');
  if (!root) return;

  var data;
  try { data = JSON.parse(root.querySelector('[data-ce-data]').textContent); } catch (err) { data = null; }
  if (!data || !data.pages || !data.pages.length) {
    return;   // the plain grid stays
    return;
  }
  document.documentElement.classList.add('js-mag');   // show the magazine, hide the plain grid

  var book      = root.querySelector('.curl-edit__book');
  var stage     = root.querySelector('.curl-edit__stage');
  var slotL     = root.querySelector('.ce-slot--left');
  var slotR     = root.querySelector('.ce-slot--right');
  var status    = root.querySelector('[data-ce-status]');
  var toggleBtn = root.querySelector('[data-ce="toggle"]');

  var pages = data.pages;
  var N = pages.length;
  var INTERVAL   = data.interval || 3000;  // between page turns
  var FLIP       = 900;                    // one page turn (matches --flip-ms)
  var OPEN       = 1000;                   // cover opening / closing
  var FIRST_WAIT = 1200;                   // after first coming into view
  var LOOP_PAUSE = 2000;                   // on the cover before starting again

  var smallScreen = window.matchMedia('(max-width: 820px)');
  var lessMotion  = window.matchMedia('(prefers-reduced-motion: reduce)');
  var single = smallScreen.matches;
  var calm   = lessMotion.matches;

  var pos = -1;          // -1 = closed (cover); else spread number (or page number in single view)
  var busy = false;      // a page is turning
  var timer = null;
  var hasOpened = false;
  var state = { userPaused: false, hover: false, visible: false };

  /* -- building pages ------------------------------------------------------ */
  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text !== undefined && text !== null) e.textContent = text;
    return e;
  }
  function picture(src) {
    var pic = document.createElement('picture');
    if (src.webp) {
      var s = document.createElement('source');
      s.type = 'image/webp';
      s.srcset = src.webp;
      pic.appendChild(s);
    }
    var img = document.createElement('img');
    img.src = src.jpg;
    img.alt = '';
    img.decoding = 'async';
    pic.appendChild(img);
    return pic;
  }
  function makePage(i, side) {
    var page = el('div', 'ce-page ce-page--' + side);
    if (i >= N) {                                   // odd number of photos: closing page
      page.classList.add('ce-page--end');
      page.appendChild(el('p', 'ce-end__text', data.endPage || ''));
      return page;
    }
    var p = pages[i];
    page.appendChild(el('span', 'ce-page__header', data.header));
    var btn = el('button', 'ce-page__photo');
    btn.type = 'button';
    btn.setAttribute('data-photo', String(i));
    btn.setAttribute('aria-label', 'Open photo ' + (i + 1) + ' of ' + N + ': ' + p.caption);
    btn.appendChild(picture(p));
    page.appendChild(btn);
    var foot = el('div', 'ce-page__foot');
    foot.appendChild(el('p', 'ce-page__caption', p.caption));
    foot.appendChild(el('span', 'ce-page__num', String(i + 1)));
    page.appendChild(foot);
    return page;
  }
  function makeCover() {
    var c = data.cover;
    var cover = el('div', 'ce-cover');
    cover.appendChild(picture(c));
    var t = el('div', 'ce-cover__text');
    if (c.issue)  t.appendChild(el('span', 'ce-cover__issue', c.issue));
    t.appendChild(el('p', 'ce-cover__masthead', c.masthead));
    if (c.byline) t.appendChild(el('span', 'ce-cover__byline', c.byline));
    if (c.line)   t.appendChild(el('p', 'ce-cover__line', c.line));
    cover.appendChild(t);
    return cover;
  }
  function paperBack() { return el('div', 'ce-page ce-page--left'); }   // plain back of a page

  function fill(slot, node) {
    while (slot.firstChild) slot.removeChild(slot.firstChild);
    if (node) { slot.appendChild(node); slot.classList.remove('is-empty'); }
    else slot.classList.add('is-empty');
  }
  function takeFrom(face) { return face.removeChild(face.firstChild); }  // reuse a page (no reload/flash)

  function maxPos() { return single ? N - 1 : Math.ceil(N / 2) - 1; }

  /* Draw the resting state for the current position. */
  function render() {
    book.classList.toggle('is-closed', pos === -1);
    if (single) {
      fill(slotL, null);
      fill(slotR, pos === -1 ? makeCover() : makePage(pos, 'right'));
    } else if (pos === -1) {
      fill(slotL, null);
      fill(slotR, makeCover());
    } else {
      fill(slotL, makePage(2 * pos, 'left'));
      fill(slotR, makePage(2 * pos + 1, 'right'));
    }
    preload();
  }

  /* Load only the next two photos ahead of time; the rest load when reached. */
  function preload() {
    var next = single ? [pos + 1, pos + 2] : [2 * pos + 2, 2 * pos + 3];
    next.forEach(function (i) {
      if (i >= 0 && i < N) { var img = new Image(); img.src = pages[i].webp || pages[i].jpg; }
    });
  }

  /* -- turning pages ----------------------------------------------------------- */
  function wait(ms) { return new Promise(function (resolve) { window.setTimeout(resolve, ms); }); }

  function makeLeaf(side, front, back) {
    var leaf = el('div', 'ce-leaf ce-leaf--' + side);
    var f = el('div', 'ce-face ce-face--front');
    var b = el('div', 'ce-face ce-face--back');
    if (front) f.appendChild(front);
    if (back)  b.appendChild(back);
    f.appendChild(el('span', 'ce-shade'));
    b.appendChild(el('span', 'ce-shade'));
    leaf.appendChild(f);
    leaf.appendChild(b);
    return leaf;
  }
  function turn(leaf, animation, ms) {
    leaf.style.setProperty('--turn-ms', ms + 'ms');
    book.appendChild(leaf);
    void leaf.offsetWidth;                       // start from the resting position
    leaf.classList.add('is-turning', animation);
    return wait(ms + 40);
  }
  function crossfade(to) {                       // reduced motion: no turning
    book.classList.add('is-fading');
    return wait(300).then(function () {
      pos = to;
      render();
      book.classList.remove('is-fading');
      return wait(300);
    }).then(function () { busy = false; });
  }

  function forward() {
    if (busy) return Promise.resolve();
    if (pos >= maxPos()) return close();         // after the last page: back to the cover
    busy = true;
    var from = pos, to = pos + 1, leaf;
    if (calm) return crossfade(to);

    if (single) {
      leaf = makeLeaf('right', from === -1 ? makeCover() : makePage(from, 'right'), paperBack());
      fill(slotR, makePage(to, 'right'));       // the next page waits underneath
      book.classList.remove('is-closed');
      return turn(leaf, 'ce-turn-out', from === -1 ? OPEN : FLIP).then(function () {
        leaf.remove(); pos = to; busy = false; preload();
      });
    }
    if (from === -1) {                           // the cover opens
      leaf = makeLeaf('right', makeCover(), makePage(0, 'left'));
      fill(slotL, null);
      fill(slotR, makePage(1, 'right'));
      book.classList.remove('is-closed');        // slides to the centre as it opens
    } else {                                     // the right page turns over to the left
      leaf = makeLeaf('right', makePage(2 * from + 1, 'right'), makePage(2 * to, 'left'));
      fill(slotR, makePage(2 * to + 1, 'right'));
    }
    return turn(leaf, 'ce-turn-fwd', from === -1 ? OPEN : FLIP).then(function () {
      fill(slotL, takeFrom(leaf.querySelector('.ce-face--back')));
      leaf.remove(); pos = to; busy = false; preload();
    });
  }

  function backward() {
    if (busy || pos === -1) return Promise.resolve();
    if (pos === 0) return close();
    busy = true;
    var from = pos, to = pos - 1, leaf;
    if (calm) return crossfade(to);

    if (single) {                                // the previous page swings back in
      leaf = makeLeaf('right', makePage(to, 'right'), paperBack());
      return turn(leaf, 'ce-turn-in', FLIP).then(function () {
        fill(slotR, takeFrom(leaf.querySelector('.ce-face--front')));
        leaf.remove(); pos = to; busy = false; preload();
      });
    }
    leaf = makeLeaf('left', makePage(2 * from, 'left'), makePage(2 * to + 1, 'right'));
    fill(slotL, makePage(2 * to, 'left'));
    return turn(leaf, 'ce-turn-back', FLIP).then(function () {
      fill(slotR, takeFrom(leaf.querySelector('.ce-face--back')));
      leaf.remove(); pos = to; busy = false; preload();
    });
  }

  function close() {                             // straight back to the cover
    if (busy || pos === -1) return Promise.resolve();
    busy = true;
    var leaf;
    if (calm) return crossfade(-1);

    if (single) {
      leaf = makeLeaf('right', makeCover(), paperBack());
      return turn(leaf, 'ce-turn-in', OPEN).then(function () {
        fill(slotR, takeFrom(leaf.querySelector('.ce-face--front')));
        leaf.remove(); pos = -1; book.classList.add('is-closed'); busy = false;
      });
    }
    leaf = makeLeaf('left', makePage(2 * pos, 'left'), makeCover());
    fill(slotL, null);
    book.classList.add('is-closed');             // slides back as it closes
    return turn(leaf, 'ce-turn-back', OPEN).then(function () {
      fill(slotR, takeFrom(leaf.querySelector('.ce-face--back')));
      leaf.remove(); pos = -1; busy = false; preload();
    });
  }


  /* -- the photo viewer (a copy of her section 3 "Gallery lightbox", reading the
     magazine's own page list instead of a grid of links) ----------------------- */
  var viewer = (function () {
    var box = root.parentNode.querySelector('.ce-lightbox');
    if (!box || typeof box.showModal !== 'function') return null;
    var img = box.querySelector('.ce-lightbox__img'), caption = box.querySelector('.ce-lightbox__caption');
    var current = 0, opener = null;
    function show(index) {
      current = (index + N) % N;
      img.src = pages[current].jpg;
      img.alt = pages[current].alt;
      caption.textContent = pages[current].caption + '  \u00b7  ' + (current + 1) + ' of ' + N;
    }
    function open(index, trigger) {
      opener = trigger || null;
      show(index);
      box.showModal();
      document.documentElement.style.overflow = 'hidden';
      box.querySelector('.ce-lightbox__close').focus();
    }
    function close() { if (box.open) box.close(); }
    box.addEventListener('close', function () {
      document.documentElement.style.overflow = '';
      img.src = '';
      if (opener) opener.focus();
    });
    box.querySelector('.ce-lightbox__close').addEventListener('click', close);
    box.querySelector('.ce-lightbox__prev').addEventListener('click', function () { show(current - 1); });
    box.querySelector('.ce-lightbox__next').addEventListener('click', function () { show(current + 1); });
    box.addEventListener('click', function (event) {
      if (event.target === box || event.target.classList.contains('ce-lightbox__frame')) close();
    });
    box.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft')  { event.preventDefault(); show(current - 1); }
      if (event.key === 'ArrowRight') { event.preventDefault(); show(current + 1); }
    });
    var sx = null;
    box.addEventListener('touchstart', function (event) { sx = event.touches[0].clientX; }, { passive: true });
    box.addEventListener('touchend', function (event) {
      if (sx === null) return;
      var dx = event.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 50) show(current + (dx < 0 ? 1 : -1));
      sx = null;
    });
    return { open: open };
  })();

  /* -- autoplay ------------------------------------------------------------------- */
  function lightboxOpen() {
    var lb = root.parentNode.querySelector('.ce-lightbox');
    return !!(lb && lb.open);
  }
  function canPlay() {
    return !calm && !state.userPaused && !state.hover && state.visible && !document.hidden && !lightboxOpen();
  }
  function schedule() {
    window.clearTimeout(timer);
    timer = null;
    if (!canPlay()) return;
    var delay = pos === -1 ? (hasOpened ? LOOP_PAUSE : FIRST_WAIT) : INTERVAL;
    timer = window.setTimeout(function () {
      if (!canPlay() || busy) { schedule(); return; }
      var wasClosed = pos === -1;
      forward().then(function () {
        if (wasClosed) hasOpened = true;
        schedule();
      });
    }, delay);
  }

  /* -- controls ---------------------------------------------------------------------- */
  function describe() {
    if (pos === -1) return 'Cover: ' + data.cover.masthead;
    if (single) return 'Photo ' + (pos + 1) + ' of ' + N;
    var a = 2 * pos + 1, b = Math.min(2 * pos + 2, N);
    return 'Photos ' + a + (b > a ? '–' + b : '') + ' of ' + N;
  }
  function setPaused(paused) {
    state.userPaused = paused;
    toggleBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
    toggleBtn.setAttribute('aria-label', paused ? 'Play the magazine' : 'Pause the magazine');
    status.setAttribute('aria-live', paused ? 'polite' : 'off');   // stay quiet during autoplay
    schedule();
  }
  function manual(step) {
    window.clearTimeout(timer);
    setPaused(true);                              // turning by hand pauses autoplay
    step().then(function () { status.textContent = describe(); });
  }

  root.querySelector('[data-ce="next"]').addEventListener('click', function () { manual(forward); });
  root.querySelector('[data-ce="prev"]').addEventListener('click', function () { manual(backward); });
  toggleBtn.addEventListener('click', function () { setPaused(!state.userPaused); });

  root.addEventListener('keydown', function (event) {
    if (event.key === 'ArrowRight') { event.preventDefault(); manual(forward); }
    if (event.key === 'ArrowLeft')  { event.preventDefault(); manual(backward); }
  });

  // Click a page photo (or "View all photos") to open the photo viewer.
  book.addEventListener('click', function (event) {
    var photo = event.target.closest('.ce-page__photo');
    if (!photo || !viewer || photo.closest('.ce-leaf')) return;
    window.clearTimeout(timer);
    viewer.open(parseInt(photo.getAttribute('data-photo'), 10), photo);
  });
  root.querySelector('[data-ce="all"]').addEventListener('click', function (event) {
    if (!viewer) return;
    window.clearTimeout(timer);
    viewer.open(0, event.currentTarget);
  });
  var lb = root.parentNode.querySelector('.ce-lightbox');
  if (lb) lb.addEventListener('close', schedule);

  // Pause while the mouse is over the magazine (desktop).
  stage.addEventListener('pointerenter', function (event) {
    if (event.pointerType === 'mouse') { state.hover = true; window.clearTimeout(timer); }
  });
  stage.addEventListener('pointerleave', function (event) {
    if (event.pointerType === 'mouse') { state.hover = false; schedule(); }
  });

  // Swipe left/right to turn pages (touch screens).
  var startX = null;
  stage.addEventListener('touchstart', function (event) { startX = event.touches[0].clientX; }, { passive: true });
  stage.addEventListener('touchend', function (event) {
    if (startX === null) return;
    var dx = event.changedTouches[0].clientX - startX;
    startX = null;
    if (Math.abs(dx) > 40) manual(dx < 0 ? forward : backward);
  });

  // Only run while on screen, and while the browser tab is visible.
  var observer = new IntersectionObserver(function (entries) {
    state.visible = entries[entries.length - 1].isIntersecting;
    schedule();
  }, { threshold: 0.35 });
  observer.observe(root);
  document.addEventListener('visibilitychange', schedule);

  // Screen size / motion preference can change while the page is open.
  function applyMode() {
    if (busy) { window.setTimeout(applyMode, 200); return; }
    var nowSingle = smallScreen.matches;
    if (nowSingle !== single) {
      if (pos !== -1) pos = nowSingle ? Math.min(pos * 2, N - 1) : Math.floor(pos / 2);
      single = nowSingle;
      root.classList.toggle('curl-edit--single', single);
      render();
    }
    calm = lessMotion.matches;
    root.classList.toggle('curl-edit--calm', calm);
    toggleBtn.hidden = calm;                      // no autoplay with reduced motion
    schedule();
  }
  [smallScreen, lessMotion].forEach(function (mq) {
    if (mq.addEventListener) mq.addEventListener('change', applyMode);
    else if (mq.addListener) mq.addListener(applyMode);
  });

  root.classList.toggle('curl-edit--single', single);
  root.classList.toggle('curl-edit--calm', calm);
  toggleBtn.hidden = calm;
  render();
})();
