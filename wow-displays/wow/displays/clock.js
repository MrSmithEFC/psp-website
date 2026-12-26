/* A day here. Best for: hotels, wedding venues, nurseries, spas, cafes, a day in the life.
   On each <article>: data-time="19:30" (24 hour). */
Wow.add('clock', { mount: function (api) {
  var el = api.el, text = api.text, stage = api.stage;
  var items = api.items.map(function (it) { var p = it.data.time.split(':'); it.h = +p[0] + p[1] / 60; return it; }).sort(function (a, b) { return a.h - b.h; });
  var pics = items.map(function (it) { var p = api.photo(it, 'ck-pic'); stage.append(p); return p; }), sky = el('div', 'ck-sky'), inn = el('div', 'ck-in'), face = el('div', 'ck-face'), note = el('div', 'ck-note'), time = text('time', '', ''), h3 = el('h3'), p = el('p');
  var ticks = '', i; for (i = 0; i < 60; i++) ticks += '<path d="M100 13v' + (i % 5 ? 4 : 9) + '" transform="rotate(' + i * 6 + ' 100 100)" stroke="var(--w-ink)" stroke-width="' + (i % 5 ? .8 : 2.2) + '"/>';
  for (i = 1; i < 13; i++) ticks += '<text x="' + (100 + 68 * Math.sin(i * Math.PI / 6)).toFixed(1) + '" y="' + (106 - 68 * Math.cos(i * Math.PI / 6)).toFixed(1) + '">' + i + '</text>';
  face.innerHTML = '<svg viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="var(--w-brand)"/><circle cx="100" cy="100" r="99" fill="none" stroke="#fff" stroke-opacity=".3" stroke-width="2"/><circle cx="100" cy="100" r="90" fill="var(--w-bg)"/>' + ticks + '<g class="spots"></g><path class="hh" d="M96 112 97.500 50l2.500-6 2.500 6L104 112z" fill="var(--w-ink)"/><path class="mh" d="M97 114 98.500 27l1.500-6 1.500 6L103 114z" fill="var(--w-title)"/><circle cx="100" cy="100" r="7" fill="var(--w-ink)"/><circle cx="100" cy="100" r="2.600" fill="var(--w-bg)"/></svg>';
  var spots = face.querySelector('.spots'), hh = face.querySelector('.hh'), mh = face.querySelector('.mh');
  items.forEach(function (it) { var c = document.createElementNS('http://www.w3.org/2000/svg', 'circle'), a = it.h * Math.PI / 6; c.setAttribute('cx', 100 + 49 * Math.sin(a)); c.setAttribute('cy', 100 - 49 * Math.cos(a)); c.setAttribute('r', 4); c.setAttribute('fill', 'var(--w-accent)'); c.setAttribute('stroke', 'var(--w-ink)'); spots.append(c); });
  note.append(time, h3, p); inn.append(note, face); stage.append(sky, inn);
  /* the light over the picture follows the hour: hour, red, green, blue, strength */
  var LIGHT = [[0, 38, 48, 110, .78], [5, 60, 66, 130, .7], [7, 255, 190, 150, .5], [9, 255, 240, 220, .15], [13, 255, 255, 255, 0], [17, 255, 225, 180, .3], [19.5, 255, 160, 110, .5], [21, 96, 84, 160, .55], [24, 38, 48, 110, .78]];
  var h = items[0].h, goal = null, shown = -1, lo = items[0].h - .5, hi = Math.min(23.98, items[items.length - 1].h + 1);
  function draw() {
    hh.setAttribute('transform', 'rotate(' + h * 30 % 360 + ' 100 100)'); mh.setAttribute('transform', 'rotate(' + h * 360 % 360 + ' 100 100)');
    var m = Math.round(h * 60 / 5) * 5, H = Math.floor(m / 60) % 24; time.textContent = (H % 12 || 12) + ':' + String(m % 60).padStart(2, '0') + (H < 12 ? ' am' : ' pm');
    var k = 0; while (k < LIGHT.length - 2 && LIGHT[k + 1][0] < h) k++; var a = LIGHT[k], b = LIGHT[k + 1], t = (h - a[0]) / (b[0] - a[0]), q = a.map(function (v, n) { return v + (b[n] - v) * t; }); sky.style.background = 'rgba(' + Math.round(q[1]) + ',' + Math.round(q[2]) + ',' + Math.round(q[3]) + ',' + q[4].toFixed(2) + ')';
    var n = 0; items.forEach(function (it, j) { if (h >= it.h - .26) n = j; });
    if (n !== shown) { shown = n; pics.forEach(function (x, j) { x.classList.toggle('is-on', j === n); }); h3.textContent = items[n].title; p.textContent = items[n].text; if (goal === null) api.say(items[n].title); }
  }
  var run = api.loop(function (dt) { if (goal === null) return false; var d = goal - h; h += api.clamp(d * 4, -4.5, 4.5) * dt; if (api.calm || Math.abs(d) < .012) { h = goal; goal = null; } draw(); return goal !== null; });
  function to(n) { goal = items[(n + items.length) % items.length].h; api.say(items[(n + items.length) % items.length].title); if (api.calm) { h = goal; goal = null; draw(); } else run.wake(); }
  api.drag(face, {
    start: function (s) { var r = face.getBoundingClientRect(); s.cx = r.left + r.width / 2; s.cy = r.top + r.height / 2; s.a = Math.atan2(s.y0 - s.cy, s.x0 - s.cx); goal = null; },
    move: function (s) { var a = Math.atan2(s.y - s.cy, s.x - s.cx), d = a - s.a; if (d > Math.PI) d -= 2 * Math.PI; if (d < -Math.PI) d += 2 * Math.PI; s.a = a; h = api.clamp(h + d * 6 / Math.PI, lo, hi); draw(); },
    end: function (s) { if (!s.moved) to(shown + 1); }
  }, true);
  api.button('Earlier', function () { to(shown - 1); }, { icon: 'prev' }); api.button('What happens next?', function () { to(shown + 1); }, { main: true }); api.button('Later', function () { to(shown + 1); }, { icon: 'next' });
  h = Math.max(0, items[0].h - (api.calm ? 0 : 1.5)); lo = Math.min(lo, items[0].h - 1.5); draw(); api.seen(function () { to(0); });
} });
