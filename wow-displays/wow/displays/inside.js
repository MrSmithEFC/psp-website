/* Step inside the word. Best for: hotels, holiday lets, venues, estate agents, a new home page for anyone.
   On the section: data-word="STAY" (3 to 7 letters looks best). Uses the first item's photo; more items = more rooms to step into. */
Wow.add('inside', { mount: function (api) {
  var stage = api.stage, it = api.items[0], word = (api.options.word || api.heading || 'HELLO').toUpperCase();
  var pic = api.photo(it), c = api.el('canvas'), x = c.getContext('2d'), sub = api.root.querySelector('.wow-head p');
  var line = api.text('div', 'in-line', sub ? sub.textContent : ''), room = api.el('div', 'in-room');
  room.append(api.text('h2', '', it.title || api.heading), api.text('p', '', it.text));
  if (it.link) { var a = api.text('a', 'wow-btn is-main', it.link.text); a.href = it.link.href; a.style.cssText = 'margin-top:18px;text-decoration:none'; room.append(a); }
  stage.append(pic, c, line, room);
  var W = 0, H = 0, d = 1, p = 0, goal = 0, font = '', size = 100, aim = { x: 0, y: 0 }, col = api.css(api.colours.brand), px = 0, py = 0;

  function setup() {
    if (!W) return;
    var face = getComputedStyle(room.firstChild).fontFamily; size = 200;
    font = function (s) { return '900 ' + s + 'px ' + face; }; x.font = font(200);
    size = Math.min(200 * W * .92 / x.measureText(word).width, H * .8);
    /* find the thickest part of a letter near the middle: that is the doorway */
    var k = 260 / W, t = document.createElement('canvas'); t.width = 260; t.height = Math.max(1, Math.round(H * k)); var g = t.getContext('2d', { willReadFrequently: true });
    g.font = font(size * k); g.textAlign = 'center'; g.textBaseline = 'middle'; g.fillText(word, 130, t.height / 2 + size * k * .04);
    var data = g.getImageData(0, 0, t.width, t.height).data, best = -1;
    function solid(X, Y) { return X >= 0 && Y >= 0 && X < t.width && Y < t.height && data[(Y * t.width + X) * 4 + 3] > 140; }
    for (var Y = 0; Y < t.height; Y += 2) for (var X = 0; X < t.width; X += 2) {
      if (!solid(X, Y)) continue; var r = 1;
      while (r < 40 && solid(X + r, Y) && solid(X - r, Y) && solid(X, Y + r) && solid(X, Y - r) && solid(X + (r * .7 | 0), Y + (r * .7 | 0)) && solid(X - (r * .7 | 0), Y - (r * .7 | 0))) r++;
      var score = r - Math.abs(X - 130) / 60 - Math.abs(Y - t.height / 2) / 60; if (score > best) { best = score; aim = { x: X / k, y: Y / k }; }
    }
    draw();
  }
  function draw() {
    if (!W || !font) return;
    var e = p * p * p, z = Math.pow(140, e), t = Math.min(1, p * 1.25);
    x.setTransform(d, 0, 0, d, 0, 0); x.globalCompositeOperation = 'source-over'; x.clearRect(0, 0, W, H); if (p >= 1) return;
    x.fillStyle = col; x.fillRect(0, 0, W, H); x.globalCompositeOperation = 'destination-out';
    var cx = aim.x + (W / 2 - aim.x) * t, cy = aim.y + (H / 2 - aim.y) * t;
    x.translate(cx, cy); x.scale(z, z); x.translate(-aim.x, -aim.y);
    x.font = font(size); x.textAlign = 'center'; x.textBaseline = 'middle'; x.fillText(word, W / 2, H / 2 + size * .04);
    x.setTransform(d, 0, 0, d, 0, 0); if (p > .9) { x.globalAlpha = (p - .9) * 10; x.fillRect(0, 0, W, H); x.globalAlpha = 1; }
  }
  var run = api.loop(function (dt) {
    if (p === goal) return false;
    p = api.calm ? goal : goal > p ? Math.min(1, p + dt / 1.7) : Math.max(0, p - dt / 1.2);
    pic.style.transform = 'translate(' + px + 'px,' + py + 'px) scale(' + (1.18 - .18 * p) + ')'; draw(); stage.classList.toggle('in-in', goal === 1 && p > .8);
  });
  api.size(stage, function (w, h) { d = Math.min(devicePixelRatio || 1, 2); W = w; H = h; c.width = w * d; c.height = h * d; setup(); });
  document.fonts.ready.then(setup); document.fonts.load('900 40px ' + (getComputedStyle(room.firstChild).fontFamily), word).then(setup, function () {});
  api.on(stage, 'pointermove', function (e) { if (e.pointerType !== 'mouse' || api.calm) return; var r = stage.getBoundingClientRect(); px = -((e.clientX - r.left) / r.width - .5) * 26; py = -((e.clientY - r.top) / r.height - .5) * 18; pic.style.transform = 'translate(' + px + 'px,' + py + 'px) scale(' + (1.18 - .18 * p) + ')'; });
  pic.style.transform = 'scale(1.18)';
  var b = api.button('Step inside', flip, { main: true });
  function flip() { goal = goal ? 0 : 1; b.textContent = goal ? 'Step back out' : 'Step inside'; if (!goal) stage.classList.remove('in-in'); else api.say(it.title); run.wake(); }
  api.on(stage, 'click', function (e) { if (!e.target.closest('a')) flip(); });
} });
