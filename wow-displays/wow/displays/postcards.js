/* Postcards. Best for: travel, holiday homes, tours, personal sites, reviews (one kind word on the back of each).
   On each <article>: data-date="14 JUN", data-to="Everyone|at home". The text is the handwritten message. */
Wow.add('postcards', { mount: function (api) {
  var el = api.el, text = api.text, stage = api.stage, order = api.items.map(function (_, i) { return i; }), busy = false;
  var cards = api.items.map(function (it, i) {
    var c = el('div', 'pc-card'), n = el('div', 'pc-in'), f = el('div', 'pc-f'), b = el('div', 'pc-b'), r = el('div', 'pc-r'), st = el('div', 'pc-st');
    f.append(api.photo(it), text('b', '', it.title)); st.append(api.photo(it)); r.append(st);
    var pm = el('div', 'pc-pm', '<svg viewBox="0 0 150 70" fill="none" stroke="currentColor" stroke-width="2"><circle cx="35" cy="35" r="31"/><circle cx="35" cy="35" r="20"/><path d="M68 20c14-6 20 6 34 0s20 6 40 0M70 31c14-6 20 6 34 0s20 6 40 0M70 42c14-6 20 6 34 0s20 6 40 0M66 53c14-6 20 6 34 0s20 6 40 0"/></svg>');
    var d = document.createElementNS('http://www.w3.org/2000/svg', 'text'); d.setAttribute('x', 35); d.setAttribute('y', 39); d.setAttribute('text-anchor', 'middle'); d.setAttribute('stroke', 'none'); d.setAttribute('textLength', 34); d.setAttribute('lengthAdjust', 'spacingAndGlyphs'); d.textContent = it.data.date || ''; if (it.data.date) pm.firstChild.append(d); r.append(pm);
    (it.data.to || '').split('|').forEach(function (l) { r.append(text('span', '', l)); });
    b.append(text('p', '', it.text), r); n.append(f, b); c.append(n); stage.append(c);
    return { c: c, a: ((i * 47) % 13 - 6) * .9, ox: ((i * 31) % 11 - 5) * 2.4, oy: ((i * 23) % 9 - 4) * 2.2 };
  });
  function pose(k, x, y, a, lift) { k.c.style.transform = 'translate(-50%,-50%) translate(' + x + 'px,' + y + 'px) rotate(' + a + 'deg) scale(' + (lift || 1) + ')'; }
  function pile(ms) { order.forEach(function (n, d) { var k = cards[n], top = d === 0; k.c.style.transition = ms ? 'transform ' + ms + 'ms cubic-bezier(.3,.7,.2,1)' : 'none'; k.c.style.zIndex = 50 - d; k.c.setAttribute('aria-hidden', !top); pose(k, top ? 0 : k.ox, top ? 0 : k.oy, top ? k.a * .25 : k.a); if (!top) k.c.classList.remove('is-over'); }); flipB.textContent = 'Turn it over'; api.say(api.items[order[0]].title); }
  function next(vx, vy) {
    if (busy) return; busy = true; var k = cards[order[0]], s = vx < 0 ? -1 : 1; k.c.style.transition = 'transform ' + (api.calm ? 1 : 420) + 'ms cubic-bezier(.3,.6,.5,1)'; pose(k, s * stage.clientWidth * .78, (vy || 0) * 130, s * 24);
    api.later(function () { order.push(order.shift()); pile(520); busy = false; }, api.calm ? 1 : 330);
  }
  function prev() { if (busy) return; order.unshift(order.pop()); var k = cards[order[0]]; k.c.style.transition = 'none'; k.c.style.zIndex = 60; pose(k, -stage.clientWidth * .78, 0, -24); void k.c.offsetWidth; pile(520); }
  function flip() { var k = cards[order[0]].c, on = k.classList.toggle('is-over'); flipB.textContent = on ? 'Back to the picture' : 'Turn it over'; if (on) api.say(api.items[order[0]].text); }
  api.drag(stage, {
    when: function (e) { return !busy && e.target.closest('.pc-card') === cards[order[0]].c; },
    move: function (s) { var k = cards[order[0]]; k.c.style.transition = 'none'; pose(k, s.dx, s.dy * .5, k.a * .25 + s.dx * .035, 1.02); },
    end: function (s) { if (!s.moved) return flip(); if (Math.abs(s.dx) > 90 || Math.abs(s.vx) > .5) next(s.vx || s.dx, s.vy); else pile(400); }
  });
  api.button('Previous card', prev, { icon: 'prev' }); var flipB = api.button('Turn it over', flip, { main: true }); api.button('Next card', function () { next(1, -.3); }, { icon: 'next' }); pile(0);
  if (!api.calm) api.seen(function () { order.forEach(function (n, d) { var k = cards[n]; k.c.style.transition = 'none'; pose(k, (d % 2 ? 1 : -1) * stage.clientWidth, -60, d % 2 ? 40 : -40); }); void stage.offsetWidth; order.slice().reverse().forEach(function (n, i) { var k = cards[n]; api.later(function () { if (busy) return; var top = n === order[0]; k.c.style.transition = 'transform .7s cubic-bezier(.2,.8,.25,1)'; pose(k, top ? 0 : k.ox, top ? 0 : k.oy, top ? k.a * .25 : k.a); }, i * 130); }); });
} });
