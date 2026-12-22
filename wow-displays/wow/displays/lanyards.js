/* Name badges on lanyards. Best for: meet the team, speakers, tutors, stylists, a sports squad, a wedding party.
   On each <article>: data-role="Head gardener", data-ask="Ask me about" (small line on the back). The text goes on the back of the badge. */
Wow.add('lanyards', { mount: function (api) {
  var el = api.el, text = api.text, stage = api.stage, row = el('div', 'la-row'), n = api.items.length; stage.append(el('div', 'la-rail'), row);
  var tags = api.items.map(function (it, i) {
    var t = el('div', 'la-tag', '<svg class="la-cord" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><path vector-effect="non-scaling-stroke" d="M34 -4 50 101"/><path vector-effect="non-scaling-stroke" d="M66 -4 50 101"/></svg><div class="la-clip"></div>');
    var b = el('button', 'la-badge'), turn = el('span', 'la-turn'), f = el('span', 'la-f'), k = el('span', 'la-b'); b.type = 'button';
    f.append(api.photo(it), text('b', '', it.title), text('span', '', it.data.role || ''), el('i')); k.append(text('small', '', it.data.ask || 'Ask me about'), text('p', '', it.text)); turn.append(f, k); b.append(turn); t.append(b); row.append(t);
    b.setAttribute('aria-label', it.title + ', ' + (it.data.role || '') + '. Turn the badge over'); var o = { t: t, a: 0, v: 0, len: 300, hold: null };
    b.addEventListener('click', function () { var on = t.classList.toggle('is-over'); push(o, on ? 1.5 : -1.5); api.say(on ? it.text : it.title); });
    api.drag(t, { start: function (s, e) { var r = t.getBoundingClientRect(); s.cx = r.left + r.width / 2; s.top = row.getBoundingClientRect().top + (t.offsetTop - row.offsetTop); s.a0 = Math.atan2(s.x0 - s.cx, Math.max(60, s.y0 - s.top)); },
      move: function (s) { if (api.calm) return; o.hold = api.clamp(-(Math.atan2(s.x - s.cx, Math.max(60, s.y - s.top)) - s.a0), -1, 1); run.wake(); }, end: function (s) { if (o.hold !== null) { o.v = api.clamp(-s.vx * 3.2, -7, 7); o.hold = null; } run.wake(); } });
    return o;
  });
  function push(o, v) { if (api.calm) return; o.v += v; run.wake(); }
  var cols = 6;
  var run = api.loop(function (dt) {
    var busy = false;
    tags.forEach(function (o, i) {
      if (o.hold !== null) { o.v = (o.hold - o.a) / Math.max(dt, .008) * .3; o.a = o.hold; busy = true; }
      else { o.v += (-Math.sin(o.a) * (26 + i % 3 * 3) - o.v * .75) * dt; o.a += o.v * dt; }
      if (Math.abs(o.a) + Math.abs(o.v) > .003) busy = true;
    });
    for (var i = 0; i < n - 1; i++) { if (i % cols === cols - 1) continue; var a = tags[i], b = tags[i + 1]; if (b.a - a.a > .16) { var d = (b.a - a.a - .16) / 2; if (b.hold === null) b.a -= d * (a.hold === null ? 1 : 2); if (a.hold === null) a.a += d * (b.hold === null ? 1 : 2); var m = a.v; a.v = b.v * .8; b.v = m * .8; } }   // neighbours knock together
    tags.forEach(function (o) { o.t.style.transform = 'rotate(' + o.a.toFixed(4) + 'rad)'; }); return busy;
  });
  api.size(stage, function (w) { cols = w < 620 ? 2 : w < 980 ? 3 : Math.min(n, 6); row.style.setProperty('--la-n', cols); tags.forEach(function (o, i) { o.t.style.setProperty('--la-l', (w < 620 ? 74 : 112) + (i * 29 % 5) * (w < 620 ? 6 : 13) + 'px'); }); });
  var y = scrollY; api.on(window, 'scroll', function () { var d = api.clamp(scrollY - y, -50, 50); y = scrollY; if (api.visible) tags.forEach(function (o, i) { push(o, d * .0035 * (i % 2 ? 1 : -1)); }); }, { passive: true });
  api.on(row, 'pointermove', function (e) { if (e.pointerType === 'mouse' && !e.buttons && Math.abs(e.movementX) > 3) { var t = e.target.closest('.la-tag'), o = tags.filter(function (k) { return k.t === t; })[0]; if (o) push(o, api.clamp(-e.movementX, -25, 25) * .012); } });
  api.button('Turn them all over', function () { var on = !tags[0].t.classList.contains('is-over'); tags.forEach(function (o, i) { api.later(function () { o.t.classList.toggle('is-over', on); push(o, on ? 1 : -1); }, api.calm ? 0 : i * 90); }); }, { main: true });
  if (!api.calm) api.seen(function () { tags.forEach(function (o, i) { api.later(function () { push(o, i % 2 ? .6 : -.6); }, i * 80); }); });
} });
