/* What's underneath. Best for: patios, roofs, floors, insulation, mattresses, cakes, anything whose quality is hidden.
   List the layers from the TOP down. On each <article>: data-fill="slabs|mortar|gravel|soil|sand|timber|membrane|foam|grass|sponge|cream|icing",
   data-thick="1.5", data-size="150 mm". A photo on a layer is used for its top. */
Wow.add('cutaway', { mount: function (api) {
  var el = api.el, text = api.text, stage = api.stage, view = el('div', 'cu-view'), block = el('div', 'cu-block'), list = el('ul', 'cu-list'), spin = -38, open = 0, goal = 0, on = -1, S = 260, tilt = 60;
  view.append(block); stage.append(view, list);
  var seed = 7; function rnd() { seed = (seed * 16807) % 2147483647; return seed / 2147483647; }
  var F = { mortar: ['#b9b5ac', '#a39f95', '#cbc7bf', 2], gravel: ['#77736c', 0, 0, 0], soil: ['#4c3523', '#38261a', '#6a4b32', 5], sand: ['#d9bd84', '#c5a669', '#ecd6a6', 2], foam: ['#e9b9b4', '#dba39e', '#f6cfca', 3], sponge: ['#e3b566', '#c9964a', '#f2cf8d', 4], cream: ['#fbf3e2', '#efe3c9', '#fffdf6', 3], icing: ['#f7c9d6', '#efb3c5', '#fde3ea', 2], grass: ['#5d8a3a', '#47702a', '#7dab52', 4], membrane: ['#23262b', '#2f343b', '#1a1c20', 2] };
  function skin(kind, w, h) {                              // draw the material, so nothing extra has to download
    var c = document.createElement('canvas'), g = c.getContext('2d'), i, k, f; c.width = w; c.height = h; f = F[kind] || F.mortar;
    if (kind === 'slabs') { g.fillStyle = '#6f6b64'; g.fillRect(0, 0, w, h); for (i = 0; i < 3; i++) for (k = 0; k < Math.max(1, h / w * 3); k++) { var v = 168 + rnd() * 34 | 0; g.fillStyle = 'rgb(' + v + ',' + (v - 5) + ',' + (v - 14) + ')'; g.fillRect(i * w / 3 + 3, k * w / 3 + 3, w / 3 - 6, Math.min(h, w / 3) - 6); } speck(900, 'rgba(60,55,48,.16)', 3); return c.toDataURL('image/jpeg', .8); }
    if (kind === 'timber') { g.fillStyle = '#b98650'; g.fillRect(0, 0, w, h); for (i = 0; i < h; i += 3) { g.strokeStyle = 'rgba(90,54,22,' + (.08 + rnd() * .3) + ')'; g.beginPath(); g.moveTo(0, i); g.bezierCurveTo(w * .3, i + rnd() * 9, w * .6, i - rnd() * 9, w, i); g.stroke(); } for (i = 1; i < 5; i++) { g.fillStyle = '#6d4722'; g.fillRect(0, i * h / 5, w, 3); } return c.toDataURL('image/jpeg', .8); }
    g.fillStyle = f[0]; g.fillRect(0, 0, w, h);
    if (kind === 'gravel') { for (i = 0; i < w * h / 150; i++) { var x = rnd() * w, y = rnd() * h, r = 5 + rnd() * 11, t = 95 + rnd() * 105 | 0; g.beginPath(); for (k = 0; k < 7; k++) { var a = k * .9 + rnd() * .3, q = r * (.75 + rnd() * .35); g.lineTo(x + Math.cos(a) * q, y + Math.sin(a) * q); } g.closePath(); g.fillStyle = 'rgb(' + t + ',' + (t - 4) + ',' + (t - 14) + ')'; g.fill(); g.strokeStyle = 'rgba(30,28,24,.6)'; g.stroke(); } }
    else { speck(w * h / 60, f[1], f[3]); speck(w * h / 90, f[2], f[3]); if (kind === 'soil') speck(60, '#8b7d6b', 9); if (kind === 'membrane') { g.strokeStyle = 'rgba(255,255,255,.09)'; for (i = -h; i < w; i += 14) { g.beginPath(); g.moveTo(i, 0); g.lineTo(i + h, h); g.moveTo(i + h, 0); g.lineTo(i, h); g.stroke(); } } }
    function speck(n, col, r) { g.fillStyle = col; for (var j = 0; j < n; j++) { g.beginPath(); g.arc(rnd() * w, rnd() * h, r * (.4 + rnd() * .8), 0, 7); g.fill(); } }
    return c.toDataURL('image/jpeg', .8);
  }
  var lays = api.items.map(function (it, i) {
    var d = el('div', 'cu-lay', '<i class="n"></i><i class="w"></i><i class="s"></i><i class="e"></i><i class="t"></i>'), kind = it.data.fill || 'mortar', side = skin(kind, 420, 80), top = it.img || skin(kind, 420, 420), turned = skin(kind, 80, 420);
    d.querySelectorAll('.s,.n').forEach(function (x) { x.style.backgroundImage = 'url("' + side + '")'; }); d.querySelectorAll('.e,.w').forEach(function (x) { x.style.backgroundImage = 'url("' + turned + '")'; }); d.lastChild.style.backgroundImage = 'url("' + top + '")';
    block.prepend(d); var li = el('li'), b = el('button'), s = el('span'); b.type = 'button'; s.append(text('span', '', it.text)); b.append(text('b', '', it.title), document.createTextNode(it.data.size || ''), s); b.onclick = function () { pick(on === i ? -1 : i); }; d.addEventListener('click', function () { pick(on === i ? -1 : i); }); li.append(b); list.append(li);
    return { d: d, b: b, t: +it.data.thick || 1, up: 0 };
  });
  function draw() {
    var unit = S * .105, gap = S * .3 * open, z = 0, total = lays.reduce(function (n, l) { return n + l.t * unit; }, 0) + gap * (lays.length - 1);
    block.style.transform = 'rotateX(' + tilt + 'deg) rotateZ(' + spin + 'deg)';
    for (var i = lays.length - 1; i >= 0; i--) { var l = lays[i]; z += l.t * unit; l.d.style.transform = 'translateZ(' + (z - total / 2 + l.up * S * .16).toFixed(1) + 'px)'; z += gap; }
  }
  var run = api.loop(function (dt) { var busy = Math.abs(goal - open) > .002; open = api.calm ? goal : open + (goal - open) * Math.min(1, dt * 5); lays.forEach(function (l, i) { var g = i <= on && on >= 0 ? 1 : 0; if (goal > .5) g *= .3; if (Math.abs(g - l.up) > .003) busy = true; l.up = api.calm ? g : l.up + (g - l.up) * Math.min(1, dt * 6); }); draw(); return busy; });
  function pick(i) { on = i; lays.forEach(function (l, n) { l.b.setAttribute('aria-expanded', n === i); l.d.classList.toggle('is-on', n === i); l.d.classList.toggle('is-dim', i >= 0 && n !== i); }); run.wake(); }
  api.drag(view, { move: function (s) { spin += s.mx * .4; draw(); } });
  api.size(view, function (w, h) { S = Math.min(w * .5, h * .43, 270); stage.style.setProperty('--cs', S + 'px'); lays.forEach(function (l) { l.d.style.setProperty('--th', l.t * S * .105 + 'px'); }); draw(); });
  var b = api.button('Pull it apart', function () { goal = goal ? 0 : 1; b.textContent = goal ? 'Put it back together' : 'Pull it apart'; run.wake(); }, { main: true });
  pick(-1); api.seen(function () { api.later(function () { goal = 1; b.textContent = 'Put it back together'; run.wake(); }, 600); });
} });
