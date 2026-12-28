/* Professions first (28 Dec 2026): the "What do you do?" search, the A to Z view and "Show more designs".
   Everything here also works without this script: the form is sent to /websites, and the lists are plain links. */
(function () {
  'use strict';
  function el(tag, cls, text) { var x = document.createElement(tag); if (cls) x.className = cls; if (text) x.textContent = text; return x; }

  /* ---- the search ---- */
  document.querySelectorAll('.psp-finder--jobs').forEach(function (form) {
    var input = form.querySelector('.psp-finder__input'), out = form.querySelector('.psp-finder__results'), jobs = null, t, best = null;
    function link(job) {
      var a = el('a', 'psp-finder__job'); a.href = '/websites-for/' + job.s;
      a.appendChild(el('b', '', job.n)); a.appendChild(el('span', '', job.l));
      return a;
    }
    function show() {
      var typed = input.value.trim(); best = null;
      if (typed.length < 2) { out.textContent = ''; return; }
      if (!jobs) { window.pspJobs().then(function (j) { jobs = j; show(); }, function () {}); return; }
      var hits = jobs.find(typed, 6), top = hits.length ? hits[0].s : 0;
      var good = hits.filter(function (h) { return h.s >= 55 && h.s >= top - 25; }), list = good.length ? good : hits.slice(0, 3);
      if (good.length && (top >= 80 || good.length === 1)) best = good[0].j;
      out.textContent = '';
      out.appendChild(el('p', 'psp-finder__title', good.length ? 'Pick yours:' : list.length ? "We can't see that one yet. The nearest are:" : "We can't see that one yet, but we can still build for you."));
      if (list.length) {
        var ul = el('ul', 'psp-finder__list');
        list.forEach(function (h) { var li = el('li'); li.appendChild(link(h.j)); ul.appendChild(li); });
        out.appendChild(ul);
      }
      var call = el('p', 'psp-finder__call', good.length ? 'Not there? ' : 'Every business is different. ');
      var a = el('a', '', 'Tell us what you do'); a.href = '/contact?job=' + encodeURIComponent(typed);
      call.appendChild(a); out.appendChild(call);
    }
    input.addEventListener('focus', function () { window.pspJobs().then(function (j) { jobs = j; }, function () {}); });
    input.addEventListener('input', function () { clearTimeout(t); t = setTimeout(show, 100); });
    form.addEventListener('submit', function (e) {
      if (!jobs) return;                                     /* the list didn't load: let the server answer */
      e.preventDefault(); clearTimeout(t); show();
      if (best) location.href = '/websites-for/' + best.s;   /* a clear match: straight there */
    });
    form.addEventListener('keydown', function (e) {          /* up and down through the answers */
      if (e.key !== 'ArrowDown' && e.key !== 'ArrowUp') return;
      var all = [input].concat([].slice.call(out.querySelectorAll('.psp-finder__job'))), at = all.indexOf(document.activeElement);
      if (at < 0 || all.length < 2) return;
      e.preventDefault(); all[Math.max(0, Math.min(all.length - 1, at + (e.key === 'ArrowDown' ? 1 : -1)))].focus();
    });
  });

  /* ---- by type of work, or A to Z ---- */
  var box = document.querySelector('.psp-jobs');
  if (box) {
    var views = box.querySelector('.psp-jobs__views'), groups = box.querySelector('.psp-jobs__groups'), az = box.querySelector('.psp-jobs__az');
    views.hidden = false;
    var build = function () {
      if (az.firstChild) return;
      var by = {};
      [].slice.call(groups.querySelectorAll('.psp-jobs__list a')).map(function (a) { return a.cloneNode(true); })
        .sort(function (a, b) { return a.textContent.localeCompare(b.textContent, 'en', { sensitivity: 'base' }); })
        .forEach(function (a) { var c = a.textContent.charAt(0).toUpperCase(); if (!/[A-Z]/.test(c)) c = '0-9'; (by[c] = by[c] || []).push(a); });
      var bar = el('nav', 'psp-jobs__letters'); bar.setAttribute('aria-label', 'Jump to a letter'); az.appendChild(bar);
      Object.keys(by).sort().forEach(function (c) {
        var go = el('a', '', c); go.href = '#jobs-' + c; bar.appendChild(go);
        var s = el('section', 'psp-jobs__letter'); s.id = 'jobs-' + c; s.appendChild(el('h4', '', c));
        var ul = el('ul', 'psp-jobs__list'); by[c].forEach(function (a) { var li = el('li'); li.appendChild(a); ul.appendChild(li); });
        s.appendChild(ul);
        var up = el('a', 'psp-jobs__up', 'Back to the letters'); up.href = '#professions'; s.appendChild(up);
        az.appendChild(s);
      });
    };
    views.addEventListener('click', function (e) {
      var b = e.target.closest('button'); if (!b) return;
      var on = b.getAttribute('data-view') === 'az';
      if (on) build();
      groups.hidden = on; az.hidden = !on;
      views.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
    });
  }

  /* ---- more designs, twelve at a time ---- */
  var more = document.getElementById('psp-any-button'), store = document.getElementById('psp-any-more'), any = document.getElementById('psp-any');
  if (more && store && store.content) more.addEventListener('click', function (e) {
    var next = [].slice.call(store.content.children, 0, 12);
    if (!next.length) return;                                /* all shown: the link goes to every example */
    e.preventDefault();
    next.forEach(function (li) { any.appendChild(li); });
    next[0].querySelector('a').focus({ preventScroll: true });
    if (!store.content.children.length) more.textContent = 'See every example';
  });
})();
