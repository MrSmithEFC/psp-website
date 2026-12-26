/* The shop window. Best for: homes for sale, cars, holiday lets, art.
   On each <article>: data-price, data-tag ("New", "Sold"), data-facts ("3 bedrooms|Garden|Parking"), data-short ("3 bed cottage").
   The first photo is the main one, the next three hang beside it.
   On the section: data-shop (name over the window), data-tagline, data-badge (small mark on each card), data-light="day|evening|auto". */
Wow.add('window', { mount: function (api) {
  var el = api.el, text = api.text, items = api.items, opt = api.options, stage = api.stage;
  var shop = el('div', 'sw-shop'), fascia = el('div', 'sw-fascia');
  fascia.append(text('b', '', opt.shop || api.heading)); if (opt.tagline) fascia.append(text('span', '', opt.tagline));
  fascia.append(el('div', 'sw-lamps', '<i></i><i></i><i></i>'));
  var glass = el('div', 'sw-glass'), wrap = el('div', 'sw-cards');
  var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg'); svg.setAttribute('class', 'sw-lines');
  glass.append(svg, wrap, el('div', 'sw-shine')); shop.append(fascia, glass, el('div', 'sw-sill')); stage.append(shop, el('div', 'sw-street'));

  var cards = items.map(function (it, i) {
    var b = el('button', 'sw-card'); b.type = 'button';
    b.setAttribute('aria-label', [it.title, it.data.price, it.data.short, it.data.tag].filter(Boolean).join(', ') + '. See details');
    var h = el('span', 'sw-holder', '<i></i><i></i><i></i><i></i>'), p = el('span', 'sw-paper'), pics = el('span', 'sw-pics');
    var set = it.imgs.slice(0, 4); if (set.length < 4) { set = set.slice(0, 1); pics.classList.add('is-one'); }
    set.forEach(function (m) { pics.append(api.photo({ img: m.src })); });
    var w = el('span', 'sw-words'); w.append(text('b', '', it.data.price || it.title), text('span', '', it.data.price ? it.title : it.data.short || ''));
    if (it.data.price && it.data.short) w.append(text('span', '', it.data.short));
    if (opt.badge) w.append(text('em', '', opt.badge));
    p.append(pics, w); if (it.data.tag) p.append(text('span', 'sw-tag', it.data.tag)); h.append(p); b.append(h); wrap.append(b);
    b.addEventListener('click', function () { open(i); });
    return { b: b, x: 0, y: 0, d: 0, v: 0, r: 0, rv: 0 };
  });

  /* hang them in columns, each on two steel cables from the ceiling to the sill */
  var cols = 4, W = 260, H = 200, lines = [], tall = 0;
  function hang() {
    var full = glass.clientWidth; if (!full) return;
    cols = Math.min(items.length, full < 620 ? 2 : full < 960 ? 3 : full < 1500 ? 4 : 5);
    var gap = full < 620 ? 16 : Math.min(52, full * .035); W = Math.floor((full - gap * (cols + 1)) / cols);
    if (cols < 3 && W > 420) W = 420;
    var side = (full - cols * W - (cols - 1) * gap) / 2;
    stage.style.setProperty('--sw-w', W + 'px'); H = cards.reduce(function (m, c) { return Math.max(m, c.b.offsetHeight); }, 0);
    var rowGap = Math.max(20, gap * .75), rows = Math.ceil(items.length / cols), top = full < 620 ? 34 : 48;
    tall = top + rows * H + (rows - 1) * rowGap + 34; wrap.style.height = tall + 'px';
    cards.forEach(function (c, i) { c.col = i % cols; c.row = Math.floor(i / cols); c.x = side + c.col * (W + gap); c.y = top + c.row * (H + rowGap); });
    svg.textContent = ''; lines = [];
    for (var k = 0; k < cols; k++) [0, 1].forEach(function (s) { var p = document.createElementNS(svg.namespaceURI, 'path'); svg.append(p); lines.push({ p: p, k: k, s: s }); });
    draw();
  }
  function draw() {
    cards.forEach(function (c) { c.b.style.transform = 'translate3d(' + (c.x + c.d).toFixed(2) + 'px,' + c.y + 'px,0) rotateY(' + c.r.toFixed(2) + 'deg) rotateZ(' + (c.d * .06).toFixed(3) + 'deg)'; });
    lines.forEach(function (l) {
      var col = cards.filter(function (c) { return c.col === l.k; }); if (!col.length) return;
      var x = col[0].x + (l.s ? W : 0), d = 'M' + x + ' -5';
      col.forEach(function (c) { var tw = Math.cos(c.r * Math.PI / 180), cx = c.x + W / 2 + c.d + (l.s ? 1 : -1) * W / 2 * tw; d += ' L' + cx.toFixed(1) + ' ' + (c.y + H * .12) + ' L' + cx.toFixed(1) + ' ' + (c.y + H * .88); });
      l.p.setAttribute('d', d + ' L' + x + ' ' + (tall + 5));
    });
  }
  /* cables are tight, so a knock bows the whole column and settles */
  var run = api.calm ? { wake: function () {} } : api.loop(function (dt) {
    var busy = false;
    cards.forEach(function (c) {
      var up = cards[c.i0 = cards.indexOf(c) - cols], dn = cards[c.i0 + 2 * cols];
      var pull = ((up ? up.d : 0) + (dn ? dn.d : 0)) / 2 - c.d;
      c.v += (-c.d * 42 + pull * 60 - c.v * 1.7) * dt; c.rv += (-c.r * 26 - c.rv * 1.3) * dt;
    });
    cards.forEach(function (c) { c.d = api.clamp(c.d + c.v * dt, -26, 26); c.r = api.clamp(c.r + c.rv * dt, -38, 38); if (Math.abs(c.d) + Math.abs(c.v) * .1 + Math.abs(c.r) + Math.abs(c.rv) * .1 > .06) busy = true; });
    draw(); return busy;
  });
  function knock(c, vx, twist) { c.v += vx; c.rv += twist; run.wake(); }
  api.on(glass, 'pointermove', function (e) {
    if (api.calm) return;
    var r = glass.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top, mx = e.movementX || 0;
    stage.style.setProperty('--sw-px', ((x / r.width - .5) * 60).toFixed(1) + 'px');
    if (Math.abs(mx) < 2) return;
    cards.forEach(function (c) { if (x > c.x - 8 && x < c.x + W + 8 && y > c.y && y < c.y + H) { var m = api.clamp(mx, -30, 30); knock(c, m * 1.5, m * 3.2 * ((y - c.y) / H > .5 ? 1 : .6)); } });
  });
  var lastY = scrollY;
  api.on(window, 'scroll', function () { var d = api.clamp(scrollY - lastY, -60, 60); lastY = scrollY; if (api.visible && !api.calm) cards.forEach(function (c, i) { knock(c, d * .16 * (i % 2 ? 1 : -1), d * .42 * (c.col % 2 ? 1 : -1)); }); }, { passive: true });
  api.seen(function () { if (!api.calm) cards.forEach(function (c, i) { api.later(function () { knock(c, 60, 62); }, i % cols * 130 + c.row * 40); }); });

  /* daylight or evening */
  var night = opt.light === 'evening' || (opt.light === 'auto' && (new Date().getHours() >= 17 || new Date().getHours() < 7));
  var sw = api.button('', function () { night = !night; light(); }, { main: true });
  function light() { stage.classList.toggle('sw-night', night); stage.style.setProperty('--sw-night', night ? 1 : 0); sw.textContent = night ? 'Back to daylight' : 'See it in the evening'; }
  light();

  /* take a card off its cables and look at it properly */
  function open(i) {
    var it = items[i], c = cards[i], from = c.b.getBoundingClientRect();
    var o = el('div', 'sw-open'), sh = el('div', 'sw-sheet'), left = el('div'), about = el('div', 'sw-about');
    sh.setAttribute('role', 'dialog'); sh.setAttribute('aria-modal', 'true'); sh.setAttribute('aria-label', it.title);
    var big = api.photo(it, 'sw-big'); big.alt = it.alt; left.append(big);
    if (it.imgs.length > 1) {
      var th = el('div', 'sw-thumbs');
      it.imgs.slice(0, 4).forEach(function (m, n) { var b = el('button'); b.type = 'button'; b.setAttribute('aria-label', 'Photo ' + (n + 1) + ': ' + m.alt); b.setAttribute('aria-pressed', n === 0); b.append(api.photo({ img: m.src })); b.onclick = function () { big.src = m.src; big.alt = m.alt; th.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); }); }; th.append(b); });
      left.append(th);
    }
    about.append(text('h3', '', it.title)); if (it.data.price) about.append(text('p', 'sw-price', it.data.price + (it.data.tag ? '  (' + it.data.tag + ')' : '')));
    if (it.data.facts) { var ul = el('ul'); it.data.facts.split('|').forEach(function (f) { ul.append(text('li', '', f)); }); about.append(ul); }
    about.append(text('p', '', it.text));
    var acts = el('div', 'sw-acts'); about.append(acts);
    if (it.link) { var a = text('a', 'wow-btn is-main', it.link.text); a.href = it.link.href; a.style.textDecoration = 'none'; acts.append(a); }
    var back = api.button('Hang it back up', shut, { into: acts });
    api.button('Next one', function () { shut(); open((i + 1) % items.length); }, { into: acts });
    sh.append(left, about); o.append(sh); stage.append(o); c.b.classList.add('is-away');
    sh.style.marginTop = Math.max(0, Math.min(-stage.getBoundingClientRect().top + 10, stage.clientHeight - sh.offsetHeight - 40)) + 'px';
    if (!api.calm) {
      var to = sh.getBoundingClientRect();
      sh.animate([{ transform: 'translate(' + (from.left - to.left) + 'px,' + (from.top - to.top) + 'px) scale(' + from.width / to.width + ',' + from.height / to.height + ')', opacity: .4 }, { transform: 'none', opacity: 1 }], { duration: 480, easing: 'cubic-bezier(.2,.9,.25,1)' });
      cards.forEach(function (n) { if (n.col === c.col) knock(n, 90 * (n === c ? 0 : 1), 60); });
    }
    requestAnimationFrame(function () { o.classList.add('is-in'); }); back.focus({ preventScroll: true });
    o.addEventListener('click', function (e) { if (e.target === o) shut(); });
    o.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') shut();
      if (e.key === 'Tab') { var f = sh.querySelectorAll('button,a[href]'), a0 = f[0], z = f[f.length - 1]; if (e.shiftKey && document.activeElement === a0) { e.preventDefault(); z.focus(); } else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a0.focus(); } }
    });
    function shut() { if (!o.isConnected) return; o.remove(); c.b.classList.remove('is-away'); c.b.focus({ preventScroll: true }); if (!api.calm) knock(c, 70, 110); }
  }
  api.size(glass, hang);
} });
