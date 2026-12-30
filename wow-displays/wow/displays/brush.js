/* From drawing to finished. Best for: builders, kitchens, gardens, decorators, restorers, before and after work.
   One photo is enough: the drawing is made from it. If an item has two photos, the first is the finished job and the
   second is the real "before" picture, and rubbing takes you from one to the other.
   On the section: data-paper="blueprint" (site colour with light lines) or "pencil". */
Wow.add('brush', { mount: function (api) {
  var el = api.el, items = api.items, stage = api.stage, easel = el('div', 'br-easel'), pic = new Image(), c = el('canvas'), x = c.getContext('2d', { willReadFrequently: true });
  var tip = api.text('div', 'br-tip', 'Rub with your finger or mouse'), cap = el('div', 'br-cap'), picks = el('div', 'br-picks'), now = 0, W = 0, H = 0, full = false, moves = 0, job = 0, at = null;
  pic.alt = ''; easel.append(pic, c, tip); stage.append(easel, cap); if (items.length > 1) stage.append(picks);
  var blue = api.options.paper === 'blueprint', paper = blue ? api.mix(api.colours.brand, [16, 24, 44], .28) : [250, 248, 242], lead = blue ? [238, 246, 255] : [44, 44, 50];

  function fit(g, im, w, h) { var s = Math.max(w / im.width, h / im.height); g.drawImage(im, (w - im.width * s) / 2, (h - im.height * s) / 2, im.width * s, im.height * s); }
  function sketch(im) {                                    // a pencil drawing worked out from the photo itself
    fit(x, im, W, H); var a = x.getImageData(0, 0, W, H), b = document.createElement('canvas'), g; b.width = W >> 2; b.height = H >> 2; g = b.getContext('2d'); g.imageSmoothingQuality = 'high'; g.drawImage(c, 0, 0, b.width, b.height);
    var t = document.createElement('canvas'); t.width = W; t.height = H; var q = t.getContext('2d', { willReadFrequently: true }); q.imageSmoothingQuality = 'high'; q.drawImage(b, 0, 0, W, H);
    var s = q.getImageData(0, 0, W, H).data, d = a.data;
    for (var i = 0; i < d.length; i += 4) {
      var l = d[i] * .3 + d[i + 1] * .59 + d[i + 2] * .11, m = s[i] * .3 + s[i + 1] * .59 + s[i + 2] * .11;
      var line = 1 - Math.min(1, (l + 6) / (m + 1)), shade = Math.max(0, .5 - l / 255) * .32, k = i / 4, hatch = ((k % W + (k / W | 0)) % 7 < 2) ? shade * 1.7 : shade * .5, v = Math.min(1, Math.max(0, line - .07) * 3.5 + hatch);
      for (var n = 0; n < 3; n++) d[i + n] = paper[n] + (lead[n] - paper[n]) * v; d[i + 3] = 255;
    }
    x.putImageData(a, 0, 0);
    if (blue) { x.strokeStyle = 'rgba(255,255,255,.13)'; x.lineWidth = 1; x.beginPath(); for (var u = 0; u < W; u += 40) { x.moveTo(u + .5, 0); x.lineTo(u + .5, H); } for (u = 0; u < H; u += 40) { x.moveTo(0, u + .5); x.lineTo(W, u + .5); } x.stroke(); }
  }
  function load(n) {
    cancelAnimationFrame(job); now = n; full = false; moves = 0; at = null; stage.classList.remove('br-done', 'br-busy'); c.style.opacity = 1; var it = items[n], before = it.imgs[1];
    cap.replaceChildren(api.text('b', '', it.title), document.createTextNode(it.text)); Array.prototype.forEach.call(picks.children, function (b, i) { b.setAttribute('aria-pressed', i === n); }); paint.textContent = 'Paint it for me';
    Promise.all([api.ready(it.img), api.ready(before ? before.src : it.img)]).then(function (r) { if (now !== n) return; W = c.width = 1080; H = c.height = 720; x.globalCompositeOperation = 'source-over'; if (before) fit(x, r[1], W, H); else sketch(r[1]); pic.src = it.img; start(); });
  }
  function dab(X, Y, r) {
    x.globalCompositeOperation = 'destination-out';
    var from = at || { x: X, y: Y }, d = Math.hypot(X - from.x, Y - from.y), n = Math.max(1, Math.ceil(d / (r * .2)));
    for (var i = 1; i <= n; i++) { var px = from.x + (X - from.x) * i / n, py = from.y + (Y - from.y) * i / n; for (var k = 0; k < 5; k++) { var o = (k - 2) * r * .3, rr = r * (.42 + .16 * Math.sin(k * 2.7 + px * .02)); x.fillStyle = 'rgba(0,0,0,.5)'; x.beginPath(); x.arc(px + o * .55, py + o, rr, 0, 7); x.fill(); } }
    at = { x: X, y: Y }; if (++moves % 14 === 0) check();
  }
  function check() { if (full) return; var d = x.getImageData(0, 0, W, H).data, clear = 0, all = 0; for (var i = 3; i < d.length; i += 4 * 211) { all++; if (d[i] < 90) clear++; } if (clear / all > .72) done(); }
  function done() { full = true; cancelAnimationFrame(job); c.style.opacity = 0; stage.classList.add('br-done'); paint.textContent = 'Start again'; api.say(items[now].title + ', finished'); }
  /* the brush on its own: a short stroke to show the idea, or the whole wall */
  function auto(path, ms, r, after) { at = null; var t0 = 0; stage.classList.add('br-busy'); cancelAnimationFrame(job); (function f() { job = requestAnimationFrame(function (t) { if (!easel.isConnected) return; if (!t0) t0 = t; var p = Math.min(1, (t - t0) / ms), q = path(p); dab(q[0] * W, q[1] * H, r); if (p < 1 && !full) f(); else { at = null; stage.classList.remove('br-busy'); if (after) after(); } }); })(); }
  var greeted = false, onscreen = false;
  function start() { if (!onscreen || !W || greeted === now + 1) return; greeted = now + 1; if (!api.calm) auto(function (p) { return [.2 + .6 * p, .52 + Math.sin(p * 9) * .16]; }, 1300, 74); }
  api.seen(function () { onscreen = true; start(); });
  api.drag(easel, {
    start: function (s, e) { if (full) return false; cancelAnimationFrame(job); at = null; s.r = easel.getBoundingClientRect(); dab((e.clientX - s.r.left) / s.r.width * W, (e.clientY - s.r.top) / s.r.height * H, 74); stage.classList.add('br-busy'); },
    move: function (s, e) { if (!full) dab((e.clientX - s.r.left) / s.r.width * W, (e.clientY - s.r.top) / s.r.height * H, s.r.width < 600 ? 110 : 74); },
    end: function () { at = null; stage.classList.remove('br-busy'); check(); }
  });
  var paint = api.button('Paint it for me', function () { if (full) return load(now); if (api.calm) return done(); auto(function (p) { var rows = 5, y = p * rows, r = Math.floor(y), f = y - r; return [r % 2 ? 1.04 - f * 1.08 : f * 1.08 - .04, (r + .5 + f * .25) / rows]; }, 2600, 112, done); }, { main: true });
  items.forEach(function (it, i) { var b = el('button'); b.type = 'button'; b.setAttribute('aria-label', it.title); b.append(api.photo(it)); b.onclick = function () { greeted = false; load(i); }; picks.append(b); });
  load(0);
} });
