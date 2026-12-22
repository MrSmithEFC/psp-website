/* Kaleidoscope opening. Best for: florists, salons, tattoo studios, fabric, food, anything colourful.
   Each photo becomes a new pattern. If a photo has a dull background, add data-close="0.5" to use only its middle. The page heading sits in the middle. */
Wow.add('kaleidoscope', { mount: function (api) {
  var stage = api.stage, items = api.items.filter(function (i) { return i.img; }), c = api.el('canvas'), x = c.getContext('2d');
  var word = api.el('div', 'ka-word'), cap = api.el('div', 'ka-cap'), sub = api.root.querySelector('.wow-head p');
  word.innerHTML = '<svg viewBox="0 0 100 100" aria-hidden="true"><path d="M50 0 75 6.7 93.3 25 100 50 93.3 75 75 93.3 50 100 25 93.3 6.7 75 0 50 6.7 25 25 6.7z"/></svg>'; word.append(api.text('h2', '', api.heading)); if (sub) word.append(api.text('p', '', sub.textContent));
  stage.append(c, word, cap);
  var W = 0, H = 0, now = 0, imgs = [], tiles = [], turn = .4, slide = 0, vt = .05, vs = .035, px = 0, py = 0, fade = 1, old = 0, open = 0, target = 0;
  var SEG = 12, wedge = document.createElement('canvas'), wx = wedge.getContext('2d');

  items.forEach(function (it, i) { api.ready(it.img).then(function (im) { imgs[i] = im; tiles[i] = mirror(im, +it.data.close || .8); run.wake(); }); });
  api.size(stage, function (w, h) { var d = Math.min(devicePixelRatio || 1, 1.6, 1500 / Math.max(w, h)); W = c.width = Math.round(w * d); H = c.height = Math.round(h * d); run.wake(); paint(); });

  function mirror(im, close) {
    var t = document.createElement('canvas'), g = t.getContext('2d'), w = 460, h = Math.round(w * Math.min(1.2, im.height / im.width * 1.0)), cw = im.width * close, ch = cw * h / w;
    if (ch > im.height) { ch = im.height; cw = ch * w / h; } t.width = w * 2; t.height = h * 2;
    for (var i = 0; i < 4; i++) { g.setTransform(i % 2 ? -1 : 1, 0, 0, i > 1 ? -1 : 1, i % 2 ? 2 * w : 0, i > 1 ? 2 * h : 0); g.drawImage(im, (im.width - cw) / 2, (im.height - ch) * (close < .8 ? .66 : .4), cw, ch, 0, 0, w, h); }
    return t;
  }
  /* one slice of the photo, drawn once per frame, then mirrored round the circle */
  function slice(im, R) {
    var a = Math.PI / SEG, w = Math.ceil(R), h = Math.ceil(R * Math.tan(a)) + 2;
    if (wedge.width !== w || wedge.height !== h) { wedge.width = w; wedge.height = h; }
    wx.setTransform(1, 0, 0, 1, 0, 0); wx.clearRect(0, 0, w, h);
    wx.beginPath(); wx.moveTo(0, 0); wx.lineTo(w, 0); wx.lineTo(w, h); wx.closePath(); wx.save(); wx.clip();
    /* the photo is repeated in mirror image, so the slice is always full of colour */
    var z = R * .5 / im.width; wx.translate(R * .3 + px * R * .2, py * R * .2); wx.rotate(turn); wx.translate(Math.sin(slide) * R * .5, slide * R * .3); wx.scale(z, z);
    wx.fillStyle = wx.createPattern(im, 'repeat'); var L = 4 * R / z; wx.fillRect(-L, -L, 2 * L, 2 * L); wx.restore();
  }
  function star(im, alpha) {
    var R = Math.hypot(W, H) / 2 + 2; slice(im, R); x.globalAlpha = alpha;
    for (var i = 0; i < SEG; i++) for (var m = -1; m < 2; m += 2) {
      var a = i * 2 * Math.PI / SEG + turn * .25, k = Math.cos(a), n = Math.sin(a);
      x.setTransform(k, n, -n * m, k * m, W / 2, H / 2); x.drawImage(wedge, 0, -.6);
    }
    x.setTransform(1, 0, 0, 1, 0, 0); x.globalAlpha = 1;
  }
  function paint() {
    var im = imgs[now]; if (!im || !W) return;
    if (open < 1) { if (fade < 1 && imgs[old]) star(tiles[old], 1); star(tiles[now], fade); }
    if (open > 0) {                                      // the pattern opens like an iris onto the real photo
      var s = Math.max(W / im.width, H / im.height), z = 1 + (1 - open) * .25, w = im.width * s * z, h = im.height * s * z, r = Math.hypot(W, H) / 2 * open;
      x.save(); x.beginPath(); for (var i = 0; i < 12; i++) x.lineTo(W / 2 + Math.cos(i * Math.PI / 6 + (1 - open) * 2) * r * 1.05, H / 2 + Math.sin(i * Math.PI / 6 + (1 - open) * 2) * r * 1.05); x.closePath(); x.clip();
      x.drawImage(im, (W - w) / 2, (H - h) / 2, w, h); x.restore();
    }
  }
  var run = api.loop(function (dt) {
    if (!imgs[now]) return false;
    if (!api.calm) { turn += vt * dt; slide += vs * dt; } vt += (.05 - vt) * dt * 1.4; vs += (.035 - vs) * dt * 1.4;
    fade = Math.min(1, fade + dt * (api.calm ? 99 : 1.4)); open += (target - open) * Math.min(1, dt * (api.calm ? 99 : 5)); if (Math.abs(target - open) < .004) open = target;
    paint(); return api.calm ? fade < 1 || open !== target : open < 1 || target < 1;
  });
  api.drag(stage, { move: function (s) { turn += s.mx * .006; slide += s.my * .006; vt = api.clamp(s.vx * 5, -4, 4); vs = api.clamp(s.vy * 4, -3, 3); paint(); run.wake(); } });
  api.on(stage, 'pointermove', function (e) { if (e.pointerType !== 'mouse' || api.calm) return; var r = stage.getBoundingClientRect(); px = (e.clientX - r.left) / r.width - .5; py = (e.clientY - r.top) / r.height - .5; });
  function words() { var it = items[now]; cap.replaceChildren(api.text('b', '', it.title), document.createTextNode(it.text)); }
  function go(n) { old = now; now = (n + items.length) % items.length; fade = 0; words(); if (target) shut(); api.say(items[now].title); run.wake(); }
  function shut() { target = 0; stage.classList.remove('ka-open'); b.textContent = 'Open up the photo'; run.wake(); }
  api.on(stage, 'click', function () { target ? shut() : go(now + 1); });
  api.button('Next pattern', function () { go(now + 1); }, { main: true });
  var b = api.button('Open up the photo', function () { if (target) return shut(); target = 1; stage.classList.add('ka-open'); b.textContent = 'Back to the kaleidoscope'; run.wake(); });
  words();
} });
