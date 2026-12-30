/* Savings calculator (/savings) and token estimator (/estimate). */
(function () {
  'use strict';
  function money(n) { return '£' + Math.round(n).toLocaleString('en-GB'); }

  /* ---- Savings calculator ---- */
  var sv = document.querySelector('[data-psp-savings]');
  if (sv) {
    var out = function (k) { return sv.querySelector('[data-out="' + k + '"]'); };
    var update = function () {
      var month = 0, count = 0;
      sv.querySelectorAll('.psp-tool').forEach(function (row) {
        var on = row.querySelector('[data-tool]').checked;
        var val = parseFloat(row.querySelector('[data-monthly]').value) || 0;
        row.classList.toggle('is-on', on);
        if (on) { month += Math.max(0, val); count++; }
      });
      out('month').textContent = money(month);
      out('year').textContent = money(month * 12);
      var y2 = document.querySelector('[data-out="year2"]'); if (y2) y2.textContent = money(month * 12);
      out('three').textContent = money(month * 36);
      out('count').textContent = count;
      out('message').textContent = count === 0
        ? 'Tick the tools you use to see your total.'
        : 'That\'s ' + money(month * 36) + ' over three years on ' + count + ' separate tool' + (count === 1 ? '' : 's') +
          ', and the bills carry on every month. We could plan them as one system, bought once and yours to use forever, so that money builds something for your business instead. You\'d just pay for hosting.';
    };
    sv.addEventListener('input', update);
    sv.addEventListener('change', update);
    // Changing an amount ticks that tool, as you clearly pay for it
    sv.querySelectorAll('[data-monthly]').forEach(function (inp) {
      inp.addEventListener('input', function () {
        var box = inp.closest('.psp-tool').querySelector('[data-tool]');
        if ((parseFloat(inp.value) || 0) > 0) box.checked = true;
      });
    });
    update();
  }

  /* ---- Token estimator ---- */
  var es = document.querySelector('[data-psp-estimate]');
  if (es) {
    var packs = JSON.parse(es.getAttribute('data-packs') || '[]');
    // Cheapest way to buy at least n tokens with the packs on offer
    var cost = function (n) {
      if (n <= 0) return 0;
      var top = n + Math.max.apply(null, packs.map(function (p) { return p.tokens; }));
      var best = [0];
      for (var t = 1; t <= top; t++) {
        best[t] = Infinity;
        packs.forEach(function (p) { if (t >= p.tokens && best[t - p.tokens] + p.price < best[t]) best[t] = best[t - p.tokens] + p.price; });
      }
      var m = Infinity;
      for (var k = n; k <= top; k++) if (best[k] < m) m = best[k];
      return m;
    };
    var o = function (k) { return es.querySelector('[data-out="' + k + '"]'); };
    var range = function (a, b, fmt) { return a === b ? fmt(a) : fmt(a) + ' to ' + fmt(b); };
    var est = function () {
      es.querySelectorAll('[data-part]').forEach(function (box) {
        var part = es.querySelector('.psp-est__part[data-for="' + box.getAttribute('data-part') + '"]');
        if (part) part.hidden = !box.checked;
      });
      var any = Array.prototype.some.call(es.querySelectorAll('[data-part]'), function (b) { return b.checked; });
      var lo = 0, hi = 0;
      if (any) {
        es.querySelectorAll('input[data-min]:checked').forEach(function (inp) {
          if (inp.closest('.psp-est__part[hidden]')) return;
          lo += +inp.getAttribute('data-min'); hi += +inp.getAttribute('data-max');
        });
      }
      // Dashboard add-ons: each at its own price; picks saving when enough are taken at once (rounded up to whole tokens)
      var picks = JSON.parse(es.getAttribute('data-picks') || '{}'), addTotal = 0, addCount = 0, saving = 0;
      var dash = es.querySelector('.psp-est__part[data-for="dashboard"]');
      if (any && dash && !dash.hidden) {
        es.querySelectorAll('input[data-addon]:checked').forEach(function (inp) { addTotal += +inp.getAttribute('data-addon'); addCount++; });
        if (picks.percent > 0 && addCount >= (picks.min || 3)) saving = addTotal - Math.ceil(addTotal * (100 - picks.percent) / 100);
        lo += addTotal - saving; hi += addTotal - saving;
      }
      var sRow = es.querySelector('[data-saving-row]');
      if (sRow) { sRow.hidden = saving <= 0; o('saving').textContent = '\u2212' + saving + (saving === 1 ? ' token' : ' tokens') + ' (' + picks.percent + '% off)'; }
      o('tokens').textContent = range(lo, hi, function (n) { return n; });
      var t2 = document.querySelector('[data-out="tokens2"]'); if (t2) t2.textContent = o('tokens').textContent;
      o('hours').textContent = range(lo / 2, hi / 2, function (n) { return n.toLocaleString('en-GB'); }) + ' hours';
      o('cost').textContent = range(cost(lo), cost(hi), money);
    };
    es.addEventListener('change', est);
    est();
  }

  /* On phones the total sits below the list, so a small bar shows it while you tick */
  var mini = document.querySelector('[data-mini]');
  var panel = document.querySelector('.psp-calc__panel');
  var result = document.getElementById('psp-total');
  if (mini && panel && result && 'IntersectionObserver' in window) {
    var inPanel = false, inResult = false;
    var show = function () { mini.hidden = !(inPanel && !inResult); };
    new IntersectionObserver(function (e) { inPanel = e[0].isIntersecting; show(); }).observe(panel);
    new IntersectionObserver(function (e) { inResult = e[0].isIntersecting; show(); }).observe(result);
  }
})();
