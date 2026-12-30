/* The departure board. Best for: class timetables, tonight's events, tours, opening times, daily specials, a trip diary.
   On each <article>: data-time="09:30", data-status="On time". Tap a row and the whole board turns to tell you about it.
   On the section: data-board="Departures" (the small heading on the board). */
Wow.add('board', { mount: function (api) {
  var stage = api.stage, items = api.items, el = api.el, face = el('div', 'bo-face'), cv = el('canvas'), top = el('div', 'bo-top'), clock = api.text('time', '', ''), x = cv.getContext('2d');
  top.append(api.text('b', '', api.options.board || 'Today'), clock); face.append(cv); stage.append(top, face);
  var DRUM = " ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789:.,'&!?-/£%", WHITE = '#f6f3e8', YELLOW = '#ffd257', cols = 0, rows = 0, cw = 0, ch = 0, d = 1, cells = [], open = -1, sprites = {}, small = false, buttons = [], sound;
  function clean(s) { return s.toUpperCase().replace(/[’‘]/g, "'").replace(/[^A-Z0-9:.,'&!?\-\/£% ]/g, ' '); }
  function wrap(s, n) { var o = [''], w = clean(s).split(/\s+/); w.forEach(function (k) { var l = o[o.length - 1]; if (l && (l + ' ' + k).length > n) o.push(k); else o[o.length - 1] = (l ? l + ' ' : '') + k; }); return o; }
  function sprite(ch_, col) {                              // each letter is drawn once and reused
    var k = ch_ + col; if (sprites[k]) return sprites[k]; var c = document.createElement('canvas'), g = c.getContext('2d'), w = c.width = Math.round(cw * d), h = c.height = Math.round(ch * d), m = Math.max(1, w * .055);
    var f = g.createLinearGradient(0, 0, 0, h); f.addColorStop(0, '#3a3e46'); f.addColorStop(.49, '#2a2d33'); f.addColorStop(.5, '#1f2227'); f.addColorStop(1, '#2b2e35'); g.fillStyle = f; g.beginPath(); g.roundRect(m, m, w - 2 * m, h - 2 * m, w * .1); g.fill();
    g.fillStyle = col; g.font = '600 ' + h * .74 + 'px "Arial Narrow", "Roboto Condensed", "Helvetica Neue", Arial, sans-serif'; g.textAlign = 'center'; g.textBaseline = 'middle'; var tw = g.measureText(ch_).width, sq = Math.min(1, w * .8 / tw); g.save(); g.translate(w / 2, h * .53); g.scale(sq, 1); g.fillText(ch_, 0, 0); g.restore();
    g.fillStyle = 'rgba(0,0,0,.75)'; g.fillRect(m, h / 2 - Math.max(1, h * .012), w - 2 * m, Math.max(1.5, h * .024)); return sprites[k] = c;
  }
  function lay(w) {
    if (!w) return; small = w < 700; cols = small ? 20 : w < 1000 ? 30 : 36; rows = items.length * (small ? 2 : 1); d = Math.min(devicePixelRatio || 1, 2); cw = w / cols; ch = cw * (small ? 1.66 : 1.62); var gap = ch * .16;
    cv.width = w * d; cv.height = (rows * (ch + gap)) * d; cv.style.height = rows * (ch + gap) + 'px'; sprites = {}; var old = cells; cells = [];
    for (var i = 0; i < rows * cols; i++) cells.push({ x: i % cols * cw, y: Math.floor(i / cols) * (ch + gap) + gap / 2, now: old.length === rows * cols ? old[i].now : ' ', col: WHITE, to: ' ', toCol: WHITE, p: 0, wait: 0 });
    buttons.forEach(function (b) { b.remove(); }); buttons = items.map(function (it, i) { var b = el('button', 'bo-row'), h = (small ? 2 : 1) * (ch + gap); b.type = 'button'; b.style.top = i * h + 'px'; b.style.height = h + 'px'; b.setAttribute('aria-label', [it.data.time, it.title, it.data.status].filter(Boolean).join(', ') + '. Tell me more'); b.onclick = function () { show(open >= 0 ? -1 : i); }; face.append(b); return b; });
    show(open, true);
  }
  function put(line, at, s, col) { s = clean(s); for (var i = 0; i < s.length && at + i < cols; i++) { var c = cells[line * cols + at + i]; if (c) { c.to = DRUM.indexOf(s[i]) < 0 ? ' ' : s[i]; c.toCol = col || WHITE; } } }
  function show(k, quiet) {
    open = k; cells.forEach(function (c) { c.to = ' '; c.toCol = WHITE; });
    if (k < 0) items.forEach(function (it, i) { var t = it.data.time || '', s = it.data.status || '', a = t ? 6 : 0; if (small) { put(i * 2, 0, t, YELLOW); put(i * 2, a, it.title); put(i * 2 + 1, a, s, YELLOW); } else { put(i, 0, t, YELLOW); put(i, a + 1, it.title.slice(0, cols - a - 2 - s.length)); put(i, cols - s.length, s, YELLOW); } });
    else { var it = items[k], n = 0; (it.data.time ? [clean(it.data.time)] : []).concat(wrap(it.title, cols)).forEach(function (l) { put(n++, 0, l, YELLOW); }); wrap(it.text.replace(/\n/g, ' '), cols).forEach(function (l) { if (n < rows) put(n++, 0, l); }); api.say(it.title + '. ' + it.text); }
    main.textContent = k < 0 ? 'Tell me about one' : 'Back to the full board';
    cells.forEach(function (c, i) { c.wait = quiet || api.calm ? 0 : (i % cols) * .012 + Math.floor(i / cols) * .05 + Math.random() * .1; if (api.calm) { c.now = c.to; c.col = c.toCol; c.p = 0; } }); draw(); run.wake();
  }
  function half(s, c, part, sy) { var h = s.height, w = s.width, x0 = Math.round(c.x * d), m = (c.y + ch / 2) * d; if (part) x.drawImage(s, 0, h / 2, w, h / 2, x0, m, w, h / 2 * sy); else x.drawImage(s, 0, 0, w, h / 2, x0, m - h / 2 * sy, w, h / 2 * sy); }
  function one(c) {
    var s = sprite(c.now, c.col); if (!c.p) { half(s, c, 0, 1); half(s, c, 1, 1); return; }
    var n = sprite(c.next, c.nextCol); half(n, c, 0, 1); half(s, c, 1, 1); if (c.p < .5) half(s, c, 0, Math.cos(c.p * Math.PI)); else half(n, c, 1, -Math.cos(c.p * Math.PI));
  }
  function draw() { x.clearRect(0, 0, cv.width, cv.height); cells.forEach(one); }
  var run = api.loop(function (dt) {
    var busy = 0; cells.forEach(function (c) {
      if (c.now === c.to && c.col === c.toCol && !c.p) return; busy++; if (c.wait > 0) { c.wait -= dt; return; }
      if (!c.p) { var a = DRUM.indexOf(c.now), b = DRUM.indexOf(c.to), gap = (b - a + DRUM.length) % DRUM.length; c.next = gap > 9 ? DRUM[(b - 7 + Math.floor(Math.random() * 3) + DRUM.length) % DRUM.length] : gap ? DRUM[(a + 1) % DRUM.length] : c.to; c.nextCol = c.toCol; c.p = .001; }
      c.p += dt * 15; if (c.p >= 1) { c.now = c.next; c.col = c.nextCol; c.p = 0; }
    }); if (busy) { draw(); if (Math.random() < busy / 30) sound.click(.05 + Math.min(.12, busy / 900), 1500 + Math.random() * 1500, .02); } return busy > 0;
  });
  function tick() { var t = new Date(); clock.textContent = String(t.getHours()).padStart(2, '0') + ':' + String(t.getMinutes()).padStart(2, '0'); }
  var last = -1, main = api.button('Tell me about one', function () { if (open >= 0) show(-1); else show(last = (last + 1) % items.length); }, { main: true }); sound = api.sound();
  tick(); var id = setInterval(tick, 5000); api.off(function () { clearInterval(id); }); api.size(face, function (w) { if (Math.abs(w - cols * cw) > 2) lay(w); });
} });
