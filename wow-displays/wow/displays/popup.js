/* The pop-up book. Best for: charities, children's services, village groups, a family story, "how it began".
   Each item is one spread: its photo stands at the back and cut-paper scenery, in the site's colours, stands in front.
   Everything folds the way real paper does, so a half-turned page has half-raised scenery.
   On each <article>: data-scene="village|garden|orchard|feast|water". The section heading is the title on the cover. */
Wow.add('popup', { mount: function (api) {
  var stage = api.stage, items = api.items, canvas = api.el('canvas'), say = api.el('div', 'pu-say'), N = items.length, c = api.colours, WHITE = [255, 255, 255], DARK = [28, 30, 38];
  var PW = 370, TOP = -245, FRONT = 245;                  // one page: width, back edge, front edge

  /* ---------- colours: natural greens and sky, leaning towards the site's own ---------- */
  var brand = api.contrast(c.brand, WHITE) < 2.4 ? api.mix(c.brand, DARK, .35) : c.brand, m = api.mix, css = api.css;
  var C = { paper: '#fffdf5', roof: css(brand), roof2: css(m(brand, DARK, .28)), wall: '#fdf3dc', wall2: '#efe0bf', door: css(c.accent), dark: css(m(brand, DARK, .6)), wood: '#a9713f', wood2: '#875528', sun: '#ffc93c', red: '#d8483b',
    far: css(m([158, 196, 150], brand, .16)), mid: css(m([112, 168, 96], brand, .12)), near: css(m([76, 136, 72], brand, .12)), deep: css(m([48, 100, 58], brand, .14)), page: css(m([186, 214, 150], brand, .06)), page2: css(m([170, 202, 134], brand, .06)), path: '#f2e2b8', sea: css(m([96, 176, 206], brand, .15)), sea2: css(m([58, 138, 180], brand, .15)) };

  /* ---------- cut-paper drawing (700 wide, standing on the bottom edge) ---------- */
  function at(x, y, s, inside) { return '<g transform="translate(' + x + ' ' + y + ') scale(' + s + ')">' + inside + '</g>'; }
  function path(d, col) { return '<path d="' + d + '" fill="' + col + '"/>'; }
  function dot(x, y, r, col) { return '<circle cx="' + x + '" cy="' + y + '" r="' + r + '" fill="' + col + '"/>'; }
  function many(n, f) { for (var s = '', i = 0; i < n; i++) s += f(i, i * 137 % 100 / 100); return s; }
  function tree(a, b, fruit) { return path('M-6 0h12l-2-52h-8z', C.wood2) + path('M0-152c20 0 32 14 32 28 18 4 26 20 20 36 8 20-8 36-26 34-12 12-40 12-52 0-18 2-34-14-26-34-6-16 2-32 20-36 0-14 12-28 32-28z', a) + path('M0-152c20 0 32 14 32 28 18 4 26 20 20 36 8 20-8 36-26 34-12 12-20 9-26 9 24-24 22-70 0-107z', b) + (fruit ? many(9, function (i, r) { return dot(-34 + i * 8.6, -76 - r * 52, 5, C.red); }) : ''); }
  function pine(a, b) { return path('M-5 0h10v-20H-5z', C.wood2) + path('M0-158 24-108H12l26 40H20l28 50h-96l28-50h-18l26-40h-12z', a) + path('M0-158 24-108H12l26 40H20l28 50H0z', b); }
  function bush(a, b) { return path('M-46 0c-10-22 6-38 20-34 4-20 34-24 42-6 16-8 38 6 30 40z', a) + path('M46 0c8-34-14-48-30-40 6 12 4 28-8 40z', b); }
  function house(w, roof, door) {
    return path('M-50 0v-76L0-122l50 46V0z', w) + path('M8 0h42v-76L8-114z', C.wall2) + path('M24-118h16v36L24-94z', C.roof2) + path('M-62-70 0-130 62-70l-8 9L0-112l-54 51z', roof) + path('M0-130 62-70l-8 9L0-112z', C.roof2) + path('M-12 0v-40q12-12 24 0V0z', door) + dot(7, -20, 2.4, C.sun) +
      [[-40, -58], [20, -58]].map(function (p) { return '<path d="M' + p[0] + ' ' + p[1] + 'h20v22h-20z" fill="#bfe3f2" stroke="' + C.paper + '" stroke-width="3"/><path d="M' + (p[0] + 10) + ' ' + p[1] + 'v22M' + p[0] + ' ' + (p[1] + 11) + 'h20" stroke="' + C.paper + '" stroke-width="2"/>'; }).join('') + dot(0, -88, 8, '#bfe3f2');
  }
  function flower(col, eye) { return '<path d="M0 0q-5-30 0-60" stroke="' + C.deep + '" stroke-width="5" fill="none"/>' + path('M0-16q20-20 32-10-8 18-32 10zM0-28q-20-20-32-10 8 18 32 10z', C.near) + many(7, function (i) { return '<ellipse cy="-80" rx="9" ry="16" transform="rotate(' + i * 360 / 7 + ' 0 -64)" fill="' + col + '"/>'; }) + dot(0, -64, 9, eye); }
  function person(shirt, hair, skin) { return path('M-9 0-7-34H7L9 0H2L0-24-2 0z', C.dark) + path('M-14-32-10-66q10-7 20 0l4 34z', shirt) + path('M-10-64l-14 22 6 4 12-16zM10-64l16-14 5 6-17 20z', shirt) + dot(0, -80, 11, skin) + path('M-12-80q0-14 12-14t12 14q-12-8-24 0z', hair); }
  function hill(col, h, bump) { return path('M0 200V' + (200 - h) + 'q90-' + bump + ' 190-' + bump * .3 + 't170 0 170-' + bump * .2 + ' 170-' + bump * .2 + 'V200z', col); }
  function fence(y) { return many(29, function (i) { return i > 11 && i < 17 ? '' : path('M' + (4 + i * 24.500) + ' ' + y + 'v-40l7-9 7 9v40z', C.paper); }) + path('M0 ' + (y - 30) + 'h292v7H0zM408 ' + (y - 30) + 'h292v7H408zM0 ' + (y - 12) + 'h292v6H0zM408 ' + (y - 12) + 'h292v6H408z', '#f1e8d2'); }
  function bunting(y) { return '<path d="M20 ' + y + 'q165 60 330 6t330-6" stroke="' + C.dark + '" stroke-width="3" fill="none"/>' + many(18, function (i) { var x = 38 + i * 36.500, t = (x - 20) / 330 % 1, d = y + (x < 350 ? 118 * t * (1 - t) + 6 * t : 6 * (1 - t) + 40 * t * (1 - t)); return path('M' + (x - 13) + ' ' + d + 'h26l-13 27z', [C.roof, C.sun, C.red, C.door][i % 4]); }); }
  function boat(sail) { return path('M-64 0h128l-22 32h-84z', C.wood) + path('M0 32h42L64 0H0z', C.wood2) + path('M-3 0v-128h6V0z', C.wood2) + path('M8-124 66-12H8z', sail) + path('M-8-104-50-12h42z', C.paper); }
  function wave(col, y) { return path('M0 200V' + y + many(14, function () { return 'q12-20 25-8 12 12 25 8'; }) + 'V200z', col); }

  /* each scene: three standing layers, back to front, then the bits that bob about: [drawing, width, how far across, how high, which layer] */
  var SCENES = {
    village: { ground: 'path', layers: [hill(C.far, 58, 40) + at(112, 166, .84, house(C.wall, C.roof, C.door)) + at(590, 166, .9, house('#f7dcc6', C.red, C.roof)) + at(212, 174, .7, pine(C.mid, C.near)) + at(500, 170, .62, pine(C.mid, C.near)), hill(C.mid, 24, 14) + at(76, 190, .96, tree(C.near, C.deep)) + at(612, 192, 1.08, house(C.wall, C.roof, C.door)) + at(520, 194, .7, bush(C.near, C.deep)) + at(176, 194, .8, bush(C.near, C.deep)), fence(200) + at(60, 200, .62, flower(C.red, C.sun)) + at(640, 200, .66, flower(C.sun, C.red))], bits: ['cloud', 'bird', 'bird2'] },
    garden: { ground: 'beds', layers: [hill(C.far, 44, 34) + at(120, 170, .9, path('M-58 0v-62L0-100 58-62V0z', '#d5eef2') + '<path d="M-58-62 0-100 58-62M-58-62H58M-29-81V0M0-100V0M29-81V0M-58-31H58" stroke="' + C.paper + '" stroke-width="5" fill="none"/>') + at(600, 172, .82, tree(C.mid, C.near)) + at(516, 176, .7, tree(C.near, C.deep)), hill(C.mid, 18, 8) + many(4, function (i) { return at(48 + i * 44, 192, .9, '<path d="M-14 0 0-92 14 0" stroke="' + C.wood + '" stroke-width="5" fill="none"/>' + path('M-4-82q-22 8-8 26-20 8-4 26-14 14 4 26h20q14-14 2-26 16-14-2-26 12-18-12-26z', i % 2 ? C.near : C.deep) + dot(-6, -50, 4, C.red) + dot(6, -30, 4, C.red)); }) + at(560, 194, 1, person(C.red, C.wood2, '#c98f66')) + at(626, 194, .9, person(C.roof, '#e9dcc0', '#f1c9a5')) + at(496, 194, .74, person(C.sun, C.dark, '#8a5a3c')), many(13, function (i, r) { return i > 4 && i < 8 ? '' : at(20 + i * 55, 200, .74 + r * .5, flower([C.red, C.sun, C.paper, C.door][i % 4], i % 4 === 1 ? C.red : C.sun)); })], bits: ['cloud', 'butterfly', 'butterfly2'] },
    orchard: { ground: 'path', layers: [hill(C.far, 60, 44) + many(7, function (i) { return i === 3 ? '' : at(52 + i * 100, 168, .52, tree(C.mid, C.near)); }), hill(C.mid, 20, 10) + at(92, 194, 1.1, tree(C.near, C.deep, 1)) + at(604, 194, 1.16, tree(C.near, C.deep, 1)) + '<path d="M168 196 128 84M190 196 146 80M160 172h22M152 148h21M144 124h20M137 102h19" stroke="' + C.wood + '" stroke-width="7"/>' + at(500, 196, .76, person(C.sun, C.wood2, '#f1c9a5')), at(74, 200, .9, path('M-46 0-54-40H54L46 0z', C.wood) + path('M-54-40H54v9H-54z', C.wood2) + many(6, function (i) { return dot(-40 + i * 16, -44 - i % 2 * 7, 11, C.red); })) + at(624, 200, .84, person(C.roof, C.dark, '#8a5a3c')) + at(182, 200, .5, bush(C.near, C.deep)) + at(546, 200, .54, bush(C.near, C.deep))], bits: ['cloud', 'bird', 'butterfly'] },
    feast: { ground: 'path', layers: [hill(C.far, 40, 30) + at(76, 176, .9, tree(C.mid, C.near)) + at(628, 176, .94, tree(C.mid, C.near)) + bunting(52), many(6, function (i) { return at(118 + i * 92, 176, .96, person([C.roof, C.sun, C.red, C.door, C.near, C.roof2][i], [C.wood2, C.dark, '#e9dcc0', C.wood, C.dark, C.wood2][i], ['#f1c9a5', '#8a5a3c', '#f1c9a5', '#c98f66', '#f1c9a5', '#8a5a3c'][i])); }) + path('M56 128h588l14 26H42z', C.paper) + path('M42 154h616v14H42z', '#eee3c8') + path('M74 168h14v32H74zM612 168h14v32h-14zM343 168h14v32h-14z', C.wood) + many(7, function (i) { return at(104 + i * 82, 134, 1, i % 2 ? path('M-14 0h28l-5-17H-9z', C.roof) + dot(-6, -19, 7, C.red) + dot(6, -19, 7, C.sun) : path('M-20 0h40q-4-15-20-15T-20 0z', C.wood) + path('M-20 0h40v4h-40z', C.wood2)); }), at(84, 200, .86, bush(C.near, C.deep)) + at(622, 200, .9, bush(C.near, C.deep)) + at(158, 200, .6, flower(C.red, C.sun)) + at(552, 200, .62, flower(C.sun, C.red))], bits: ['cloud', 'bird', 'butterfly2'] },
    water: { ground: 'sea', layers: [hill(C.far, 50, 34) + at(110, 172, .74, house(C.wall, C.roof, C.door)) + at(584, 170, .7, house('#f7dcc6', C.red, C.roof)), at(560, 158, .94, boat(C.red)) + wave(C.sea, 172), at(142, 164, .84, boat(C.sun)) + wave(C.sea2, 182)], bits: ['cloud', 'bird', 'bird2'] }
  };
  SCENES.houses = SCENES.village; SCENES.trees = SCENES.orchard; SCENES.flowers = SCENES.garden;
  var wings = function (a, b) { return path('M60 60q-20-44-46-32-8 26 40 38-34 6-24 26 20 10 30-26z', a) + path('M60 60q20-44 46-32 8 26-40 38 34 6 24 26-20 10-30-26z', b) + path('M57 44h6v44h-6z', C.dark); }, gull = path('M4 58q30-30 56-4 26-26 56 4-30-14-52 14h-8Q34 44 4 58z', C.dark);
  var BITS = { cloud: [path('M20 92c-22-2-22-34 2-34 2-26 40-30 48-8 22-10 38 10 30 24 14 6 6 20-6 18z', C.paper), 130, -196, 262, 0], bird: [gull, 58, 150, 250, 0], bird2: [gull, 44, 224, 216, 0], butterfly: [wings(C.red, C.sun), 48, -92, 128, 1], butterfly2: [wings(C.door, C.roof), 44, 116, 116, 2] };

  /* ---------- turning drawings into paper ---------- */
  var G, gl, ok = true, blank, soft;
  try { G = api.gl(canvas, 'in vec3 p;in vec2 t;uniform mat4 cam;out vec2 v;out vec3 w;void main(){v=t;w=p;gl_Position=cam*vec4(p,1.);}',
    'in vec2 v;in vec3 w;uniform sampler2D s;uniform float shade,kind,force;out vec4 o;void main(){if(kind>1.5){if(abs(w.x)>' + PW + '.||abs(w.y)>' + FRONT + '.)discard;float a=texture(s,v,3.6).a;o=vec4(.05,.06,.1,1.)*a*force;return;}vec4 c=texture(s,v);if(kind<-.5){o=c;return;}if(c.a<.3)discard;if(kind>.5)c=vec4(vec3(1.08,1.05,.98)*c.a,c.a);o=vec4(c.rgb*shade,c.a);}'); } catch (e) { throw e; }
  gl = G.gl; stage.append(canvas); stage.after(say); api.off(function () { say.remove(); ok = false; });
  var buf = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, buf); gl.bufferData(gl.ARRAY_BUFFER, 80, gl.DYNAMIC_DRAW);
  [['p', 3, 0], ['t', 2, 12]].forEach(function (a) { var l = gl.getAttribLocation(G.program, a[0]); gl.enableVertexAttribArray(l); gl.vertexAttribPointer(l, a[1], gl.FLOAT, false, 20, a[2]); });
  gl.enable(gl.DEPTH_TEST); gl.depthFunc(gl.LEQUAL);
  function sheet(w, h, draw) { var k = document.createElement('canvas'); k.width = w; k.height = h; draw(k.getContext('2d'), w, h); return G.texture(k); }
  function grain(g, w, h) { g.globalAlpha = .05; for (var i = 0; i < 900; i++) { g.fillStyle = i % 2 ? '#000' : '#fff'; g.fillRect(Math.random() * w, Math.random() * h, 1 + Math.random() * 5, 1.4); } g.globalAlpha = 1; }
  blank = sheet(4, 4, function (g) { g.fillStyle = '#fff'; g.fillRect(0, 0, 4, 4); });
  soft = sheet(256, 256, function (g) { var r = g.createRadialGradient(128, 128, 30, 128, 128, 126); r.addColorStop(0, 'rgba(0,0,0,.62)'); r.addColorStop(.62, 'rgba(0,0,0,.4)'); r.addColorStop(1, 'rgba(0,0,0,0)'); g.fillStyle = r; g.fillRect(0, 0, 256, 256); });
  var wood = sheet(4, 4, function (g) { g.fillStyle = css(brand); g.fillRect(0, 0, 4, 4); }), edge = sheet(4, 64, function (g) { for (var i = 0; i < 64; i++) { g.fillStyle = i % 4 < 2 ? '#fffaf0' : '#d9cfb8'; g.fillRect(0, i, 4, 1); } });
  function svg(inner, w, h, vb, cut) {                    // the white cut edge is the same drawing, fattened, underneath
    var s = '<svg xmlns="http://www.w3.org/2000/svg" width="' + w + '" height="' + h + '" viewBox="' + vb + '">' + (cut ? '<g style="stroke:' + C.paper + ';stroke-width:' + cut + ';stroke-linejoin:round">' + inner + '</g>' : '') + inner + '</svg>';
    return api.ready('data:image/svg+xml;charset=utf-8,' + encodeURIComponent(s));
  }
  function ground(kind) {
    var g = '<path d="M0 0h740v490H0z" fill="' + (kind === 'sea' ? C.sea : C.page) + '"/>';
    if (kind === 'sea') g += many(34, function (i, r) { return '<path d="M' + (i * 97 % 700) + ' ' + (20 + i * 14) + 'q14-10 28 0t28 0" stroke="#fff" stroke-opacity=".5" stroke-width="4" fill="none"/>'; });
    else {
      g += '<path d="M0 130q200-50 390 0t350 0v140q-180 40-370 0T0 270z" fill="' + C.page2 + '"/>' + many(70, function (i, r) { return '<path d="M' + (i * 173 % 730) + ' ' + (r * 480) + 'l4-13 4 13 5-10 1 12z" fill="' + C.mid + '" opacity=".65"/>'; });
      if (kind === 'beds') g += [80, 170].map(function (x) { return [0, 1].map(function (s) { var X = s ? 740 - x - 74 : x - 10; return '<rect x="' + X + '" y="300" width="74" height="170" rx="8" fill="#7a5233"/>' + many(12, function (i) { return dot(X + 20 + i % 2 * 34, 318 + Math.floor(i / 2) * 27, 10, i % 3 ? C.near : C.deep); }); }).join(''); }).join('');
      g += '<path d="M318 490c-6-90 74-130 44-220s-20-120 2-190h26c-14 70-24 110 4 190s-28 130 30 220z" fill="' + C.path + '"/>';
    }
    return g;
  }
  var spreads = items.map(function (it) { return { it: it, scene: SCENES[it.data.scene] || SCENES.village, layers: [], bits: [], page: null }; });
  function make(sp) {
    if (sp.made) return; sp.made = true; var later = function (f) { return function (im) { if (ok) { f(im); run.wake(); } }; };
    svg(ground(sp.scene.ground), 1110, 735, '0 0 740 490').then(later(function (im) { sp.page = sheet(1110, 735, function (g, w, h) { g.drawImage(im, 0, 0, w, h); grain(g, w, h); var s = g.createLinearGradient(w * .42, 0, w * .58, 0); s.addColorStop(0, 'rgba(60,40,10,0)'); s.addColorStop(.46, 'rgba(60,40,10,.2)'); s.addColorStop(.5, 'rgba(60,40,10,.42)'); s.addColorStop(.54, 'rgba(60,40,10,.2)'); s.addColorStop(1, 'rgba(60,40,10,0)'); g.fillStyle = s; g.fillRect(0, 0, w, h); g.strokeStyle = C.paper; g.lineWidth = 16; g.strokeRect(0, 0, w, h); }); }));
    sp.scene.layers.forEach(function (d, i) { svg(d, 1400, i === 2 ? 200 : 440, i === 2 ? '0 100 700 100' : '0 -20 700 220', 11).then(later(function (im) { sp.layers[i + 1] = { t: G.texture(im), y: [-92, 28, 142][i], w: [350, 344, 338][i], h: [220, 214, 98][i], b: [-.42, -.36, -.3][i] }; })); });
    sp.scene.bits.forEach(function (n) { var b = BITS[n]; svg(b[0], 256, 256, '-4 -4 128 128', 9).then(later(function (im) { sp.bits.push({ t: G.texture(im), s: b[1], x: b[2], z: b[3], l: b[4], a: 0, v: 0 }); })); });
    if (sp.it.img) api.ready(sp.it.img).then(later(function (im) {      // the photo is cut out along a scalloped edge, like a paper cloud
      var w = 1300, h = 640; sp.layers[0] = { t: sheet(w, h, function (g) {
        g.beginPath(); g.moveTo(14, h + 20); g.lineTo(14, 330); var X = 14, n = 9, st = (w - 28) / n; for (var i = 0; i < n; i++) { var top = 330 - Math.sin((i + 1) / (n + 1) * Math.PI) * 250, nx = X + st, ny = i === n - 1 ? 330 : 330 - Math.sin((i + 1.5) / (n + 1) * Math.PI) * 250; g.bezierCurveTo(X + st * .02, top - 74, nx - st * .02, top - 74, nx, ny); X = nx; } g.lineTo(w - 14, h + 20); g.closePath();
        g.save(); g.clip(); var k = Math.max(w / im.width, h / im.height), W = im.width * k, H = im.height * k; g.drawImage(im, (w - W) / 2, (h - H) * .45, W, H); g.restore(); g.lineWidth = 24; g.lineJoin = 'round'; g.strokeStyle = C.paper; g.stroke();
      }), y: -200, w: 340, h: 335, b: -.46 };
    }));
  }
  var fam = getComputedStyle(api.root.querySelector('.wow-head h2') || api.root).fontFamily, cover = wood; document.fonts.load('600 50px ' + fam, api.heading).catch(function () {}).then(function () { if (ok) { cover = title(); run.wake(); draw(); } });
  function title() { return sheet(740, 980, function (g, w, h) {
    g.fillStyle = css(brand); g.fillRect(0, 0, w, h); grain(g, w, h); var on = css(c.onBrand), gold = api.contrast(c.accent, brand) > 2 ? css(c.accent) : on; g.strokeStyle = gold; g.lineWidth = 7; g.strokeRect(38, 38, w - 76, h - 76); g.lineWidth = 2.5; g.strokeRect(54, 54, w - 108, h - 108);
    var words = api.heading.split(' '), size = 96, lines; g.textAlign = 'center'; g.fillStyle = on;
    do { size -= 4; g.font = '600 ' + size + 'px ' + fam; lines = ['']; words.forEach(function (x) { var t = (lines[lines.length - 1] + ' ' + x).trim(); if (g.measureText(t).width > w - 170 && lines[lines.length - 1]) lines.push(x); else lines[lines.length - 1] = t; }); } while (size > 40 && (lines.length > 5 || lines.some(function (l) { return g.measureText(l).width > w - 160; })));
    lines.forEach(function (l, i) { g.fillText(l, w / 2, 190 + size * .4 + i * size * 1.12); });
    g.fillStyle = gold; g.translate(w / 2, h - 230); for (var i = 0; i < 8; i++) { g.rotate(Math.PI / 4); g.beginPath(); g.ellipse(0, -62, 19, 44, 0, 0, 7); g.fill(); } g.fillStyle = on; g.beginPath(); g.arc(0, 0, 25, 0, 7); g.fill(); g.setTransform(1, 0, 0, 1, 0, 0);
    var s = g.createLinearGradient(0, 0, 60, 0); s.addColorStop(0, 'rgba(0,0,0,.35)'); s.addColorStop(.6, 'rgba(255,255,255,.12)'); s.addColorStop(1, 'rgba(0,0,0,0)'); g.fillStyle = s; g.fillRect(0, 0, 60, h);
  }); }

  /* ---------- drawing ---------- */
  var W = 0, H = 0, pos = 0, vel = 0, goal = 0, look = 0, lookTo = 0, held = false, cam, eye, time = 0, data = new Float32Array(20);
  function quad(t, a, b, d, e, uv, shade, kind, force) {  // corners: top left, top right, bottom left, bottom right
    var q = [a, b, d, e], u = uv || [0, 0, 1, 1], U = [[u[0], u[1]], [u[2], u[1]], [u[0], u[3]], [u[2], u[3]]];
    for (var i = 0; i < 4; i++) { data.set(q[i], i * 5); data.set(U[i], i * 5 + 3); }
    gl.bindTexture(gl.TEXTURE_2D, t || blank); gl.uniform1f(G.u('shade'), shade === undefined ? 1 : shade); gl.uniform1f(G.u('kind'), kind || 0); gl.uniform1f(G.u('force'), force || 0); gl.bufferSubData(gl.ARRAY_BUFFER, 0, data); gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
  }
  function add(a, b, k) { return [a[0] + b[0] * k, a[1] + b[1] * k, a[2] + b[2] * k]; }
  function unit(v) { var l = Math.hypot(v[0], v[1], v[2]) || 1; return [v[0] / l, v[1] / l, v[2] / l]; }
  function cross(a, b) { return [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]]; }
  function block(x0, x1, top, bottom, grow, t) { var a = TOP - grow, b = FRONT + grow; quad(t, [x0, b, top], [x1, b, top], [x0, b, bottom], [x1, b, bottom], null, .82); [x0, x1].forEach(function (x) { quad(t, [x, a, top], [x, b, top], [x, a, bottom], [x, b, bottom], null, .7); }); quad(t, [x0, a, top], [x1, a, top], [x0, b, top], [x1, b, top], null, 1); }
  /* real folding: each layer is two halves, hinged to the two pages on slanting lines and joined in the middle */
  function fold(L, uL, uR) {
    var s = Math.sin(L.b), k = Math.cos(L.b), aL = [uL[0] * k, s, uL[2] * k], aR = [uR[0] * k, s, uR[2] * k], up = unit(cross(aL, aR)), P = [0, L.y, .5], T = add(P, up, L.h);
    return { P: P, up: up, aL: aL, aR: aR, l: [add(T, aL, L.w), T, add(P, aL, L.w), P], r: [T, add(T, aR, L.w), P, add(P, aR, L.w)] };
  }
  function standing(sp, uL, uR, open, list) {
    if (!sp || open < .02) return; var raised = Math.max(0, open * 1.25 - .25), folds = [];
    sp.layers.forEach(function (L, i) {
      var f = folds[i] = fold(L, uL, uR);
      [['l', [0, 0, .5, 1], 1.02], ['r', [.5, 0, 1, 1], .84]].forEach(function (h) {
        var q = f[h[0]], n = unit(cross(f[h[0] === 'l' ? 'aL' : 'aR'], f.up)); if (n[1] > 0) n = n.map(function (v) { return -v; });
        list.push({ t: L.t, q: q, uv: h[1], shade: h[2] * (.72 + .28 * open), back: n, y: L.y + (h[0] === 'l' ? 0 : .1) });
        if (raised > .05) shadow(L.t, q, h[1], raised * .34);
      });
    });
    sp.bits.forEach(function (b) {
      var L = sp.layers[b.l + 0] || sp.layers[1], f = L && folds[sp.layers.indexOf(L)]; if (!f) return; var side = b.x < 0 ? f.aL : f.aR, o = add(add(f.P, side, Math.abs(b.x)), f.up, b.z), tilt = b.a, r = [Math.cos(tilt), 0, 0], h = b.s / 2; o = add(o, [0, 1, 0], 16 + Math.abs(b.x) * .3);
      var right = unit([b.x < 0 ? -side[0] : side[0], 0, b.x < 0 ? -side[2] : side[2]]), U = f.up, X = add([0, 0, 0], right, Math.cos(tilt)); X = add(X, U, Math.sin(tilt)); var Y = add([0, 0, 0], U, Math.cos(tilt)); Y = add(Y, right, -Math.sin(tilt));
      list.push({ t: b.t, q: [add(add(o, X, -h), Y, h), add(add(o, X, h), Y, h), add(add(o, X, -h), Y, -h), add(add(o, X, h), Y, -h)], uv: null, shade: 1, back: [0, -1, 0], y: o[1] });
    });
  }
  var shades = [];
  function shadow(t, q, uv, a) { shades.push([t, q.map(function (p) { return [p[0] - p[2] * .34, p[1] + p[2] * .42, .7]; }), uv, a]); }
  function draw() {
    if (!W) return; var i = Math.min(N - 1, Math.floor(pos + 1e-4)), part = api.clamp(pos - i, 0, 1), a = part * Math.PI, uT = [Math.cos(a), 0, Math.sin(a)], flatL = [-1, 0, .002], flatR = [1, 0, .002], list = [], book = api.clamp(pos, 0, 1);
    gl.viewport(0, 0, canvas.width, canvas.height); gl.clearColor(0, 0, 0, 0); gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT); gl.uniformMatrix4fv(G.u('cam'), false, cam());
    var mid = PW / 2 * (1 - book), low = -34; gl.depthMask(false); var sw = 560 - 190 * (1 - book); quad(soft, [mid - sw, -390, low], [mid + sw, -390, low], [mid - sw, 420, low], [mid + sw, 420, low], null, 1, -1); gl.depthMask(true);
    var left = i > 0 || part >= 1, tl = 4 + i * 4, tr = 4 + (N - i) * 4;
    block(0, PW + 9, -tr, -tr - 8, 9, wood); block(0, PW, -.6, -tr, 0, edge); if (left) { block(-PW - 9, 0, -tl, -tl - 8, 9, wood); block(-PW, 0, -.6, -tl, 0, edge); }
    var was = spreads[i - 1], now = spreads[i]; make(now); if (was) make(was); if (spreads[i + 1]) make(spreads[i + 1]);
    if (now.page) quad(now.page, [0, TOP, 0], [PW, TOP, 0], [0, FRONT, 0], [PW, FRONT, 0], [.5, 0, 1, 1]);
    if (was && was.page) quad(was.page, [-PW, TOP, 0], [0, TOP, 0], [-PW, FRONT, 0], [0, FRONT, 0], [0, 0, .5, 1]);
    if (part < 1) {                                       // the page being turned: this spread's right side on the front, the next one's left side on the back
      var g = i ? 0 : 9, z = 1.2, e = function (y) { return [uT[0] * (PW + g), y, uT[2] * (PW + g) + z]; }, s = [0, TOP - g, z], f = [0, FRONT + g, z], n = [-uT[2] * 2.4, 0, uT[0] * 2.4], lit = .74 + .26 * Math.abs(uT[0]), mv = function (p) { return add(p, n, -1); };
      gl.enable(gl.CULL_FACE); gl.cullFace(gl.FRONT);
      quad(i ? was.page : cover, s, e(TOP - g), f, e(FRONT + g), i ? [.5, 0, 1, 1] : null, lit); gl.cullFace(gl.BACK);
      quad(now.page, mv(s), mv(e(TOP - g)), mv(f), mv(e(FRONT + g)), [.5, 0, 0, 1], lit); gl.disable(gl.CULL_FACE);
    } else if (now.page) quad(now.page, [-PW, TOP, 0], [0, TOP, 0], [-PW, FRONT, 0], [0, FRONT, 0], [0, 0, .5, 1]);
    shades = []; if (part < 1) standing(was, flatL, uT, 1 - part, list); if (part > 0) standing(now, part >= 1 ? flatL : uT, flatR, part, list);
    gl.depthMask(false); shades.forEach(function (s) { quad(s[0], s[1][0], s[1][1], s[1][2], s[1][3], s[2], 1, 2, s[3]); }); gl.depthMask(true);
    list.sort(function (p, q) { return p.y - q.y; }).forEach(function (p) { var q = p.q.map(function (v) { return add(v, p.back, 3); }); quad(p.t, q[0], q[1], q[2], q[3], p.uv, .86, 1); quad(p.t, p.q[0], p.q[1], p.q[2], p.q[3], p.uv, p.shade); });
  }
  function camera() {
    var wide = W / H, need = 2 * (PW + 50), fov = .5, d = Math.max(need / 2 / Math.tan(fov / 2) / wide + 190, 1400), turn = look * .34, tilt = .62, tx = PW / 2 * (1 - api.clamp(pos, 0, 1));
    return G.camera([tx + Math.sin(turn) * d * Math.cos(tilt), Math.cos(turn) * d * Math.cos(tilt), d * Math.sin(tilt) + 60], [tx, 0, 92], fov, wide);
  }
  cam = camera;
  var spoke = -1, run = api.loop(function (dt) {
    time += dt; var was = pos;
    if (!held) { if (api.calm) pos = goal; else { vel += ((goal - pos) * 26 - vel * 8.6) * dt; vel = api.clamp(vel, -2.6, 2.6); pos = api.clamp(pos + vel * dt, 0, N); if (Math.abs(goal - pos) < .002 && Math.abs(vel) < .02) { pos = goal; vel = 0; } } }
    look += (lookTo - look) * Math.min(1, dt * 5);
    var push = (pos - was) / Math.max(dt, .004); spreads.forEach(function (sp) { sp.bits.forEach(function (b, i) { b.v += (-b.a * 60 - b.v * 2.2 + push * (i % 2 ? 26 : -26) + Math.sin(time * (1.7 + i * .6) + i * 2) * 5) * dt; b.a += b.v * dt; }); });
    draw(); words(); return !api.calm || pos !== goal;
  });
  function words() {
    var k = Math.round(goal); if (k === spoke) return; spoke = k; var it = items[k - 1];
    say.replaceChildren(api.text('b', '', it ? it.title : api.heading), document.createTextNode(it ? it.text : 'Tap the book to open it, or pull the cover across with your finger.'));
    if (it) api.say(it.title + '. ' + it.text); main.textContent = k === 0 ? 'Open the book' : k === N ? 'Close the book' : 'Turn the page';
  }
  function go(by) { var k = Math.round(goal) + by; goal = k > N ? 0 : Math.max(0, k); run.wake(); }
  api.drag(stage, {
    start: function (s) { s.p = pos; }, move: function (s) { held = true; vel = 0; pos = api.clamp(s.p - s.dx / Math.min(W * .62, 520), Math.max(0, Math.ceil(s.p) - 1), Math.min(N, Math.floor(s.p) + 1)); run.wake(); },
    end: function (s) { held = false; if (!s.moved) return go(1); var v = -s.vx * 1000 / Math.min(W * .62, 520); goal = api.clamp(Math.abs(v) > .7 ? (v > 0 ? Math.ceil(pos) : Math.floor(pos)) : Math.round(pos), 0, N); vel = api.clamp(v, -2.6, 2.6); run.wake(); }
  });
  api.on(stage, 'pointermove', function (e) { if (e.pointerType === 'mouse' && !api.calm) { var r = stage.getBoundingClientRect(); lookTo = (e.clientX - r.left) / r.width * 2 - 1; run.wake(); } });
  api.on(stage, 'pointerleave', function () { lookTo = 0; });
  api.size(stage, function (w, h) { W = w; H = h; var d = Math.min(devicePixelRatio || 1, 2); canvas.width = w * d; canvas.height = h * d; run.wake(); draw(); });
  api.button('Page before', function () { go(-1); }, { icon: 'prev' }); var main = api.button('Open the book', function () { go(1); }, { main: true }); api.button('Next page', function () { go(1); }, { icon: 'next' });
  words(); make(spreads[0]); api.seen(function () { api.later(function () { if (!goal && !held) { goal = 1; run.wake(); } }, 1300); });
} });
