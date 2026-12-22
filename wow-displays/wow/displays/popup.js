/* The pop-up book. Best for: charities, children's services, village groups, a family story, "how it began".
   Each item is one spread: its photo stands at the back, and cut-paper shapes in the site's colours stand in front.
   On each <article>: data-scene="houses|trees|flowers|water". */
Wow.add('popup', { mount: function (api) {
  var el = api.el, stage = api.stage, items = api.items, book = el('div', 'pu-book'), say = el('div', 'pu-say'), now = 0, busy = false, c = api.colours, W = [255, 255, 255], K = [24, 24, 30];
  book.append(el('div', 'pu-cover'), el('div', 'pu-flat', '<div class="pu-half is-l"></div><div class="pu-half is-r"></div>')); stage.append(book); stage.after(say); api.off(function () { say.remove(); });
  var base = api.contrast(c.brand, W) < 2.2 ? api.mix(c.brand, K, .3) : c.brand, A = api.css(api.mix(base, W, .5)), B = api.css(api.mix(base, W, .2)), C = api.css(base), D = api.css(api.mix(base, K, .4)), Y = api.css(c.accent), P = '#fffaf0';
  function hills(col, a, b) { return '<path d="M0 ' + b + 'Q120 ' + a + ' 260 ' + (a + 22) + 'T520 ' + (a + 8) + 'T840 ' + (b - 14) + 'V200H0z" fill="' + col + '"/>'; }
  function many(n, f) { var s = '', i; for (i = 0; i < n; i++) s += f(i, (i * 137 % 100) / 100); return s; }
  function tree(x, y, s, a, b) { return '<g transform="translate(' + x + ' ' + y + ') scale(' + s + ')"><path d="M-5 0h10v-40H-5z" fill="' + D + '"/><path d="M0-128c30 8 46 34 38 58S14-26 0-26s-32-20-38-44 8-50 38-58z" fill="' + a + '"/><path d="M0-128c30 8 46 34 38 58S14-26 0-26z" fill="' + b + '"/></g>'; }
  function pine(x, y, s, a, b) { return '<g transform="translate(' + x + ' ' + y + ') scale(' + s + ')"><path d="M-5 0h10v-22H-5z" fill="' + D + '"/><path d="M0-150 26-96H12l28 44H18l28 34h-92l28-34h-22l28-44h-14z" fill="' + a + '"/><path d="M0-150 26-96H12l28 44H18l28 34H0z" fill="' + b + '"/></g>'; }
  function house(x, y, s, w, r) { return '<g transform="translate(' + x + ' ' + y + ') scale(' + s + ')"><path d="M-46 0v-68h92V0z" fill="' + w + '"/><path d="M-56-64 0-116l56 52z" fill="' + r + '"/><path d="M22-108h14v24L22-98z" fill="' + r + '"/><path d="M-11 0v-34h22V0z" fill="' + D + '"/><path d="M-36-52h18v18h-18zM18-52h18v18H18z" fill="' + Y + '"/><path d="M-27-52v18M-36-43h18M27-52v18M18-43h18" stroke="' + D + '" stroke-width="2"/></g>'; }
  function flower(x, y, s, a) { return '<g transform="translate(' + x + ' ' + y + ') scale(' + s + ')"><path d="M0 0C-4-26 4-42 0-66" stroke="' + D + '" stroke-width="5" fill="none"/><path d="M0-20c14-16 26-14 30-12-6 12-16 16-30 12zM0-30c-14-16-26-14-30-12 6 12 16 16 30 12z" fill="' + B + '"/>' + many(6, function (i) { return '<ellipse cx="0" cy="-84" rx="9" ry="17" transform="rotate(' + i * 60 + ' 0 -68)" fill="' + a + '"/>'; }) + '<circle cx="0" cy="-68" r="9" fill="' + (a === Y ? P : Y) + '"/></g>'; }
  function wave(col, y) { return '<path d="M0 ' + y + many(14, function () { return 'q15-26 30-8 14 14 30 8'; }) + 'V200H0z" fill="' + col + '"/>'; }
  var SCENES = {
    houses: [hills(A, 70, 120), hills(B, 118, 150) + house(170, 140, 1.02, P, C) + house(660, 142, 1.12, P, D) + tree(560, 144, .7, B, C) + tree(276, 142, .62, C, D), house(70, 196, 1.1, P, D) + tree(770, 196, 1, C, D) + '<path d="M130 200v-26h560v26" fill="none" stroke="' + P + '" stroke-width="7"/>' + many(23, function (i) { return '<path d="M' + (136 + i * 25) + ' 200v-36l6-8 6 8v36z" fill="' + P + '"/>'; })],
    trees: [hills(A, 60, 110) + pine(90, 118, .7, B, C) + pine(740, 124, .75, B, C), hills(B, 110, 148) + tree(140, 150, 1.05, C, D) + tree(700, 150, 1.12, C, D) + pine(230, 152, .66, D, D), hills(D, 166, 180) + tree(44, 190, 1.24, B, C) + tree(806, 190, 1.2, B, C)],
    flowers: [hills(A, 80, 124) + tree(110, 130, .8, B, C) + tree(735, 134, .9, B, C), hills(B, 128, 156) + many(9, function (i, r) { return flower(60 + i * 92, 168 + r * 12, .78 + r * .3, i % 2 ? P : Y); }), hills(C, 168, 180) + many(11, function (i, r) { return i > 3 && i < 7 ? '' : flower(24 + i * 80, 200, 1 + r * .5, i % 2 ? Y : A); })],
    water: [hills(A, 80, 118), wave(B, 138) + '<g transform="translate(650 146)"><path d="M-58 0h116l-20 30h-76z" fill="' + D + '"/><path d="M-4-4v-112l56 100z" fill="' + P + '"/><path d="M-12-6v-88l-40 80z" fill="' + Y + '"/></g>', wave(C, 172) + '<g transform="translate(130 172) scale(.8)"><path d="M-58 0h116l-20 30h-76z" fill="' + D + '"/><path d="M-4-4v-112l56 100z" fill="' + P + '"/><path d="M-12-6v-88l-40 80z" fill="' + A + '"/></g>']
  };
  var lays = [];
  function raise(it) {
    lays.forEach(function (l) { l.remove(); }); var sc = SCENES[it.data.scene] || SCENES.trees; lays = [];
    [['pic', -200, 430], [0, -110, 250], [1, 6, 240], [2, 128, 215]].forEach(function (d, i) { if (d[0] === 'pic' && !it.img) return; var l = el('div', 'pu-lay'); l.style.setProperty('--y', d[1] + 'px'); l.style.setProperty('--h', d[2] + 'px'); l.style.setProperty('--dl', i * .09 + 's'); if (d[0] === 'pic') { var p = el('div', 'pu-pic'); p.append(api.photo(it)); l.append(p); } else l.innerHTML = '<svg viewBox="0 0 840 200" preserveAspectRatio="xMidYMax meet">' + sc[d[0]] + '</svg>'; book.append(l); lays.push(l); });
    say.replaceChildren(api.text('b', '', it.title), document.createTextNode(it.text)); void stage.offsetWidth;
  }
  function go(by) {
    if (busy) return; busy = true; now = (now + by + items.length) % items.length; stage.classList.remove('pu-up');
    api.later(function () { lays.forEach(function (l) { l.remove(); }); var t = el('div', 'pu-turn' + (by < 0 ? ' is-back' : '')); book.append(t); api.later(function () { t.remove(); raise(items[now]); stage.classList.add('pu-up'); busy = false; api.say(items[now].title); }, api.calm ? 1 : 760); }, api.calm ? 1 : 620);
  }
  api.size(stage, function (w, h) { stage.style.setProperty('--ps', Math.min(1.15, w / 1010, h / 590).toFixed(3)); });
  api.drag(stage, { move: function (s) { if (!api.calm) { book.style.transition = 'none'; stage.style.setProperty('--pz', api.clamp(s.dx * .06, -16, 16) + 'deg'); } }, end: function (s) { if (!s.moved) return go(1); book.style.transition = 'transform .7s cubic-bezier(.3,1.4,.5,1)'; stage.style.setProperty('--pz', '0deg'); if (Math.abs(s.vx) > .7) go(s.vx < 0 ? 1 : -1); } });
  if (!api.calm) api.on(stage, 'pointermove', function (e) { if (e.pointerType === 'mouse' && !e.buttons) { var r = stage.getBoundingClientRect(); book.style.transition = 'transform .4s ease-out'; stage.style.setProperty('--pz', ((e.clientX - r.left) / r.width - .5) * -9 + 'deg'); } });
  api.button('Page before', function () { go(-1); }, { icon: 'prev' }); api.button('Turn the page', function () { go(1); }, { main: true }); api.button('Next page', function () { go(1); }, { icon: 'next' });
  raise(items[0]); api.seen(function () { api.later(function () { stage.classList.add('pu-up'); }, 450); });
} });
