/* The instant camera. Best for: photographers, weddings, parties, pets, days out, a personal photo diary.
   Each item is one photo. Visitors press the red button, then drag the photos about or shake them to develop faster. */
Wow.add('camera', { mount: function (api) {
  var el = api.el, stage = api.stage, items = api.items.filter(function (i) { return i.img; }), body = el('div', 'ca-body'), flash = el('div', 'ca-flash'), words = el('div', 'ca-text'), shots = [], next = 0, W = 0, H = 0, S = 0, bh = 0, top = 1;
  body.innerHTML = '<svg viewBox="0 0 380 270" aria-hidden="true"><defs><linearGradient id="caB" x2="0" y2="1"><stop stop-color="#fdfbf4"/><stop offset="1" stop-color="#d9d4c5"/></linearGradient><radialGradient id="caL" cx=".38" cy=".32"><stop stop-color="#8fb0d8"/><stop offset=".3" stop-color="#2c3d63"/><stop offset="1" stop-color="#07090f"/></radialGradient></defs><path d="M48 20h284q18 0 22 18l20 150q2 14-8 14H14q-10 0-8-14L26 38q4-18 22-18z" fill="url(#caB)"/><path d="M4 190h372v54q0 20-20 20H24q-20 0-20-20z" fill="#2b2e34"/><path d="M14 172h352l2 22H12z" fill="#c9c3b2"/>' +
    ['#d8402f', '#ee8a2c', '#f6c945', '#5aa469', '#3f7fc0'].map(function (c, i) { return '<path d="M' + (164 + i * 10.400) + ' 20h10.400v174h-10.400z" fill="' + c + '"/>'; }).join('') +
    '<rect x="44" y="38" width="74" height="44" rx="8" fill="#2b2e34"/><rect x="51" y="45" width="60" height="30" rx="4" fill="#dfe9f1"/><path d="M51 75 82 45h18L69 75z" fill="#fff" opacity=".7"/><circle cx="190" cy="118" r="67" fill="#2b2e34"/><circle cx="190" cy="118" r="57" fill="#4a4e57"/><circle cx="190" cy="118" r="49" fill="#17191e"/><circle cx="190" cy="118" r="36" fill="url(#caL)"/><circle cx="177" cy="104" r="9" fill="#fff" opacity=".75"/><circle cx="204" cy="133" r="4" fill="#fff" opacity=".4"/><rect x="46" y="226" width="288" height="12" rx="6" fill="#0b0c0e"/></svg>';
  var red = el('button', 'ca-press'); red.type = 'button'; red.setAttribute('aria-label', 'Take a photo'); red.onclick = snap; body.append(red); stage.append(body, flash); stage.after(words); api.off(function () { words.remove(); });
  function tell(it) { words.replaceChildren(api.text('b', '', it.title), document.createTextNode(it.text)); }
  function place(o) { o.n.style.transform = 'translate3d(' + o.x.toFixed(1) + 'px,' + o.y.toFixed(1) + 'px,0) rotate(' + o.r.toFixed(2) + 'deg)'; o.n.style.setProperty('--dev', o.dev.toFixed(3)); }
  function snap() {
    if (shots.some(function (o) { return o.out < 1; })) return; var it = items[next++ % items.length], n = el('button', 'ca-shot'), ph = el('span', 'ph'); n.type = 'button'; ph.append(api.photo(it)); n.append(ph, api.text('b', '', it.title)); n.setAttribute('aria-label', it.title + '. Bring to the front');
    var k = shots.length, spot = SPOTS()[k % 7], o = { n: n, it: it, x: 0, y: bh * .86 - S * 1.27, r: 0, tx: spot[0] + (Math.random() - .5) * 14, ty: spot[1], tr: spot[2] + (Math.random() - .5) * 5, vx: 0, vy: 0, dev: api.calm ? 1 : 0, out: api.calm ? 1 : 0, hold: false };
    if (api.calm) { o.x = o.tx; o.y = o.ty; o.r = o.tr; } n.style.zIndex = api.calm ? ++top : 30; stage.append(n); shots.push(o); if (shots.length > 7) shots.shift().n.remove(); place(o); tell(it); api.say(it.title + '. ' + it.text);
    n.addEventListener('click', function () { n.style.zIndex = ++top; tell(it); if (o.out >= 1) { o.vy = -160; run.wake(); } });
    api.drag(n, { when: function () { return o.out >= 1; }, start: function (s) { n.style.zIndex = ++top; s.ox = o.x; s.oy = o.y; }, move: function (s) { o.hold = true; o.x = o.tx = s.ox + s.dx; o.y = o.ty = s.oy + s.dy; o.r += api.clamp(s.mx * .2, -4, 4); o.dev = Math.min(1, o.dev + Math.hypot(s.mx, s.my) * .0011); place(o); run.wake(); }, end: function (s) { o.hold = false; o.tx = api.clamp(o.x + s.vx * 130, -W / 2 + S * .3, W / 2 - S * .3); o.ty = api.clamp(o.y + s.vy * 130, bh * .62, H - S * .8); run.wake(); } }, true);
    if (!api.calm) { [body, flash].forEach(function (b, i) { var c = i ? 'is-on' : 'is-snap'; b.classList.remove(c); void b.offsetWidth; b.classList.add(c); }); } sound.click(.4, 2600, .03); api.later(function () { sound.click(.16, 420, .45); }, 120); run.wake();
  }
  function SPOTS() { var a = bh * .98, u = Math.min(W / 2 - S * .56, S * 1.24), l = H - S * 1.3, f = Math.min(u * 1.92, W / 2 - S * .62); return W < 700 ? [[0, l - 10, -3], [-u, l - 20, -9], [u, l - 24, 8], [-u * .5, l + 14, 5], [u * .55, l + 10, -6], [-u, a + 10, 11], [u, a + 6, -10]] : [[0, l, -3], [-u, l - 24, -8], [u, l - 20, 7], [-f, l - 70, 6], [f, l - 74, -7], [-f * .82, bh * .2, -11], [f * .82, bh * .2, 10]]; }
  var run = api.loop(function (dt) {
    var busy = false; shots.forEach(function (o) {
      if (o.out < 1) { o.out = Math.min(1, o.out + dt / 1.5); o.y = bh * .86 - S * 1.27 + S * 1.22 * (1 - Math.pow(1 - o.out, 1.6)); if (o.out === 1) { o.n.style.zIndex = ++top; } busy = true; }
      else { if (!o.hold) { o.x += (o.tx - o.x) * Math.min(1, dt * 7); o.y += (o.ty - o.y) * Math.min(1, dt * 7) + o.vy * dt; o.vy *= Math.pow(.01, dt); } o.r += (o.tr - o.r) * Math.min(1, dt * 6); if (Math.abs(o.tx - o.x) + Math.abs(o.ty - o.y) + Math.abs(o.vy) > .6) busy = true; }
      if (o.dev < 1) { o.dev = Math.min(1, o.dev + dt * (o.out < 1 ? .04 : .26)); busy = true; } place(o);
    }); return busy;
  });
  api.size(stage, function (w, h) { W = w; H = h; bh = body.offsetHeight + 18; S = Math.min(w * .5, (h - bh) * .74, 270); stage.style.setProperty('--cw', S + 'px'); var p = SPOTS(); shots.forEach(function (o, i) { o.tx = p[i % 7][0]; o.ty = p[i % 7][1]; }); run.wake(); });
  api.button('Take a photo', snap, { main: true }); api.button('Clear the table', function () { shots.forEach(function (o) { o.n.remove(); }); shots = []; }); var sound = api.sound();
  words.append(api.text('b', '', 'Press the red button'), document.createTextNode('Then drag the photo about. Shaking it makes it develop faster.'));
  api.seen(function () { [0, 2300].forEach(function (t, i) { api.later(function () { if (next === i) snap(); }, 700 + t); }); });
} });
