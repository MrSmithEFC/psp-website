/* PSP Wow displays: the small engine every display shares.

   One line on a website turns every display on that page on:
     <script src="wow/wow.js" defer></script>

   A display is ordinary words and photos, so it still reads properly if the effect can't run:
     <section class="wow" data-wow="doors">
       <header class="wow-head"><h2>Choose your room</h2></header>
       <div class="wow-items">
         <article><img src="room.jpg" alt="..."><h3>The Loft</h3><p>...</p></article>
       </div>
     </section>

   Only the displays a page uses are downloaded: wow/displays/<name>.js and <name>.css. */
(function () {
  'use strict';
  if (window.Wow) return;

  var base = (document.currentScript && document.currentScript.src || '').replace(/[^/]*$/, '');
  var kinds = {}, loading = {}, live = new Map();
  var calmQuery = matchMedia('(prefers-reduced-motion: reduce)');

  /* ---------- little helpers the displays use ---------- */
  function el(tag, cls, html) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (html !== undefined) e.innerHTML = html;          // fixed markup from the display's own code only
    return e;
  }
  function text(tag, cls, words) { var e = document.createElement(tag); if (cls) e.className = cls; e.textContent = words || ''; return e; }
  function photo(item, cls) {
    var i = new Image(); if (cls) i.className = cls;
    i.decoding = 'async'; i.draggable = false; i.alt = ''; i.src = item.img; return i;
  }
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
  var ICONS = {
    prev: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>',
    next: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>',
    pause: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>',
    play: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5l11 7-11 7z"/></svg>'
  };

  /* ---------- colour: keep every word readable on whatever palette the site has ---------- */
  var probe;
  function rgb(root, value) {
    if (!probe) { probe = document.createElement('canvas'); probe.width = probe.height = 1; probe = probe.getContext('2d', { willReadFrequently: true }); }
    var s = document.createElement('i'); s.style.color = value; s.style.display = 'none'; root.appendChild(s);
    var c = getComputedStyle(s).color; s.remove();
    probe.clearRect(0, 0, 1, 1); probe.fillStyle = '#000'; probe.fillStyle = c; probe.fillRect(0, 0, 1, 1);
    return Array.prototype.slice.call(probe.getImageData(0, 0, 1, 1).data, 0, 3);
  }
  function lum(c) { var a = c.map(function (v) { v /= 255; return v <= .03928 ? v / 12.92 : Math.pow((v + .055) / 1.055, 2.4); }); return .2126 * a[0] + .7152 * a[1] + .0722 * a[2]; }
  function contrast(a, b) { var x = lum(a), y = lum(b); return (Math.max(x, y) + .05) / (Math.min(x, y) + .05); }
  function mix(a, b, t) { return a.map(function (v, i) { return Math.round(v + (b[i] - v) * t); }); }
  function css(c) { return 'rgb(' + c.join(',') + ')'; }
  function ink(on) { return contrast(on, [255, 255, 255]) >= contrast(on, [20, 20, 24]) ? [255, 255, 255] : [20, 20, 24]; }

  function colours(root) {
    var c = {
      bg: rgb(root, 'var(--w-bg)'), ink: rgb(root, 'var(--w-ink)'), brand: rgb(root, 'var(--w-brand)'),
      accent: rgb(root, 'var(--w-accent)'), panel: rgb(root, 'var(--w-panel)')
    };
    c.onBrand = ink(c.brand); c.onAccent = ink(c.accent);
    c.title = contrast(c.brand, c.bg) >= 4.5 ? c.brand : c.ink;
    c.dark = lum(c.bg) < .2;
    root.style.setProperty('--w-on-brand', css(c.onBrand));
    root.style.setProperty('--w-on-accent', css(c.onAccent));
    root.style.setProperty('--w-title', css(c.title));
    root.classList.toggle('is-dark', c.dark);
    return c;
  }

  /* ---------- starting one display ---------- */
  function read(root) {
    return Array.prototype.map.call(root.querySelectorAll('.wow-items > *'), function (n, i) {
      var img = n.querySelector('img'), h = n.querySelector('h1,h2,h3,h4'), a = n.querySelector('a[href]');
      return {
        i: i, node: n, imgs: Array.prototype.map.call(n.querySelectorAll('img'), function (m) { return { src: m.currentSrc || m.src, alt: m.alt }; }), img: img ? img.currentSrc || img.src : '', alt: img ? img.alt : '',
        title: h ? h.textContent.trim() : '',
        text: Array.prototype.map.call(n.querySelectorAll('p'), function (p) { return p.textContent.trim(); }).join('\n'),
        link: a ? { href: a.href, text: a.textContent.trim() } : null, data: n.dataset
      };
    });
  }

  function mount(root) {
    var name = root.dataset.wow, kind = kinds[name], list = root.querySelector('.wow-items');
    if (!kind || live.has(root) || !list) return;
    var items = read(root), stage = el('div', 'wow-stage wow-' + name), bar = el('div', 'wow-bar');
    var off = [], visible = false, watchers = [];
    root.classList.toggle('is-calm', calmQuery.matches);

    var api = {
      root: root, stage: stage, bar: bar, items: items, options: root.dataset, el: el, text: text, photo: photo, clamp: clamp, icons: ICONS,
      heading: (root.querySelector('.wow-head h1, .wow-head h2') || {}).textContent || '',
      get calm() { return calmQuery.matches; },
      get visible() { return visible; },
      colours: colours(root), css: css, mix: mix, contrast: contrast, inkOn: ink,
      on: function (t, type, fn, o) { t.addEventListener(type, fn, o); off.push(function () { t.removeEventListener(type, fn, o); }); },
      off: function (fn) { off.push(fn); },
      say: function (words) { live.get(root).say.textContent = words; },
      button: function (label, fn, o) {
        o = o || {};
        var b = el('button', 'wow-btn' + (o.main ? ' is-main' : '') + (o.icon && !o.words ? ' is-round' : ''), o.icon ? ICONS[o.icon] : '');
        b.type = 'button';
        if (o.icon && !o.words) b.setAttribute('aria-label', label); else b.appendChild(document.createTextNode(label));
        b.addEventListener('click', fn); (o.into || bar).appendChild(b); return b;
      },
      /* fn(seconds) each frame, only while on screen. Return false from fn to rest until wake() is called. */
      loop: function (fn) {
        var id = 0, last = 0, awake = true;
        function frame(t) { id = 0; var dt = last ? Math.min(.05, (t - last) / 1000) : .016; last = t; if (fn(dt) === false) awake = false; go(); }
        function go() { if (!id && awake && visible && !document.hidden) id = requestAnimationFrame(frame); else if (!id) last = 0; }
        watchers.push(go); api.on(document, 'visibilitychange', go);
        off.push(function () { awake = false; cancelAnimationFrame(id); });
        return { wake: function () { awake = true; go(); } };
      },
      /* run fn once, the first time the display is properly on screen */
      seen: function (fn) { var done = false; watchers.push(function () { if (visible && !done) { done = true; fn(); } }); },
      /* repeat fn every ms while on screen; returns {stop, start} */
      every: function (ms, fn) {
        var id = 0, wanted = !calmQuery.matches;
        function go() { clearInterval(id); id = 0; if (wanted && visible) id = setInterval(function () { if (!document.hidden) fn(); }, ms); }
        watchers.push(go); off.push(function () { clearInterval(id); });
        return { stop: function () { wanted = false; go(); }, start: function () { wanted = true; go(); }, get on() { return wanted; } };
      },
      later: function (fn, ms) { var id = setTimeout(fn, ms); off.push(function () { clearTimeout(id); }); return id; },
      /* finger, pen or mouse. Up-and-down swipes still scroll the page unless free is set. */
      drag: function (node, h, free) {
        node.style.touchAction = free ? 'none' : 'pan-y';
        var s = null;
        api.on(node, 'pointerdown', function (e) {
          if (e.button || (h.when && !h.when(e))) return;
          s = { id: e.pointerId, x0: e.clientX, y0: e.clientY, x: e.clientX, y: e.clientY, t: e.timeStamp, vx: 0, vy: 0, moved: false, event: e };
          if (h.start && h.start(s, e) === false) s = null;
        });
        function move(e) {
          if (!s || e.pointerId !== s.id) return;
          var dt = Math.max(1, e.timeStamp - s.t);
          s.vx = .6 * s.vx + .4 * (e.clientX - s.x) / dt; s.vy = .6 * s.vy + .4 * (e.clientY - s.y) / dt;
          s.mx = e.clientX - s.x; s.my = e.clientY - s.y; s.x = e.clientX; s.y = e.clientY; s.t = e.timeStamp;
          s.dx = s.x - s.x0; s.dy = s.y - s.y0;
          if (!s.moved && Math.hypot(s.dx, s.dy) > 6) { s.moved = true; try { node.setPointerCapture(s.id); } catch (x) {} }
          if (s.moved && h.move) h.move(s, e);
        }
        function end(e) {
          if (!s || e.pointerId !== s.id) return;
          var d = s; s = null; d.cancelled = e.type === 'pointercancel';
          if (e.timeStamp - d.t > 90) d.vx = d.vy = 0;
          if (d.moved) { node.addEventListener('click', stop, { capture: true, once: true }); setTimeout(function () { node.removeEventListener('click', stop, true); }, 50); }
          if (h.end) h.end(d, e);
        }
        function stop(e) { e.stopPropagation(); e.preventDefault(); }
        api.on(node, 'pointermove', move); api.on(node, 'pointerup', end); api.on(node, 'pointercancel', end);
        api.on(window, 'pointerup', end);
      },
      size: function (node, fn) { var ro = new ResizeObserver(function () { fn(node.clientWidth, node.clientHeight); }); ro.observe(node); off.push(function () { ro.disconnect(); }); },
      /* A small 3D painter (WebGL 2). Throws where 3D isn't available, so the plain version comes back. */
      gl: function (canvas, vs, fs) {
        var gl = canvas.getContext('webgl2', { alpha: true, antialias: true, premultipliedAlpha: true }); if (!gl) throw new Error('3D is not available');
        var p = gl.createProgram(), at = {}, best = gl.getExtension('EXT_texture_filter_anisotropic');
        [[gl.VERTEX_SHADER, vs], [gl.FRAGMENT_SHADER, fs]].forEach(function (x) { var s = gl.createShader(x[0]); gl.shaderSource(s, '#version 300 es\nprecision highp float;\n' + x[1]); gl.compileShader(s); if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) throw new Error(gl.getShaderInfoLog(s)); gl.attachShader(p, s); });
        gl.linkProgram(p); gl.useProgram(p); gl.enable(gl.BLEND); gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA); gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, true);
        off.push(function () { var x = gl.getExtension('WEBGL_lose_context'); if (x) x.loseContext(); });
        return {
          gl: gl, program: p, u: function (n) { return n in at ? at[n] : at[n] = gl.getUniformLocation(p, n); },
          texture: function (source) {
            var t = gl.createTexture(); gl.bindTexture(gl.TEXTURE_2D, t); gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, source); gl.generateMipmap(gl.TEXTURE_2D);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR); gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE); gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
            if (best) gl.texParameterf(gl.TEXTURE_2D, best.TEXTURE_MAX_ANISOTROPY_EXT, 8); return t;
          },
          /* the camera: where it stands, what it looks at how wide it sees. x runs right, y towards you, z up. */
          camera: function (eye, to, fov, aspect) {
            function norm(v) { var l = Math.hypot(v[0], v[1], v[2]); return v.map(function (x) { return x / l; }); }
            function cross(a, b) { return [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]]; }
            function dot(a, b) { return a[0] * b[0] + a[1] * b[1] + a[2] * b[2]; }
            var f = norm([to[0] - eye[0], to[1] - eye[1], to[2] - eye[2]]), r = norm(cross([0, 0, 1], f)), u = cross(f, r), k = 1 / Math.tan(fov / 2), n = 60, z = 9000, A = (z + n) / (n - z), B = 2 * z * n / (n - z), re = -dot(r, eye), ue = -dot(u, eye), fe = dot(f, eye);
            return new Float32Array([k / aspect * r[0], k * u[0], -f[0] * A, f[0], k / aspect * r[1], k * u[1], -f[1] * A, f[1], k / aspect * r[2], k * u[2], -f[2] * A, f[2], k / aspect * re, k * ue, fe * A + B, -fe]);
          }
        };
      },
      /* Clicks and rattles, made on the spot. Silent until the visitor turns sound on. */
      sound: function () {
        var ctx = null, on = false, noise;
        var b = api.button('Turn sound on', function () {
          on = !on; b.textContent = on ? 'Turn sound off' : 'Turn sound on';
          if (on && !ctx) { ctx = new (window.AudioContext || window.webkitAudioContext)(); noise = ctx.createBuffer(1, ctx.sampleRate * .5, ctx.sampleRate); var d = noise.getChannelData(0); for (var i = 0; i < d.length; i++) d[i] = Math.random() * 2 - 1; off.push(function () { ctx.close(); }); }
          if (ctx) ctx.resume();
        });
        return {
          click: function (loud, pitch, long) { if (!on) return; var s = ctx.createBufferSource(), f = ctx.createBiquadFilter(), g = ctx.createGain(), t = ctx.currentTime; s.buffer = noise; f.type = 'bandpass'; f.frequency.value = pitch || 1800; f.Q.value = 1.2; g.gain.setValueAtTime(loud || .2, t); g.gain.exponentialRampToValueAtTime(.0001, t + (long || .04)); s.connect(f).connect(g).connect(ctx.destination); s.start(t, Math.random() * .2, long || .05); },
          note: function (hz, loud, long) { if (!on) return; var o = ctx.createOscillator(), g = ctx.createGain(), t = ctx.currentTime; o.type = 'sine'; o.frequency.value = hz; g.gain.setValueAtTime(loud || .15, t); g.gain.exponentialRampToValueAtTime(.0001, t + (long || .6)); o.connect(g).connect(ctx.destination); o.start(t); o.stop(t + (long || .6)); }
        };
      },
      ready: function (src) { return new Promise(function (ok, no) { var i = new Image(); i.onload = function () { ok(i); }; i.onerror = no; i.src = src; }); }
    };

    var say = el('div', 'wow-sr'); say.setAttribute('aria-live', 'polite');
    live.set(root, { say: say, stop: function () { off.forEach(function (f) { f(); }); [stage, bar, say, plain].forEach(function (n) { n.remove(); }); list.hidden = false; live.delete(root); } });

    var plain = text('button', 'wow-plain', 'See as a plain list'); plain.type = 'button';
    plain.addEventListener('click', function () {
      var show = list.hidden; list.hidden = !show; stage.hidden = show;
      Array.prototype.forEach.call(bar.children, function (b) { if (b !== plain) b.style.display = show ? 'none' : ''; });
      plain.textContent = show ? 'Back to the display' : 'See as a plain list';
    });

    try {
      list.before(stage); list.after(bar); bar.after(say); list.hidden = true;
      kind.mount(api); bar.appendChild(plain);
    } catch (err) {                                   // anything goes wrong: the plain version comes back
      console.error('Wow display "' + name + '" could not start', err); live.get(root).stop(); return;
    }
    var io = new IntersectionObserver(function (es) {
      var e = es[es.length - 1]; visible = e.isIntersecting && (e.intersectionRatio > .25 || e.intersectionRect.height > innerHeight * .4);
      watchers.forEach(function (f) { f(); });
    }, { threshold: [0, .1, .26, .5, .75] });
    io.observe(stage); off.push(function () { io.disconnect(); });
    var calmed = function () { Wow.restart(root); };
    calmQuery.addEventListener('change', calmed); off.push(function () { calmQuery.removeEventListener('change', calmed); });
  }

  function need(name) {
    if (loading[name]) return loading[name];
    return loading[name] = new Promise(function (ok, no) {
      var l = el('link'); l.rel = 'stylesheet'; l.href = base + 'displays/' + name + '.css';
      var styled = new Promise(function (r) { l.onload = l.onerror = r; });
      var s = el('script'); s.src = base + 'displays/' + name + '.js'; s.onerror = no;
      s.onload = function () { styled.then(ok); };
      document.head.appendChild(l); document.head.appendChild(s);
    });
  }

  window.Wow = {
    add: function (name, kind) { kinds[name] = kind; },
    start: function (scope) {
      return Promise.all(Array.prototype.map.call((scope || document).querySelectorAll('[data-wow]'), function (root) {
        return need(root.dataset.wow).then(function () { mount(root); }, function () { console.error('Wow display "' + root.dataset.wow + '" was not found'); });
      }));
    },
    stop: function (root) { if (live.has(root)) live.get(root).stop(); },
    restart: function (root) { Wow.stop(root); mount(root); }          // also call this after changing a site's colours
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { Wow.start(); }); else Wow.start();
})();
