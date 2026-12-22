/* The page-turning magazine. Best for: portfolios, brochures, menus, look books, travel, a family year book.
   On the section: data-masthead, data-issue, data-coverline, data-last (words on the back page), data-seconds="4".
   The first item's photo is the cover. Each item then becomes a page, in one of three layouts so no two spreads look alike. */
Wow.add('magazine', { mount: function (api) {
  var el = api.el, text = api.text, o = api.options, stage = api.stage, items = api.items, mast = o.masthead || api.heading;
  var book = el('div', 'mg-book'), L = el('div', 'mg-half is-l'), R = el('div', 'mg-half is-r'); book.append(L, R); stage.append(book);
  var single = false, cur = 0, leaf = null, folds = [], busy = false, FOLDS = 9;

  function ph(it) { var d = el('div', 'ph'); d.append(api.photo(it)); return d; }
  var pages = [function () { var p = el('div', 'mg-page mg-cover'), t = el('div'); t.append(text('b', '', mast)); if (o.issue) t.append(text('span', '', o.issue)); if (o.coverline) t.append(text('em', '', o.coverline)); p.append(api.photo(items[0]), t); return p; }];
  items.forEach(function (it, i) { pages.push(function () {
    var kind = 'abcabacb'[i % 8], p = el('div', 'mg-page mg-' + kind), run = el('div', 'mg-run'); run.append(text('span', '', mast), text('span', '', String(i + 1)));
    if (kind === 'a') p.append(run, ph(it), text('h3', '', it.title), text('p', '', it.text));
    if (kind === 'b') { var c = el('div', 'cap'); c.append(text('h3', '', it.title), text('p', '', it.text)); p.append(api.photo(it), c); }
    if (kind === 'c') p.append(run, text('h3', '', it.title), text('p', '', it.text), ph(it));
    return p;
  }); });
  if (pages.length % 2 === 0) pages.push(function () { var p = el('div', 'mg-page'); p.style.background = 'var(--w-panel)'; return p; });
  pages.push(function () { var p = el('div', 'mg-page mg-back'); p.append(text('p', '', o.last || 'Thank you for reading')); return p; });

  var last = function () { return single ? pages.length - 1 : pages.length / 2; };
  function page(n, side) { if (n < 0 || n >= pages.length) return null; var p = pages[n](); p.classList.add('is-' + side); return p; }
  function put(half, p) { half.replaceChildren(); if (p) half.append(p); }
  function rest() {
    if (single) { put(R, page(cur, 'r')); book.style.transform = ''; return; }
    put(L, page(cur * 2 - 1, 'l')); put(R, page(cur * 2, 'r')); lean(cur);
  }
  function lean(c) { book.style.transform = single ? '' : 'translateX(' + (c === 0 ? -25 : c === last() ? 25 : 0) + '%)'; }

  /* one sheet, cut into upright strips that each turn a little further: that is what makes it bend */
  function sheet(k) {
    leaf = el('div', 'mg-leaf'); folds = []; var w = book.clientWidth / (single ? 1 : 2), s = w / FOLDS, into = leaf, flat = document.createDocumentFragment();
    var front = single ? page(k, 'r') : page(k * 2, 'r'), back = single ? el('div', 'mg-page') : page(k * 2 + 1, 'l'); void flat;
    for (var i = 0; i < FOLDS; i++) {
      var f = el('div', 'mg-fold'), a = el('div', 'mg-face is-f'), b = el('div', 'mg-face is-b'), pa = front.cloneNode(true), pb = back.cloneNode(true);
      f.style.width = s + 'px'; f.style.left = (i ? s : 0) + 'px'; pa.style.width = pb.style.width = w + 'px'; pa.style.left = -i * s + 'px'; pb.style.left = -(FOLDS - 1 - i) * s + 'px';
      a.append(pa, el('u')); b.append(pb, el('u')); f.append(a, b); into.append(f); into = f; folds.push({ f: f, a: a.lastChild, b: b.lastChild });
    }
    book.append(leaf);
  }
  function bend(t, bias) {                                 // t: 0 lying right, 1 lying left
    var B = Math.min(78 * Math.sin(Math.PI * t), 330 * t, 330 * (1 - t)) * (bias || 1), base = -180 * t - B / 2, sum = base;
    folds.forEach(function (x, i) { var r = i ? B / (FOLDS - 1) : base; if (i) sum += r; x.f.style.transform = 'rotateY(' + r.toFixed(3) + 'deg)'; var up = Math.sin(Math.min(180, Math.max(0, -sum)) * Math.PI / 180); x.a.style.opacity = (up * .34).toFixed(3); x.b.style.opacity = (up * .22).toFixed(3); });
  }
  function under(k) { if (single) put(R, page(k + 1, 'r')); else { put(L, page(k * 2 - 1, 'l')); put(R, page(k * 2 + 2, 'r')); } }
  function glide(from, to, ms, done) { var t0 = 0, now = from; busy = true; function f(t) { if (!book.isConnected) return; if (!t0) t0 = t; var p = Math.min(1, (t - t0) / ms), e = p < .5 ? 2 * p * p : 1 - Math.pow(-2 * p + 2, 2) / 2; now = from + (to - from) * e; bend(now); if (p < 1) requestAnimationFrame(f); else done(); } requestAnimationFrame(f); }
  function settle(to) { cur = to; rest(); if (leaf) leaf.remove(); leaf = null; busy = false; count.textContent = label(); }
  function go(by) {
    var to = cur + by; if (busy) return; if (to > last()) to = 0; if (to < 0) return;
    if (api.calm || Math.abs(to - cur) > 1) { book.classList.add('is-fade'); setTimeout(function () { settle(to); book.classList.remove('is-fade'); }, api.calm ? 200 : 0); return; }
    var k = by > 0 ? cur : to; sheet(k); bend(by > 0 ? 0 : 1); under(k); lean(to); glide(by > 0 ? 0 : 1, by > 0 ? 1 : 0, 950, function () { settle(to); });
  }
  function label() { return cur === 0 ? 'Cover' : cur === last() ? 'Back page' : single ? cur + ' of ' + (pages.length - 2) : (cur * 2 - 1) + ' and ' + cur * 2 + ' of ' + (pages.length - 2); }

  var auto = api.every((+o.seconds || 4) * 1000, function () { go(1); });
  function mine(by) { if (auto.on) toggle(); go(by); }
  api.drag(book, {
    start: function (s) { if (busy) return false; var r = book.getBoundingClientRect(); s.w = r.width / (single ? 1 : 2); s.right = s.x0 - r.left > r.width / 2; },
    move: function (s) {
      if (api.calm) return;
      if (s.dir === undefined) { s.dir = s.dx < 0 ? 1 : -1; var to = cur + s.dir; if (to < 0 || to > last()) { s.dir = 0; return; } if (auto.on) toggle(); s.k = s.dir > 0 ? cur : to; busy = true; sheet(s.k); under(s.k); lean(to); }
      if (!s.dir) return; s.p = api.clamp(s.dir > 0 ? -s.dx / (s.w * 1.7) : 1 - s.dx / (s.w * 1.7), .001, .999); bend(s.p);
    },
    end: function (s) {
      if (!s.moved) { if (!busy) mine(single || s.right ? 1 : -1); return; }
      if (api.calm) { mine(s.dx < 0 ? 1 : -1); return; } if (!s.dir) return;
      var fwd = Math.abs(s.vx) > .35 ? s.vx < 0 : s.p > .4 + (s.dir < 0 ? .2 : 0), end = fwd ? 1 : 0, to = fwd ? s.k + 1 : s.k; lean(to); glide(s.p, end, 260 + 500 * Math.abs(end - s.p), function () { settle(to); });
    }
  });
  api.button('Back a page', function () { mine(-1); }, { icon: 'prev' });
  var t = api.button('Pause', toggle, { icon: 'pause' }); function toggle() { auto.on ? auto.stop() : auto.start(); face(); }
  function face() { t.innerHTML = api.icons[auto.on ? 'pause' : 'play']; t.setAttribute('aria-label', auto.on ? 'Pause' : 'Play'); }
  api.button('Turn the page', function () { mine(1); }, { icon: 'next' });
  var count = text('span', 'wow-count', ''); api.bar.append(count); face();
  api.size(stage, function (w) { var s = w < 700; if (s !== single || !R.firstChild) { single = s; stage.classList.toggle('mg-single', s); if (leaf) { leaf.remove(); leaf = null; } cur = 0; busy = false; rest(); count.textContent = label(); } });
} });
