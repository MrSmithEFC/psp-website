/* A street of front doors. Best for: rooms in a hotel, homes to let, meet the team, classrooms, an advent calendar.
   On each <article>: data-door="#7a1f2b" for a chosen door colour (otherwise doors are painted from the site's colours), data-number="12". */
Wow.add('doors', { mount: function (api) {
  var el = api.el, text = api.text, c = api.colours, stage = api.stage, row = el('div', 'do-row'), room = null, busy = false; stage.append(row);
  var tins = [c.brand, api.mix(c.accent, [30, 30, 36], .35), api.mix(c.ink, c.brand, .35), api.mix(c.brand, [255, 255, 255], .38), api.mix(c.brand, c.accent, .5), api.mix(c.brand, [0, 0, 0], .45)];
  var doors = api.items.map(function (it, i) {
    var h = el('div', 'do-house'), b = el('button', 'do-frame'), hole = el('span', 'do-hole'), d = el('span', 'do-door', '<i></i><i></i><u></u><i></i><i></i><s></s>'), fan = el('span', 'do-fan'); b.type = 'button';
    d.style.setProperty('--dc', it.data.door || api.css(tins[i % tins.length])); fan.append(text('em', '', it.data.number || String(i + 1))); hole.append(api.photo(it), d);
    var s = el('span', 'do-surround'); s.append(fan, hole); b.append(s, el('span', 'do-step'), text('span', 'do-name', it.title)); b.setAttribute('aria-label', 'Open the door to ' + it.title); b.onclick = function () { open(i); }; h.append(b); row.append(h); return b;
  });
  api.size(stage, function (w) { var n = api.items.length, k = w < 560 ? 2 : w < 900 ? 3 : Math.min(n, 6); if (n % k && w >= 560) k = n % 3 ? Math.min(n, k) : 3; row.style.setProperty('--do-n', k); });
  function open(i) {
    if (busy || room) return; busy = true; var b = doors[i]; b.classList.add('is-open'); api.say('Opening ' + api.items[i].title);
    api.later(function () { step(i); busy = false; }, api.calm ? 1 : 720);
  }
  function step(i) {                                       // walk through: the doorway grows until you are in the room
    var it = api.items[i], S = stage.getBoundingClientRect(), D = doors[i].querySelector('.do-hole').getBoundingClientRect(); room = el('div', 'do-room'); var note = el('div', 'do-note'), acts = el('div'), pic = api.photo(it); pic.alt = it.alt;
    note.append(text('h3', '', it.title), text('p', '', it.text), acts);
    if (it.link) { var a = text('a', 'wow-btn is-main', it.link.text); a.href = it.link.href; a.style.textDecoration = 'none'; acts.append(a); }
    var back = api.button('Close the door', leave, { into: acts, main: !it.link }); api.button('Next door', function () { leave(); setTimeout(function () { open((i + 1) % doors.length); }, api.calm ? 5 : 560); }, { into: acts });
    /* on a phone the street is tall, so keep the room to the part you can see */
    var tall = Math.min(S.height, innerHeight * .82), top = Math.max(0, Math.min(D.top - S.top + D.height / 2 - tall / 2, S.height - tall)); room.style.inset = top + 'px 0 auto'; room.style.height = tall + 'px';
    room.append(pic, note); stage.append(room); var box = room.getBoundingClientRect(); room.i = i;
    room.from = 'inset(' + Math.max(0, D.top - box.top) + 'px ' + Math.max(0, box.right - D.right) + 'px ' + Math.max(0, box.bottom - D.bottom) + 'px ' + Math.max(0, D.left - box.left) + 'px)';
    if (!api.calm) { room.animate([{ clipPath: room.from }, { clipPath: 'inset(0 0 0 0)' }], { duration: 760, easing: 'cubic-bezier(.6,0,.2,1)' }); pic.animate([{ transform: 'scale(1.25)' }, { transform: 'none' }], { duration: 1500, easing: 'cubic-bezier(.2,.7,.2,1)' }); note.animate([{ opacity: 0, transform: 'translateY(30px)' }, { opacity: 0, transform: 'translateY(30px)', offset: .5 }, { opacity: 1, transform: 'none' }], { duration: 1100 }); }
    back.focus({ preventScroll: true }); room.addEventListener('keydown', function (e) { if (e.key === 'Escape') leave(); });
  }
  function leave() {
    if (!room) return; var r = room, b = doors[r.i]; room = null; function shut() { r.remove(); b.classList.remove('is-open'); b.focus({ preventScroll: true }); }
    if (api.calm) return shut(); r.animate([{ clipPath: 'inset(0 0 0 0)' }, { clipPath: r.from }], { duration: 430, easing: 'cubic-bezier(.5,0,.3,1)', fill: 'forwards' }).onfinish = shut;
  }
  api.button('Open a door for me', function () { open(Math.floor(Math.random() * doors.length)); }, { main: true });
  if (!api.calm) api.seen(function () { doors.forEach(function (b, i) { api.later(function () { b.querySelector('.do-door').animate([{ transform: 'rotateY(0)' }, { transform: 'rotateY(-30deg)' }, { transform: 'rotateY(0)' }], { duration: 900, easing: 'ease-in-out' }); }, 300 + i * 140); }); });
} });
