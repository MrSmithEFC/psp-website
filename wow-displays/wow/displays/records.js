/* The record player. Best for: bands, DJs, bars, wedding music, cafes, "our story in six songs", a favourite things page.
   Each item is one record: its photo is the sleeve and the label. On each <article>: data-side="Side A, track 1". */
Wow.add('records', { mount: function (api) {
  var el = api.el, stage = api.stage, items = api.items, n = items.length, deck = el('div', 're-deck'), plate = el('div', 're-plate'), disc = el('div', 're-disc'), arm = el('div', 're-arm'), words = el('div', 're-words'), crate = el('div', 're-crate'), label = null, now = -1, a = 0, speed = 0, want = 0, held = false, beat = 0, step = 0;
  arm.innerHTML = '<svg viewBox="0 0 100 420" preserveAspectRatio="xMidYMin meet" aria-hidden="true"><circle cx="62" cy="62" r="33" fill="#3a3e46"/><circle cx="62" cy="62" r="24" fill="#c9ced4"/><rect x="50" y="4" width="24" height="34" rx="5" fill="#2b2e34"/><path d="M62 40V250q0 40-26 74" stroke="#dfe3e7" stroke-width="9" fill="none" stroke-linecap="round"/><path d="M59 44V250" stroke="#fff" stroke-width="2.500"/><path d="m44 312-26 44 20 12 24-46z" fill="#2b2e34"/><circle cx="62" cy="62" r="10" fill="#6d747c"/></svg>';
  deck.append(plate, disc, el('div', 're-shine'), arm, el('div', 're-knob')); crate.style.setProperty('--n', n); stage.append(deck, words, crate); disc.style.visibility = 'hidden';
  var sleeves = items.map(function (it, i) { var b = el('button', 're-sleeve'); b.type = 'button'; b.style.setProperty('--i', i); if (it.img) b.append(api.photo(it)); b.append(api.text('span', '', it.title)); b.setAttribute('aria-label', 'Play ' + it.title); b.onclick = function () { play(i); }; crate.append(b); return b; });
  function swing(deg) { arm.style.transform = 'rotate(' + deg + 'deg)'; }
  function play(i) {
    if (i === now) { want = want ? 0 : 1; swing(want ? 15 : -12); main.textContent = want ? 'Lift the needle' : 'Drop the needle'; run.wake(); return; }
    var first = now < 0, from = sleeves[i].getBoundingClientRect(); now = i; sleeves.forEach(function (s, k) { s.classList.toggle('is-on', k === i); s.setAttribute('aria-pressed', k === i); }); want = 0; swing(-12); main.textContent = 'Lift the needle';
    words.replaceChildren(api.text('small', '', items[i].data.side || 'Now playing'), api.text('b', '', items[i].title), document.createTextNode(items[i].text)); api.say(items[i].title + '. ' + items[i].text);
    api.later(function () {
      if (now !== i) return; if (label) label.remove(); if (items[i].img) disc.append(label = api.photo(items[i])); disc.style.visibility = ''; var to = disc.getBoundingClientRect(), k = from.width / to.width;
      if (!api.calm) disc.animate([{ translate: (from.left + from.width / 2 - to.left - to.width / 2) + 'px ' + (from.top + from.height / 2 - to.top - to.height / 2) + 'px', scale: k * .9 }, { translate: '0 -14px', scale: 1.05, offset: .8 }, { translate: '0 0', scale: 1 }], { duration: 750, easing: 'cubic-bezier(.4,0,.3,1)' });
      api.later(function () { if (now !== i) return; want = 1; swing(15); step = 0; beat = .9; sound.click(.2, 500, .12); run.wake(); }, api.calm ? 1 : 800);
    }, first || api.calm ? 1 : 420);
  }
  var SCALE = [261.6, 293.7, 329.6, 392, 440, 523.3, 587.3, 659.3], run = api.loop(function (dt) {
    if (api.calm) return false; if (!held) { speed += ((want ? 200 : 0) - speed) * Math.min(1, dt * 2.2); a += speed * dt; } disc.style.transform = 'rotate(' + a.toFixed(2) + 'deg)';
    if (want && !held && (beat -= dt) < 0) { beat = .27; var k = (step * (now * 2 + 3) + now * 3) % 8; if (step++ % 4 !== 3) sound.note(SCALE[k], .09, .7); if (step % 8 === 1) sound.note(SCALE[now % 5] / 2, .12, 1.4); }
    return want || held || speed > .5;
  });
  api.drag(disc, { start: function (s) { var r = plate.getBoundingClientRect(); s.cx = r.left + r.width / 2; s.cy = r.top + r.height / 2; s.w = Math.atan2(s.y0 - s.cy, s.x0 - s.cx); }, move: function (s) { held = true; var w = Math.atan2(s.y - s.cy, s.x - s.cx), d = (w - s.w) * 180 / Math.PI; if (d > 180) d -= 360; if (d < -180) d += 360; s.w = w; a += d; speed = api.clamp(d * 40, -900, 900); sound.click(Math.min(.2, Math.abs(d) * .02), 700 + Math.abs(d) * 90, .04); run.wake(); }, end: function (s) { held = false; if (!s.moved) play(now); run.wake(); } }, true);
  api.size(stage, function (w, h) { var small = w <= 700; stage.style.setProperty('--dw', Math.min(small ? w * .84 : w * .46, (h * (small ? .5 : .66)) / .8, 560) + 'px'); stage.style.setProperty('--sw', Math.min(small ? 150 : 200, w * .34) + 'px'); });
  swing(-12); api.button('Record before', function () { play((now - 1 + n) % n); }, { icon: 'prev' }); var main = api.button('Drop the needle', function () { play(Math.max(0, now)); }, { main: true }); api.button('Next record', function () { play((now + 1) % n); }, { icon: 'next' }); var sound = api.sound();
  api.seen(function () { api.later(function () { if (now < 0) play(0); }, 700); });
} });
