/* Paul Smith Publications - finds the job in whatever somebody types about themselves: "I am a farmer", "we run a small chippy",
   "my husband's a plummer", "I fix cars". One set of rules for every search box (the examples and the website).
   PSP_JOBMATCH.make(list) with list = [{ n: name, w: [other words], ... }] gives find(text, limit) -> [{ j: item, s: score 0-100 }]. */
(function (root) {
  'use strict';
  function plain(s) {
    s = String(s || '').toLowerCase().replace(/[\u2018\u2019'`]/g, '').replace(/&/g, ' and ').replace(/\+/g, ' plus ');
    if (s.normalize) s = s.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    return s.replace(/[^a-z0-9]+/g, ' ').trim();
  }
  function set(t) { var o = {}; t.split(' ').forEach(function (w) { o[w] = 1; }); return o; }
  /* words that say nothing about the job */
  var STOP = set('a an the i im am ive id we were are is it its hes shes he she they theyre my our his her me us you your be been being was have has had got do does did doing run runs running ' +
    'own owns owner work works working as at in on of for with from to and or but who that which also just really very well hi hello hey please want wanted wants need needs needed looking look like would ' +
    'example examples show find get job jobs career called name small little big large new start starting started startup up near uk england scotland wales ireland there here some various sort kind type currently now years year ago by offer offers offering provide provides providing sell sells selling ' +
    'husband wife partner boss profession professional trade qualified experienced trained registered certified specialist specialists expert experts provider providers old after around round all lots every other people peoples someone living');
  /* words that only count when the rest fits too */
  var SOFT = set('business businesses company companies firm firms ltd limited service services website websites web site sites page make made making local independent family self employed freelance freelancer part full time home based person man woman lady guy boy team group things stuff care ' +
    'mum mam dad mother father brother sister son daughter friend mate worker');
  /* words shared by dozens of jobs: they never decide on their own */
  var WIDE = set('repair repairs hire rental shop store school club centre center instructor teacher maker engineer consultant agent agency manager clinic design designer cleaning cleaner clean installer fitter operator hall lesson class classes training trainer driver driving therapist adviser contractor dealer seller technician supplier supply delivery builder building build equipment machine mobile online private personal officer park event events assistant removal maintenance studio house general commercial electric party old fix install teach drive hiring buy grow office space music food product hand public animal garden test testing outdoor street social community sport car write machinery industrial digital creative coach young youth adult medical');
  var SKIP = {}, kk; for (kk in STOP) SKIP[kk] = 1; for (kk in SOFT) SKIP[kk] = 1;
  var IRREG = { men: 'man', women: 'woman', children: 'child', childrens: 'child', kids: 'kid', wolves: 'wolf', knives: 'knife', halves: 'half', lorries: 'lorry', photos: 'photo', videos: 'video', movies: 'movie', cookies: 'cookie', brownies: 'brownie', gas: 'gas', bus: 'bus', buses: 'bus', tennis: 'tennis', pilates: 'pilates', news: 'news', glasses: 'glasses', accounts: 'accounts', chess: 'chess', christmas: 'christmas', canvas: 'canvas', status: 'status', sos: 'sos' };
  function one(w) {                                        /* plural to single */
    if (IRREG[w]) return IRREG[w];
    if (w.length > 4 && /ies$/.test(w)) return w.slice(0, -3) + 'y';
    if (w.length > 4 && /(ch|sh|x|ss|zz)es$/.test(w)) return w.slice(0, -2);
    if (w.length > 3 && /s$/.test(w) && !/(ss|us|is)$/.test(w)) return w.slice(0, -1);
    return w;
  }
  function stem(w) {                                       /* plumber, plumbing, plumb: the same root */
    var r = w.replace(/(ographer|ography)$/, 'ograph').replace(/(ologist|ology)$/, 'olog').replace(/(ing|ers|er|or|ist|ery|ed)$/, '');
    if (r.length < 4) return w;
    return r.replace(/([bdgklmnprt])\1$/, '$1').replace(/e$/, '');
  }
  function toks(s) { return plain(s).split(' ').filter(Boolean).map(one); }
  function dist(a, b) {
    var n = a.length, m = b.length, r = [], i, j;
    if (Math.abs(n - m) > 2) return 9;
    for (i = 0; i <= n; i++) r[i] = [i];
    for (j = 0; j <= m; j++) r[0][j] = j;
    for (i = 1; i <= n; i++) for (j = 1; j <= m; j++) {
      var c = a[i - 1] === b[j - 1] ? 0 : 1;
      r[i][j] = Math.min(r[i - 1][j] + 1, r[i][j - 1] + 1, r[i - 1][j - 1] + c);
      if (i > 1 && j > 1 && a[i - 1] === b[j - 2] && a[i - 2] === b[j - 1]) r[i][j] = Math.min(r[i][j], r[i - 2][j - 2] + 1);
    }
    return r[n][m];
  }
  function make(list) {
    var vocab = {}, ways = [];
    list.forEach(function (j) {
      [j.n].concat(j.w || []).forEach(function (t, k) {
        var w = toks(t); if (!w.length) return;
        var core = w.filter(function (x) { return !SKIP[x]; }); if (!core.length) core = w;
        w.forEach(function (x) { vocab[x] = 1; });
        ways.push({ j: j, k: k, core: core, full: w.join(' '), st: core.map(stem), soft: w.filter(function (x) { return SOFT[x] && core.indexOf(x) < 0; }) });
      });
    });
    var known = Object.keys(vocab), roots = {}; known.forEach(function (x) { roots[stem(x)] = 1; });
    function mend(w) {                                     /* a spelling slip: the nearest word we know, or the word itself */
      if (vocab[w] || SKIP[w] || w.length < 5 || roots[stem(w)]) return w;
      var most = w.length < 8 ? 1 : 2, best = null, bd = 9;
      known.forEach(function (k) {
        if (k.length < 4) return;
        var d = dist(w, k); if (d > most) return;
        if (k[0] !== w[0]) d += w.length < 7 ? 2 : .6;
        if (k.length > 5 && stem(k) === stem(w)) d -= .3;
        if (d < bd) { bd = d; best = k; }
      });
      return best && bd <= most ? best : w;
    }
    function find(text, limit, typing) {
      var raw = toks(text), i; if (!raw.length || raw.join('').length < 2) return [];
      var last = raw.length - 1;
      var words = raw.map(function (w, x) { return typing && x === last && known.some(function (k) { return k.indexOf(w) === 0; }) ? w : mend(w); });
      var mended = words.join(' ') !== raw.join(' ');
      var q = words.filter(function (w) { return !SKIP[w]; }); if (!q.length) q = words;
      var full = words.join(' '), qs = q.map(stem), hits = [];
      function has(w, x, part) {                           /* 1 the same word, .9 the same root, .8 still being typed */
        for (var k = 0, b = 0; k < w.core.length; k++) { if (w.core[k] === q[x]) return 1; if (w.st[k] === qs[x]) b = Math.max(b, .9); else if (part && x === q.length - 1 && q[x].length > 1 && w.core[k].indexOf(q[x]) === 0) b = Math.max(b, .85); }
        return b;
      }
      ways.forEach(function (w) {
        var s = 0, x, got = 0, sum = 0, first = 99;
        if (w.full === full || w.full === raw.join(' ')) s = 100;
        else {
          for (x = 0; x < q.length; x++) { var h = has(w, x, typing !== false); if (h) { got++; sum += h; if (first === 99) first = x; } }
          if (!got) return;
          var covered = w.core.filter(function (c, k) { return q.indexOf(c) >= 0 || qs.indexOf(w.st[k]) >= 0; }).length;
          var good = sum / got;
          if (got === q.length && covered === w.core.length) s = (q.join(' ') === w.core.join(' ') ? 97 : 90 + 4 * good) - (1 - good) * 10;
          else if (covered === w.core.length) s = 62 + 24 * Math.min(1, w.core.length / q.length) + Math.min(6, w.core.join('').length / 3) - first * 1.5 - (1 - good) * 20;      /* all of the job's words are in what they said */
          else if (got === q.length) s = 58 + 24 * (q.length / w.core.length) - (1 - good) * 20 + (w.core[0].indexOf(q[0]) === 0 ? 4 : 0);                                       /* all of their words are in the job */
          else s = got > 1 ? 30 + 20 * got / Math.max(q.length, w.core.length) : 0;
          if (s && s < 90) {                                /* only an everyday word like "repair" or "shop" in common: not a match */
            var real = q.some(function (c, y) { return !WIDE[c] && has(w, y, typing !== false); });
            if (!real && (got < 2 || q.some(function (c, y) { return !WIDE[c] && !has(w, y, false); }))) s -= (got === q.length && got === 1) ? 6 : 30;
          }
          s -= w.soft.filter(function (c) { return raw.indexOf(c) < 0 && words.indexOf(c) < 0; }).length * (w.core.length === 1 ? 5 : 2);
        }
        if (s && w.k === 0) s += 1.5;
        if (s) hits.push({ j: w.j, s: s - (mended ? 4 : 0) });
      });
      hits.sort(function (a, b) { return b.s - a.s || a.j.n.length - b.j.n.length; });
      var out = [], seen = [];
      for (i = 0; i < hits.length && out.length < (limit || 5); i++) if (seen.indexOf(hits[i].j) < 0) { seen.push(hits[i].j); out.push(hits[i]); }
      return out;
    }
    return { find: find };
  }
  var api = { make: make, plain: plain };
  if (typeof module !== 'undefined' && module.exports) module.exports = api; else root.PSP_JOBMATCH = api;
})(typeof window !== 'undefined' ? window : this);
