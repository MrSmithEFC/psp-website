/* Build your own: pick an example (step 1), see the dashboard in its colours (step 2),
   and carry the choice into the form (step 3). The choice is remembered in this browser,
   so "Add to build my project" on any example website lands here with it picked. */
(function () {
  'use strict';
  var d = document;
  var dataEl = d.getElementById('psp-build-data');
  if (!dataEl) return;
  var DATA = JSON.parse(dataEl.textContent);
  var KEY = 'pspBuildExample';
  var byCode = {};
  DATA.tpl.forEach(function (t) { byCode[t.c] = t; });
  var catName = {};
  DATA.cats.forEach(function (c) { catName[c.n] = c.name; });

  var sel = d.getElementById('psp-build-from');      /* whose designs to show */
  var mine = d.getElementById('psp-build-cat');      /* the visitor's own type of business */
  var AS = 'pspShowAs', HOURS = 12;                  /* the same choice as "Show this design as" on the example websites */
  var grid = d.getElementById('psp-build-grid');
  var current = null;

  /* For the Visitor Counter: how many people take each step (totals only, never what they typed) */
  function step(order, name) { (window.pspSteps = window.pspSteps || []).push([order, name]); }

  /* ---------- colour helpers ---------- */
  function rgb(hex) { var n = parseInt(hex.slice(1), 16); return [(n >> 16) & 255, (n >> 8) & 255, n & 255]; }
  function lum(hex) {
    return rgb(hex).map(function (v) { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); })
      .reduce(function (a, v, i) { return a + v * [0.2126, 0.7152, 0.0722][i]; }, 0);
  }
  function contrast(a, b) { var x = lum(a), y = lum(b); return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05); }
  function hsl(hex) {
    var c = rgb(hex).map(function (v) { return v / 255; });
    var max = Math.max.apply(null, c), min = Math.min.apply(null, c), l = (max + min) / 2, h = 0, s = 0, dd = max - min;
    if (dd) {
      s = l > 0.5 ? dd / (2 - max - min) : dd / (max + min);
      if (max === c[0]) h = ((c[1] - c[2]) / dd + (c[1] < c[2] ? 6 : 0));
      else if (max === c[1]) h = (c[2] - c[0]) / dd + 2;
      else h = (c[0] - c[1]) / dd + 4;
      h *= 60;
    }
    return [h, s, l];
  }
  function hueName(h, l) {
    if (h < 12 || h >= 346) return 'red';
    if (h < 40) return l < 0.42 ? 'brown' : 'orange';
    if (h < 55) return l < 0.42 ? 'olive brown' : 'gold';
    if (h < 68) return l < 0.42 ? 'olive' : 'yellow';
    if (h < 95) return l < 0.42 ? 'olive green' : 'lime green';
    if (h < 155) return 'green';
    if (h < 185) return 'teal';
    if (h < 205) return 'turquoise blue';
    if (h < 245) return 'blue';
    if (h < 265) return 'indigo';
    if (h < 295) return 'purple';
    if (h < 325) return 'magenta';
    return 'pink';
  }
  /* A plain-English name, so colours are easy to talk about without seeing them. */
  function colourName(hex) {
    var x = hsl(hex), h = x[0], s = x[1], l = x[2];
    if (l > 0.94) return s > 0.25 ? 'off-white with a hint of ' + hueName(h, 0.6) : 'off-white';
    if (l < 0.1) return 'near-black';
    if (s < 0.12) return l < 0.3 ? 'charcoal grey' : l < 0.65 ? 'grey' : 'light grey';
    if (l < 0.2) return 'very dark ' + hueName(h, l) + ' (almost black)';
    var name = hueName(h, l);
    if (l < 0.32) return 'dark ' + name;
    if (l > 0.85) return 'very pale ' + name;
    if (l > 0.7) return 'pale ' + name;
    if (l > 0.6) return 'light ' + name;
    if (s > 0.7 && l > 0.42) return 'bright ' + name;
    return name;
  }
  function readability(r) {
    return r >= 7 ? 'very easy to read' : r >= 4.5 ? 'easy to read' : r >= 3 ? 'fine for large text and buttons' : 'low contrast, decoration only';
  }
  /* Best text colour to sit on top of a colour */
  function onColour(hex, choices) {
    return choices.reduce(function (best, c) { return contrast(hex, c) > contrast(hex, best) ? c : best; }, choices[0]);
  }
  function mix(a, b, w) {
    var x = rgb(a), y = rgb(b);
    return '#' + x.map(function (v, i) { return ('0' + Math.round(v * (1 - w) + y[i] * w).toString(16)).slice(-2); }).join('');
  }

  /* ---------- fonts ---------- */
  var loaded = {};
  function loadFont(name) {
    if (!name || loaded[name]) return;
    loaded[name] = true;
    var l = d.createElement('link');
    l.rel = 'stylesheet';
    // our own copy of the font (assets/fonts/fam/<name>.css), so the visitor's browser never contacts Google
    l.href = '/assets/fonts/fam/' + name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') + '.css';
    d.head.appendChild(l);
  }
  function stack(name, serif) { return '"' + name + '", ' + (serif ? 'Georgia, serif' : 'system-ui, Arial, sans-serif'); }
  var SERIF = /Garamond|Baskerville|Bodoni|Cormorant|Crimson|Merriweather|Playfair|Prata|Lora|Spectral|Fraunces|Serif|Slab|Bitter|Marcellus|Cinzel|Abril/;

  function themeVars(t) {
    var onPr = onColour(t.pr, ['#FFFFFF', '#111111', t.tx, t.bg]);
    var dark = lum(t.bg) < 0.2;
    return {
      '--t-bg': t.bg, '--t-tx': t.tx, '--t-pr': t.pr, '--t-ac': t.ac, '--t-pa': t.pa,
      '--t-on-pr': onPr,
      '--t-card': mix(t.bg, t.pa, 0.45),
      '--t-side': dark ? mix(t.bg, '#000000', 0.25) : mix(t.bg, '#FFFFFF', 0.5),
      '--t-soft': mix(t.tx, t.bg, 0.3),
      '--t-line': mix(t.tx, t.bg, 0.8),
      '--t-head': stack(t.hf, SERIF.test(t.hf)),
      '--t-body': stack(t.bf, SERIF.test(t.bf))
    };
  }
  function applyVars(el, vars) { Object.keys(vars).forEach(function (k) { el.style.setProperty(k, vars[k]); }); }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  /* ---------- step 1: the cards ---------- */
  function renderGrid(cat) {
    grid.innerHTML = '';
    if (!cat) return;
    DATA.tpl.filter(function (t) { return t.c.slice(0, 2) === cat; }).forEach(function (t) {
      loadFont(t.hf);
      var card = d.createElement('article');
      card.className = 'psp-build-card' + (current === t.c ? ' is-chosen' : '');
      card.setAttribute('data-code', t.c);
      card.innerHTML =
        '<div class="psp-build-mini" aria-hidden="true">' +
          '<div class="psp-build-mini__bar"><i></i><i></i><i></i></div>' +
          '<div class="psp-build-mini__hero"><b>' + esc(t.n) + '</b><span>Your words here</span><u>Get in touch</u></div>' +
          '<div class="psp-build-mini__cards"><i></i><i></i><i></i></div>' +
        '</div>' +
        '<div class="psp-build-card__body">' +
          '<p class="psp-build-card__code">Example ' + t.c + '</p>' +
          '<h3 class="kit-h3 psp-build-card__name">' + esc(t.n) + '</h3>' +
          '<p class="psp-build-card__dots" aria-hidden="true">' + [t.bg, t.tx, t.pr, t.ac, t.pa].map(function (c) { return '<i style="background:' + c + '"></i>'; }).join('') + '</p>' +
          '<p class="psp-build-card__colours">' + esc(colourName(t.pr)) + ' with ' + esc(colourName(t.ac)) + '</p>' +
          '<div class="psp-build-card__btns">' +
            '<button type="button" class="kit-btn kit-btn--small psp-build-choose">' + (current === t.c ? 'Chosen' : 'Choose this one') + '</button>' +
            (t.url ? '<a class="kit-text-link" href="' + esc(withAs(t.url)) + '" target="_blank" rel="noopener">Look at it<svg class="psp-newtab" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg><span class="kit-sr-only"> (opens in a new tab)</span></a>' : '') +
          '</div>' +
        '</div>';
      applyVars(card.querySelector('.psp-build-mini'), themeVars(t));
      card.querySelector('.psp-build-choose').addEventListener('click', function () { choose(t.c, true); step(1, 'Picked a design'); });
      grid.appendChild(card);
    });
  }
  sel.addEventListener('change', function () { renderGrid(sel.value); });

  /* The visitor's own type of business. Any design can be shown as it: the example websites swap their words and photos. */
  var jobBox = d.getElementById('psp-build-job'), formJob = d.getElementById('business_job');
  var job = '', jobName = '';                        /* one job, e.g. 02-roofer: closer than its type of business */
  function setJob(code, name) {
    var before = jobName;
    job = code && code.length > 2 ? code : '';
    jobName = job ? name || job.charAt(3).toUpperCase() + job.slice(4).replace(/-/g, ' ') : '';
    jobBox.value = jobName;
    if (formJob && (!formJob.value || formJob.value === before)) formJob.value = jobName;
  }
  function readAs() {
    try { var v = JSON.parse(localStorage.getItem(AS) || 'null'); if (v && /^\d\d(-[a-z0-9-]+)?$/.test(v.c) && catName[v.c.slice(0, 2)] && Date.now() - v.t < HOURS * 36e5) return v; } catch (e) {}
    return null;
  }
  function saveAs(c) { try { if (c) localStorage.setItem(AS, JSON.stringify({ c: c, n: jobName, t: Date.now() })); else localStorage.removeItem(AS); } catch (e) {} }
  function mineNow() { return job || mine.value; }
  function other(code) { return job || (mine.value !== code.slice(0, 2) ? mine.value : ''); }   /* '' when it's the design's own category */
  function withAs(url) { return url + (mineNow() ? '?as=' + mineNow() : ''); }
  mine.addEventListener('change', function () { setJob(''); mineChanged(); });
  jobBox.addEventListener('psp:job', function (ev) {
    mine.value = ev.detail.cat;
    setJob(ev.detail.cat + '-' + ev.detail.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''), ev.detail.name);
    mineChanged();
  });
  jobBox.addEventListener('input', function () { if (job && !jobBox.value) { setJob(''); mineChanged(); } });
  function mineChanged() {
    saveAs(mineNow());
    if (!current || !sel.value) sel.value = mine.value;      /* start with designs from their own category */
    renderGrid(sel.value);
    if (current) choose(current, false);
  }

  /* ---------- step 2 + 3: show the choice ---------- */
  function choose(code, scroll) {
    var t = byCode[code];
    if (!t) return;
    current = code;
    try { localStorage.setItem(KEY, code); } catch (e) {}
    loadFont(t.hf); loadFont(t.bf);
    [].forEach.call(grid.querySelectorAll('.psp-build-card'), function (c) {
      var on = c.getAttribute('data-code') === code;
      c.classList.toggle('is-chosen', on);
      c.querySelector('.psp-build-choose').textContent = on ? 'Chosen' : 'Choose this one';
    });

    var label = catName[code.slice(0, 2)] + ' - ' + t.n;
    d.getElementById('psp-build-name').textContent = t.n + ' (example ' + code + ')';
    var view = d.getElementById('psp-build-view');
    var cat = DATA.cats[parseInt(code.slice(0, 2), 10) - 1];
    var url = t.url || (cat && cat.url);
    view.hidden = !url;
    if (url) view.href = t.url ? withAs(url) : url;
    d.getElementById('psp-build-empty').hidden = true;
    d.getElementById('psp-build-show').hidden = false;
    applyVars(d.getElementById('psp-tdash'), themeVars(t));

    var rows = [['Background', t.bg], ['Text', t.tx], ['Main colour', t.pr], ['Accent', t.ac], ['Panels', t.pa]];
    var onPr = themeVars(t)['--t-on-pr'];
    d.getElementById('psp-build-swatches').innerHTML = rows.map(function (r) {
      return '<li><span class="psp-build-swatch" style="background:' + r[1] + '"></span><span><b>' + r[0] + '</b>' + esc(colourName(r[1])) + ' <small>' + r[1] + '</small></span></li>';
    }).join('') +
      '<li class="psp-build-contrast"><span><b>Contrast</b>Text on background: ' + contrast(t.tx, t.bg).toFixed(1) + ' to 1, ' + readability(contrast(t.tx, t.bg)) +
      '.<br>Button words on the main colour: ' + contrast(onPr, t.pr).toFixed(1) + ' to 1, ' + readability(contrast(onPr, t.pr)) + '.</span></li>';
    d.getElementById('psp-build-fonts').textContent = 'Fonts: ' + t.hf + ' for headings and ' + t.bf + ' for everything else.';

    d.getElementById('psp-build-example').value = code;
    d.getElementById('psp-build-formname').textContent = t.n;
    var fc = d.getElementById('psp-build-formcat'); if (fc) fc.innerHTML = esc(catName[code.slice(0, 2)] || '') + (other(code) ? '<br>Shown as: ' + esc(job ? jobName : catName[other(code)]) : '');
    d.getElementById('psp-build-as').value = other(code);
    d.getElementById('psp-build-formchoice').hidden = false;

    if (scroll) d.getElementById('stage-2').scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  /* ---------- step 3: send in the background and show the preview ---------- */
  var form = d.getElementById('psp-build-form');
  var result = d.getElementById('psp-build-result');
  function show(id, on) { d.getElementById(id).hidden = !on; }
  function message(html, isError) {
    var m = d.getElementById('psp-build-message');
    m.className = 'kit-info' + (isError ? ' kit-info--error' : '');
    m.innerHTML = html; m.hidden = false;
  }
  function renderPreview(p) {
    var t = byCode[current];
    if (!t) return;
    loadFont(t.hf); loadFont(t.bf);
    applyVars(d.getElementById('psp-site'), themeVars(t));
    d.getElementById('psp-site-name').textContent = p.business_name || 'Your business';
    d.getElementById('psp-site-headline').textContent = p.headline || p.business_name;
    d.getElementById('psp-site-intro').textContent = p.intro;
    d.getElementById('psp-site-services').innerHTML = (p.services || []).map(function (sv) {
      return '<div><b>' + esc(sv.title) + '</b><p>' + esc(sv.text) + '</p></div>';
    }).join('');
    d.getElementById('psp-site-foot').innerHTML = [p.town, p.phone, p.email].filter(Boolean).map(esc).join(' &middot; ');
    d.getElementById('psp-tdash-logo').textContent = p.business_name || 'Your Business';
    show('psp-build-preview', true);
  }
  if (form) form.addEventListener('input', function () { step(2, 'Started the form'); }, { once: true });
  if (form && window.fetch && window.FormData) {
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      if (!current) { message('<p class="kit-info__title">Nearly there</p><p>Please pick an example website in step 1 first.</p>', true); result.hidden = false; return; }
      var btn = form.querySelector('button[type=submit]');
      btn.disabled = true;
      result.hidden = false;
      ['psp-build-message', 'psp-build-preview', 'psp-build-full'].forEach(function (id) { show(id, false); });
      show('psp-build-working', true);
      result.scrollIntoView({ behavior: 'smooth', block: 'start' });
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          show('psp-build-working', false);
          if (!res.ok) {
            message('<p class="kit-info__title">Please check the form</p><ul>' + (res.errors || []).map(function (e) { return '<li>' + esc(e) + '</li>'; }).join('') + '</ul>', true);
            form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
          }
          step(3, 'Sent their details');
          // Request is safely with us. Now ask for the instant taster (a second, separate request).
          message('<p class="kit-info__title">Thank you</p><p>Your project is now under review. We\'ve emailed you a copy.</p>');
          if (!res.preview_token) { show('psp-build-full', true); return; }
          show('psp-build-working', true);
          var fd = new FormData();
          fd.append('preview_token', res.preview_token);
          return fetch(form.action, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (p) {
              if (p && p.preview) {
                renderPreview(p.preview);
                step(4, 'Saw their preview');
                message('<p class="kit-info__title">Thank you</p><p>Here is a quick taster of your home page. Your project is now under review.</p>');
              }
            })
            .catch(function () { /* no taster this time: the full preview follows by email */ })
            .then(function () { show('psp-build-working', false); show('psp-build-full', true); });
        })
        .catch(function () {
          show('psp-build-working', false);
          message('<p class="kit-info__title">Sorry</p><p>Something went wrong sending your request. Please try again, or email us at ' + (document.body.getAttribute('data-email') || 'the address on our contact page') + '.</p>', true);
        })
        .then(function () { btn.disabled = false; });
    });
  }

  var dateEl = d.getElementById('psp-tdash-date');
  if (dateEl) dateEl.textContent = new Date().toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long' }) + ' · Your Business';

  /* Start: a choice from the address (?example=NN-TT, from an example website), else the remembered one */
  var m = location.search.match(/[?&]example=(\d\d-\d\d)/);
  var start = m ? m[1] : null;
  if (!start) { try { start = localStorage.getItem(KEY); } catch (e) {} }
  var q = location.search.match(/[?&]as=(\d\d(?:-[a-z0-9-]+)?)(?=&|$)/);
  var was = readAs(), as = q && catName[q[1].slice(0, 2)] ? { c: q[1], n: jobBox.value } : was;
  if (as) { mine.value = as.c.slice(0, 2); setJob(as.c, as.n); saveAs(as.c); }
  if (start && byCode[start]) {
    if (!mine.value) mine.value = start.slice(0, 2);
    sel.value = start.slice(0, 2);
    renderGrid(sel.value);
    choose(start, false);
    if (m) step(1, 'Picked a design');   /* pressed "Add to build my project" on an example website */
    if (m && !location.hash) setTimeout(function () { d.getElementById('stage-2').scrollIntoView({ block: 'start' }); }, 50);
  } else if (sel.value || mine.value) {
    if (!sel.value) sel.value = mine.value;
    renderGrid(sel.value);
  }
})();
