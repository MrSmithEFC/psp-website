/* The turning billboard. Best for: builders, car dealers, estate agents, events, any bold home page.
   Each item is one full picture. On the section: data-seconds="5". */
Wow.add('billboard', { mount: function (api) {
  var stage = api.stage, items = api.items.filter(function (i) { return i.img; }), wrap = api.el('div', 'bb-slats'), panel = api.el('div', 'bb-panel');
  var note = api.el('p'), slats = [], at = 0, step = 0, W = 0, H = 0, w = 0, n = 0, dims = [], held = 0;
  panel.append(api.text('h2', '', api.heading), note); stage.append(wrap, panel);
  items.forEach(function (it, i) { api.ready(it.img).then(function (im) { dims[i] = im.width / im.height; if (i === at) faces(step, at); }); });

  function build() {
    if (!W) return; wrap.textContent = ''; slats = []; n = W < 560 ? 6 : W < 1000 ? 9 : 13; w = W / n;
    for (var i = 0; i < n; i++) {
      var s = api.el('div', 'bb-slat', '<i></i><i></i><i></i>'), depth = w / (2 * Math.sqrt(3)); s.style.width = w + 'px'; s.depth = depth;
      for (var f = 0; f < 3; f++) s.children[f].style.transform = 'rotateY(' + f * 120 + 'deg) translateZ(' + (depth - .3) + 'px)';
      s.style.transitionDelay = Math.abs(i - (n - 1) / 2) * 45 + 'ms'; wrap.append(s); slats.push(s);
    }
    faces(step, at); pose(0);
  }
  function faces(st, item) {                              // paint one side of every slat with its strip of the photo
    var ar = dims[item]; if (!ar || !w) return; var iw = Math.max(W, H * ar), ih = iw / ar;
    slats.forEach(function (s, i) { var f = s.children[((st % 3) + 3) % 3]; f.style.backgroundImage = 'url("' + items[item].img + '")'; f.style.backgroundSize = iw + 'px ' + ih + 'px'; f.style.backgroundPosition = (-(iw - W) / 2 - i * w) + 'px ' + (-(ih - H) / 2) + 'px'; });
  }
  function pose(lean) { slats.forEach(function (s, i) { s.style.transform = 'translateZ(' + -s.depth + 'px) rotateY(' + (-step * 120 + (typeof lean === 'function' ? lean(i) : lean)) + 'deg)'; }); }
  function words() { note.replaceChildren(api.text('b', '', items[at].title), document.createTextNode(items[at].text)); }
  function go(by) { at = (at + by + items.length) % items.length; step += by; faces(step, at); requestAnimationFrame(function () { pose(0); }); words(); }
  api.size(stage, function (a, b) { if (Math.abs(a - W) > 1 || Math.abs(b - H) > 1) { W = a; H = b; build(); } });

  var auto = api.every((+api.options.seconds || 5) * 1000, function () { go(1); });
  function mine(by) { if (auto.on) toggle(); go(by); api.say(items[at].title); }
  api.drag(stage, {                                       // pull sideways and the slats follow your finger
    start: function () { var next = (at + 1) % items.length, prev = (at - 1 + items.length) % items.length; faces(step + 1, next); faces(step - 1, prev); },
    move: function (s) { held = api.clamp(s.dx / W * 150, -119, 119); slats.forEach(function (e) { e.style.transitionDuration = '.12s'; }); pose(function (i) { return held * (.75 + .5 * (held < 0 ? i : n - i) / n); }); },
    end: function (s) { slats.forEach(function (e) { e.style.transitionDuration = ''; }); if (!s.moved) return; if (Math.abs(held) > 28 || Math.abs(s.vx) > .5) mine(held < 0 ? 1 : -1); else pose(0); held = 0; }
  });
  api.button('Back', function () { mine(-1); }, { icon: 'prev' });
  var t = api.button('Pause', toggle, { icon: 'pause' });
  function toggle() { auto.on ? auto.stop() : auto.start(); face(); }
  function face() { t.innerHTML = api.icons[auto.on ? 'pause' : 'play']; t.setAttribute('aria-label', auto.on ? 'Pause' : 'Play'); }
  api.button('Next', function () { mine(1); }, { icon: 'next' }); face(); words();
} });
