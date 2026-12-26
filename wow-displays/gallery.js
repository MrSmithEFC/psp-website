/* The browsing page: builds the collection from catalogue.js and shows one display at a time. */
{
  const $ = id => document.getElementById(id);
  const make = (tag, props = {}, ...kids) => { const e = Object.assign(document.createElement(tag), props); e.append(...kids); return e; };
  const tokens = n => n + (n === 1 ? ' token' : ' tokens');
  const byId = id => WOW.find(w => w.id === id);

  /* ---- the collection ---- */
  const groups = Object.entries(WOW_KINDS).map(([kind, title]) => [title, WOW.filter(w => w.kind === kind)]);
  if (window.WOW_NEW) groups.unshift([WOW_NEW.title, WOW_NEW.ids.map(byId).filter(Boolean)]);
  for (const [title, mine] of groups) {
    if (!mine.length) continue;
    $('kinds').append(make('h2', { textContent: title }), make('ul', { className: 'tiles' }, ...mine.map(w =>
      make('li', {}, make('a', { href: '#' + w.id },
        make('div', { className: 'pic' }, make('img', { src: 'covers/' + w.id + '.jpg', alt: '', loading: 'lazy' })),
        make('h3', { textContent: w.name }), make('p', { className: 'ln', textContent: w.line }), make('p', { className: 'tk', textContent: tokens(w.tokens) }))))));
  }
  for (const s of window.WOW_SETS || []) {
    const parts = (s.ids || []).map(byId).filter(Boolean), sum = parts.reduce((n, w) => n + w.tokens, 0);
    $('sets').append(make('div', {}, make('h3', { textContent: s.name }), make('b', { textContent: tokens(s.tokens) }),
      make('p', { textContent: s.text || parts.map(w => w.name).join(', ') + '. Separately ' + tokens(sum) + '.' })));
  }

  /* ---- looks ---- */
  const HUES = [[12, 'red'], [38, 'orange'], [66, 'yellow'], [165, 'green'], [195, 'teal'], [250, 'blue'], [290, 'purple'], [335, 'pink'], [361, 'red']];
  function colourName(hex) {
    const [r, g, b] = [1, 3, 5].map(i => parseInt(hex.substr(i, 2), 16) / 255), M = Math.max(r, g, b), m = Math.min(r, g, b), l = (M + m) / 2, d = M - m;
    if (d < .09) return l > .9 ? 'white' : l < .15 ? 'black' : 'grey';
    let h = M === r ? ((g - b) / d) % 6 : M === g ? (b - r) / d + 2 : (r - g) / d + 4; h = (h * 60 + 360) % 360;
    let n = HUES.find(x => h < x[0])[1]; if (h > 12 && h < 50 && l < .42) n = 'brown';
    return (l < .3 ? 'dark ' : l > .68 ? 'light ' : '') + n;
  }
  const describe = L => (parseInt(L[2].slice(1, 3), 16) < 90 ? 'dark page, ' : 'light page, ') + colourName(L[4]) + ' with ' + colourName(L[5]);
  let group;
  LOOKS.forEach(L => {
    const c = +L[0].slice(0, 2);
    if (!group || group.dataset.c != c) { group = make('optgroup', { label: 'Category ' + c + ': ' + LOOK_CATS[c - 1] }); group.dataset.c = c; $('look').append(group); }
    group.append(make('option', { value: L[0], textContent: `Cat ${c}, Ex ${+L[0].slice(3)}: ${describe(L)}` }));
  });
  const fonts = new Set();
  function wear(section, code) {
    const L = LOOKS.find(x => x[0] === code) || LOOKS[0];
    ['bg', 'ink', 'brand', 'accent', 'panel'].forEach((k, i) => section.style.setProperty('--wow-' + k, L[i + 2]));
    section.style.setProperty('--wow-head', `"${L[7]}", Georgia, serif`); section.style.setProperty('--wow-body', `"${L[8]}", system-ui, sans-serif`);
    const fam = [L[7], L[8]].filter(f => !fonts.has(f));
    if (fam.length) { fam.forEach(f => fonts.add(f)); document.head.append(make('link', { rel: 'stylesheet', href: 'https://fonts.googleapis.com/css?display=swap&family=' + fam.map(f => f.replace(/ /g, '+') + ':400,600,700').join('|') })); }
  }

  /* ---- one display, written as ordinary words and photos, then brought to life ---- */
  function build(w) {
    const list = make('div', { className: 'wow-items' }, ...w.items.map(([title, text, img, data = {}]) => {
      const pics = [].concat(img || []).map(p => make('img', { src: 'photos/' + p + '.jpg', alt: (w.alts || {})[p] || p.replace(/^(home|in|team)-/, '').replace(/-/g, ' ') }));
      const a = make('article', {}, ...pics, make('h3', { textContent: title }), ...text.split('\n').map(t => make('p', { textContent: t })));
      Object.assign(a.dataset, data); return a;
    }));
    const s = make('section', { className: 'wow' }, make('header', { className: 'wow-head' }, make('h2', { textContent: w.head }), make('p', { textContent: w.sub || '' })), list);
    Object.assign(s.dataset, w.opt || {}, { wow: w.id }); return s;
  }
  let shown = null, looks = {};
  /* some displays can be tried in several kinds of business: #billboard/2 */
  function show() {
    const [id, use] = location.hash.slice(1).split('/'), base = byId(id), one = base && base.uses && base.uses[+use || 0], w = base && one ? Object.assign({}, base, one, { name: base.name }) : base;
    if (shown) { Wow.stop(shown.section); $('slot').replaceChildren(); shown = null; }
    $('all').hidden = !!w; $('one').hidden = !w;
    document.title = w ? w.name + ' | PSP wow displays' : 'PSP wow displays';
    if (!w) return;
    const section = build(w); shown = { w, section };
    const code = looks[location.hash] || w.look; $('look').value = code; wear(section, code);
    $('oneName').textContent = w.name; if (base.uses) $('slot').append(make('nav', { className: 'uses' }, make('span', { textContent: 'See it used for' }), ...base.uses.map((u, i) => { const a = make('a', { href: '#' + id + (i ? '/' + i : ''), textContent: u.name }); if (u === one) a.setAttribute('aria-current', 'true'); return a; })));
    $('slot').append(section); Wow.start($('slot'));
    $('about').replaceChildren(
      make('div', {}, make('h2', { textContent: w.name }), make('p', { textContent: w.line }), make('p', { textContent: w.how })),
      make('dl', {}, make('dt', { textContent: 'Good for' }), make('dd', { textContent: w.good }), make('dt', { textContent: 'Suggested price' }), make('dd', { textContent: tokens(w.tokens) }), make('dt', { textContent: 'Sample content' }), make('dd', { textContent: 'The business, names and prices shown are made up.' })));
    const i = WOW.indexOf(base), n = WOW.length, p = WOW[(i + n - 1) % n], x = WOW[(i + 1) % n];
    $('pager').replaceChildren(make('a', { href: '#' + p.id, textContent: 'Back: ' + p.name }), make('a', { href: '#' + x.id, textContent: 'Next: ' + x.name }));
    scrollTo(0, 0);
  }
  function change(code) { looks[location.hash] = code; $('look').value = code; wear(shown.section, code); document.fonts.ready.then(() => shown && Wow.restart(shown.section)); }
  $('look').addEventListener('change', e => change(e.target.value));
  $('shuffle').addEventListener('click', () => change(LOOKS[Math.floor(Math.random() * LOOKS.length)][0]));
  addEventListener('hashchange', show); show();
}
