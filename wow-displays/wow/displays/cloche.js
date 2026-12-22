/* Under the silver dome. Best for: restaurants, cafes, caterers, private chefs, cake makers.
   On each <article>: data-price. On the section: data-menu (title on the menu card). Square-ish photos look best on the plate. */
Wow.add('cloche', { mount: function (api) {
  var el = api.el, text = api.text, items = api.items, stage = api.stage, inn = el('div', 'cl-in'), plate = el('button', 'cl-plate'), dish = el('span', 'cl-dish'), card = el('div', 'cl-card'), ul = el('ul'), say = text('p', 'cl-say', '');
  plate.type = 'button'; plate.append(dish, el('span', 'cl-steam', '<i></i><i></i><i></i>'), el('span', 'cl-lid')); card.append(text('h3', '', api.options.menu || 'Tonight'), ul, say); inn.append(plate, card); stage.append(inn);
  var now = 0, up = false, pic = api.photo(items[0]), wait = 0; dish.append(pic);
  var rows = items.map(function (it, i) { var li = el('li'), b = el('button'); b.type = 'button'; b.append(text('b', '', it.title), text('span', '', it.data.price || '')); b.onclick = function () { serve(i); }; li.append(b); ul.append(li); api.ready(it.img); return b; });
  function lid(open) { up = open; stage.classList.toggle('cl-up', open); plate.setAttribute('aria-label', (open ? 'Cover ' : 'Lift the lid on ') + items[now].title); b.textContent = open ? 'What else is there?' : 'Lift the lid'; }
  function words() { rows.forEach(function (r, i) { r.setAttribute('aria-pressed', i === now); }); say.textContent = items[now].text; }
  function serve(i) { clearTimeout(wait); if (i === now && up) return; var was = up; lid(false); now = i; words(); wait = api.later(function () { pic.src = items[i].img; wait = api.later(function () { lid(true); api.say(items[i].title + '. ' + items[i].text); }, api.calm ? 1 : 260); }, was && !api.calm ? 880 : 1); }
  plate.addEventListener('click', function () { clearTimeout(wait); lid(!up); });
  var b = api.button('Lift the lid', function () { up ? serve((now + 1) % items.length) : lid(true); }, { main: true });
  words(); lid(false); api.seen(function () { wait = api.later(function () { lid(true); }, 900); });
} });
