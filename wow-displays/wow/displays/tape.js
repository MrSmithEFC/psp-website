/* The tape measure timeline. Best for: builders, joiners, makers, any firm with a history, a family story.
   On each <article>: data-year="1998". Photos are welcome but not needed. */
Wow.add('tape', { mount: function (api) {
  var el = api.el, text = api.text, stage = api.stage, items = api.items.slice().sort(function (a, b) { return a.data.year - b.data.year; });
  var y0 = +items[0].data.year - 1, y1 = +items[items.length - 1].data.year, YR = 60, end = 0, pull = 0, v = 0, goal = null, held = false, case_ = 0, winW = 0, shownYear = 0;
  var win = el('div', 'ta-win'), tape = el('div', 'ta-tape', '<u></u>'), box = el('div', 'ta-case', '<svg viewBox="0 0 200 200" aria-hidden="true"><path d="M0 188V92C0 40 42 0 96 0h40c36 0 62 28 62 64v108c0 9-7 16-16 16z" fill="var(--w-brand)"/><path d="M8 180V94C8 46 46 8 97 8h38c31 0 55 24 55 56" fill="none" stroke="#fff" stroke-opacity=".35" stroke-width="4"/><circle cx="100" cy="92" r="66" fill="#000" fill-opacity=".2"/><circle cx="100" cy="92" r="57" fill="var(--w-brand)" stroke="#fff" stroke-opacity=".4" stroke-width="3"/><path d="M128 0h34l10 14h-52z" fill="#ffd22e"/><path d="M0 146h24v36H0z" fill="#15181d"/></svg>'), read = text('b', '', '');
  box.append(read); win.append(tape); stage.append(win, box);
  /* evenly readable: long quiet gaps are squeezed so no card ever sits on top of another */
  var marks = [], cards = items.map(function (it) { var d = el('div', 'ta-card'), w = el('div'); if (it.img) d.append(api.photo(it)); w.append(text('h3', '', it.title), text('p', '', it.text)); d.append(w); tape.append(d); return { d: d, y: +it.data.year, it: it }; });
  function layout() {
    var W = stage.clientWidth; if (!W) return; case_ = W < 620 ? 128 : 214; stage.style.setProperty('--ta-case', case_ + 'px'); winW = W - case_ * .82;
    var cw = W < 620 ? Math.min(230, winW - 16) : 280, least = Infinity; stage.style.setProperty('--ta-w', cw + 'px');
    for (var i = 1; i < cards.length; i++) least = Math.min(least, cards[i].y - cards[i - 1].y); YR = Math.max(26, (cw + 22) / Math.max(1, least)); 
    tape.style.setProperty('--yr', YR + 'px'); end = (y1 - y0) * YR + cw + 6; tape.style.width = end + 60 + 'px';
    marks.forEach(function (m) { m.remove(); }); marks = [];
    for (var y = y0 + 1; y <= y1; y++) { var big = cards.some(function (c) { return c.y === y; }); if (!big && (YR < 44 && y % 5 || cards.some(function (c) { return Math.abs(c.y - y) < 86 / YR && (y > c.y || y > c.y - 46 / YR); }))) continue; var m = text('span', 'ta-yr' + (big ? ' is-big' : ''), String(y)); m.style.left = (y - y0) * YR + 'px'; tape.append(m); marks.push(m); }
    cards.forEach(function (c) { c.x = (c.y - y0) * YR; c.d.style.left = c.x + 'px'; }); cw_ = cw; draw();
  }
  var cw_ = 280;
  function draw() {
    pull = api.clamp(pull, 30, end); tape.style.transform = 'translateX(' + -pull.toFixed(1) + 'px)';
    cards.forEach(function (c) { c.d.classList.toggle('is-out', pull > c.x + Math.min(cw_ * .72, 210)); });
    var year = api.clamp(Math.round(y0 + (pull - cw_ * .6) / YR), y0 + 1, y1); if (year !== shownYear) { shownYear = year; read.textContent = year; }
    range.value = pull / end * 1000;
  }
  var run = api.loop(function (dt) {
    if (held) return; if (goal !== null) { pull += (goal - pull) * Math.min(1, dt * (goal < pull ? 6 : 3.4)); if (api.calm || Math.abs(goal - pull) < .6) { pull = goal; goal = null; } } else { pull += v * dt; v *= 1 - 3 * dt; if (pull <= 30 || pull >= end) v = 0; }
    draw(); return goal !== null || Math.abs(v) > 4;
  });
  function to(x) { goal = api.clamp(x, 30, end); v = 0; if (api.calm) { pull = goal; goal = null; draw(); } else run.wake(); }
  api.drag(stage, { start: function (s, e) { held = true; goal = null; v = 0; s.p = pull; }, move: function (s) { pull = s.p - s.dx * 1.15; draw(); }, end: function (s) { held = false; v = -s.vx * 1150; run.wake(); } });
  function at() { var n = -1; cards.forEach(function (c, i) { if ((goal === null ? pull : goal) >= c.x + cw_) n = i; }); return n; }
  function stop(i) { i = api.clamp(i, 0, cards.length - 1); to(cards[i].x + cw_ + 8); api.say(cards[i].y + ', ' + cards[i].it.title); }
  api.button('Earlier', function () { stop(at() - 1); }, { icon: 'prev' });
  var range = el('input', 'wow-range'); range.type = 'range'; range.min = 0; range.max = 1000; range.setAttribute('aria-label', 'Pull the tape'); range.addEventListener('input', function () { goal = null; v = 0; pull = range.value / 1000 * end; draw(); }); api.bar.append(range);
  api.button('Later', function () { stop(at() + 1); }, { icon: 'next' }); api.button('Let it snap back', function () { to(30); });
  api.size(stage, layout); api.seen(function () { api.later(function () { stop(api.stage.clientWidth < 620 ? 0 : 2); }, 350); });
} });
