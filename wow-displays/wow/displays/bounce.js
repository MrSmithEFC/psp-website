/* Letters you can throw. Best for: nurseries, parties, pet services, play centres, personal sites.
   On the section: data-word="HELLO". No photos needed. */
Wow.add('bounce', { mount: function (api) {
  var stage = api.stage, word = (api.options.word || 'HELLO').toUpperCase().slice(0, 12), c = api.colours, W = 0, H = 0, balls = [], held = null, sub = api.root.querySelector('.wow-head p');
  var t = api.el('div', 'bo-text'); t.append(api.text('h2', '', api.heading)); if (sub) t.append(api.text('p', '', sub.textContent)); stage.append(t);
  var paints = [c.brand, c.accent, c.ink, api.mix(c.brand, c.accent, .5), api.mix(c.brand, [255, 255, 255], .35)].filter(function (p) { return api.contrast(p, c.panel) > 1.35; });
  if (!paints.length) paints = [c.ink];
  function ball(ch, i) {
    var e = api.text('div', 'bo-ball', ch), p = paints[i % paints.length]; e.setAttribute('aria-hidden', 'true');
    e.style.background = 'radial-gradient(circle at 34% 28%, ' + api.css(api.mix(p, [255, 255, 255], .34)) + ', ' + api.css(p) + ' 46%, ' + api.css(api.mix(p, [0, 0, 0], .24)) + ')'; e.style.color = api.css(api.inkOn(p)); stage.append(e);
    return { e: e, ch: ch, i: i, x: 0, y: 0, vx: 0, vy: 0, a: 0, va: 0, r: 10 };
  }
  word.split('').filter(function (k) { return k !== ' '; }).forEach(function (k, i) { balls.push(ball(k, i)); });
  for (var i = 0; i < 9; i++) balls.push(ball('', i + 2));
  var letters = balls.filter(function (b) { return b.ch; }).length;

  function place(drop) {
    if (!W) return; var R = Math.min(W * .94 / letters / 2, H * .24, 105);
    balls.forEach(function (b, i) {
      b.r = b.ch ? R : R * (.26 + (i * 37 % 10) / 34); b.e.style.width = b.e.style.height = b.r * 2 + 'px'; b.e.style.fontSize = b.r * 1.25 + 'px';
      if (drop) { b.x = b.ch ? W / 2 + (i - (letters - 1) / 2) * R * 2.02 : W * ((i * 61 % 97) / 97 * .9 + .05); b.y = -R * 2 - (b.ch ? i * R * 1.4 : 300 + i * 60); b.vx = b.ch ? 0 : (i % 2 ? 90 : -90); b.vy = 0; b.a = b.ch ? (i % 2 ? .25 : -.25) : 0; b.va = 0; }
    });
    if (api.calm) balls.forEach(function (b) { b.y = b.ch ? H - b.r : -500; b.a = 0; });
    show(); run.wake();
  }
  function show() { balls.forEach(function (b) { b.e.style.transform = 'translate(' + (b.x - b.r).toFixed(1) + 'px,' + (b.y - b.r).toFixed(1) + 'px) rotate(' + b.a.toFixed(3) + 'rad)'; }); }
  var quiet = 0;
  function step(h) {
    balls.forEach(function (b) {
      if (b === held) { b.vx = (b.tx - b.x) * 16; b.vy = (b.ty - b.y) * 16; } else b.vy += 2100 * h;
      b.x += b.vx * h; b.y += b.vy * h; b.a += b.va * h; b.vx *= 1 - .25 * h; b.va *= 1 - .6 * h;
      if (b.x < b.r) { b.x = b.r; b.vx = Math.abs(b.vx) * .7; } if (b.x > W - b.r) { b.x = W - b.r; b.vx = -Math.abs(b.vx) * .7; }
      if (b.y > H - b.r) { b.y = H - b.r; if (b.vy > 0) b.vy = b.vy > 70 ? -b.vy * .58 : 0; b.vx *= 1 - 1.5 * h; b.va += (b.vx / b.r - b.va) * Math.min(1, 14 * h);
        if (b.ch && Math.abs(b.vx) < 40) b.va += (-Math.sin(b.a) * 26 - b.va * 4) * h * 3; }         // letters roll back the right way up
    });
    for (var i = 0; i < balls.length; i++) for (var j = i + 1; j < balls.length; j++) {
      var a = balls[i], b = balls[j], dx = b.x - a.x, dy = b.y - a.y, R = a.r + b.r, q = dx * dx + dy * dy; if (q >= R * R || !q) continue;
      var d = Math.sqrt(q), nx = dx / d, ny = dy / d, ma = a.r * a.r, mb = b.r * b.r, o = R - d, m = ma + mb;
      if (a !== held) { a.x -= nx * o * mb / m; a.y -= ny * o * mb / m; } if (b !== held) { b.x += nx * o * ma / m; b.y += ny * o * ma / m; }
      var v = (b.vx - a.vx) * nx + (b.vy - a.vy) * ny; if (v > 0) continue; var k = -(1 + (v < -60 ? .55 : 0)) * v / m;
      a.vx -= k * mb * nx; a.vy -= k * mb * ny; b.vx += k * ma * nx; b.vy += k * ma * ny;
    }
  }
  var run = api.loop(function (dt) {
    if (api.calm || !W) return false; for (var i = 0; i < 4; i++) step(dt / 4); show();
    var e = balls.reduce(function (s, b) { return s + Math.abs(b.vx) + Math.abs(b.vy) + Math.abs(b.va) * 20; }, 0); quiet = e < balls.length * 9 && !held ? quiet + 1 : 0; return quiet < 50;
  });
  api.drag(stage, {
    start: function (s, e) { var r = stage.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top; s.r = r; s.b = balls.filter(function (b) { return Math.hypot(b.x - x, b.y - y) < b.r + 8; })[0]; if (!s.b || api.calm) return false; held = s.b; held.tx = x; held.ty = y; quiet = 0; run.wake(); },
    move: function (s, e) { held.tx = e.clientX - s.r.left; held.ty = e.clientY - s.r.top; },
    end: function (s) { if (!held) return; held.vx = api.clamp(s.vx * 1000, -2200, 2200); held.vy = api.clamp(s.vy * 1000, -2200, 2200); if (!s.moved) { held.vy = -900; held.vx = 60; } held = null; run.wake(); }
  }, false);
  /* a finger on a ball must not scroll the page; a finger anywhere else must */
  api.on(stage, 'touchstart', function (e) { var r = stage.getBoundingClientRect(), p = e.touches[0]; if (!api.calm && balls.some(function (b) { return Math.hypot(b.x - p.clientX + r.left, b.y - p.clientY + r.top) < b.r + 8; })) e.preventDefault(); }, { passive: false });
  var first = true;
  api.size(stage, function (w, h) { var big = Math.abs(w - W) > 1; W = w; H = h; if (big) place(first ? true : true); first = false; });
  if (!api.calm) { api.button('Shake them up', function () { balls.forEach(function (b) { b.vy = -700 - Math.random() * 900; b.vx = (Math.random() - .5) * 900; }); quiet = 0; run.wake(); }, { main: true }); api.button('Put them back', function () { place(true); quiet = 0; }); }
} });
