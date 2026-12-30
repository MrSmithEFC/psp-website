#!/usr/bin/env python3
"""Refreshes the website's copy of the ONE profession list (made by the "every profession has an example" work).
   Reads   /mnt/project-files/new-examples/professions.json and jobmatch.js   (or the folder given)
   Also    finished/<number Name>/made-for.txt, for the colours and fonts of the websites made for one job
   Writes  includes/professions.json, includes/templates-made.json and assets/js/jobmatch.js
   Run it before building an upload, then: php scripts/check-professions.php"""
import json, os, re, shutil, sys
SRC = sys.argv[1] if len(sys.argv) > 1 else '/mnt/project-files/new-examples'
HERE = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
jobs = json.load(open(os.path.join(SRC, 'professions.json'), encoding='utf-8'))
out, seen = [], set()
for j in jobs:
    slug = re.sub(r'[^a-z0-9]+', '-', j['name'].lower()).strip('-')
    assert re.fullmatch(r'0[1-9]|1\d|2[0-5]', j['cat']) and j['slug'] == j['cat'] + '-' + slug, j['name']
    assert slug not in seen, 'two professions share an address: ' + slug
    seen.add(slug)
    # o: 1 = every design can be shown in this job's words (?as=NN-job), 0 = not yet
    out.append({'n': j['name'], 'c': j['cat'], 'w': j['words'], 'm': j['made'], 'o': int(bool(j['ownWords'] or j['fitsCategory']))})
out.sort(key=lambda j: j['n'].lower())
with open(os.path.join(HERE, 'includes/professions.json'), 'w', encoding='utf-8') as f:
    f.write('[\n' + ',\n'.join(json.dumps(j, ensure_ascii=False, separators=(',', ':')) for j in out) + '\n]\n')
shutil.copyfile(os.path.join(SRC, 'jobmatch.js'), os.path.join(HERE, 'assets/js/jobmatch.js'))
print(len(out), 'professions,', sum(1 for j in out if j['m']), 'with a website made for them')

# ---- colours and fonts of the extra websites, for Build your own (same letters as includes/templates.php) ----
def lum(h):
    c = [int(h[i:i + 2], 16) / 255 for i in (1, 3, 5)]
    c = [x / 12.92 if x <= .03928 else ((x + .055) / 1.055) ** 2.4 for x in c]
    return .2126 * c[0] + .7152 * c[1] + .0722 * c[2]
def contrast(a, b): x, y = sorted((lum(a), lum(b))); return (y + .05) / (x + .05)
def sat(h): c = [int(h[i:i + 2], 16) for i in (1, 3, 5)]; return max(c) - min(c)
def look(text):
    d = re.search(r'^DASHBOARD LOOK.*$', text, re.M | re.I)
    if d:
        g = dict(re.findall(r'(primary|accent|background|panel|text) (#[0-9A-F]{6})', d[0], re.I))
        if len(g) == 5: return {'bg': g['background'], 'tx': g['text'], 'pr': g['primary'], 'ac': g['accent'], 'pa': g['panel']}
    line = re.search(r'^COLOURS:.*$', text, re.M | re.I)
    hexes = list(dict.fromkeys(h.upper() for h in re.findall(r'#[0-9A-Fa-f]{6}', line[0]))) if line else []
    if len(hexes) < 3: return None
    bg = max(hexes, key=lum); tx = min(hexes, key=lum); left = [h for h in hexes if h not in (bg, tx)]
    pr = next((h for h in left if contrast(h, bg) >= 4.5), tx)
    left = [h for h in left if h != pr]
    ac = max(left or [pr], key=sat)
    pale = [h for h in left if h != ac and contrast(h, tx) >= 7]
    pa = max(pale, key=lum) if pale else '#' + ''.join('%02X' % round(int(bg[i:i + 2], 16) * .9 + int(pr[i:i + 2], 16) * .1) for i in (1, 3, 5))
    return {'bg': bg, 'tx': tx, 'pr': pr, 'ac': ac, 'pa': pa}
have = set(re.findall(r"'c' => '(\d\d-\d\d)'", open(os.path.join(HERE, 'includes/templates.php'), encoding='utf-8').read()))
extra, base = [], os.path.join(SRC, 'finished')
for folder in sorted(os.listdir(base)):
    code, made = folder[:5], os.path.join(base, folder, 'made-for.txt')
    if code in have or not re.fullmatch(r'\d\d-\d\d', code): continue
    text = open(made, encoding='utf-8').read() if os.path.exists(made) else ''
    colours, fonts = look(text), re.search(r'^FONTS?:(.*)$', text, re.M | re.I)
    if not colours or not fonts: print('NO COLOURS OR FONTS in made-for.txt:', folder); continue
    f = [re.sub(r'\(.*?\)|\b(Bold|\d{3})\b| and .*| in .*', '', x).strip() for x in re.sub(r'\([^)]*\)', '', fonts[1].replace('+', ',')).split(',')]
    f = [x for x in f if re.fullmatch(r'[A-Z][A-Za-z0-9 ]+', x) and 'licence' not in x.lower()]
    if not f: print('NO FONT NAME:', folder); continue
    extra.append({'c': code, 'n': folder[6:], **colours, 'hf': f[0], 'bf': f[1] if len(f) > 1 else f[0]})
    if contrast(colours['bg'], colours['tx']) < 7 or contrast(colours['bg'], colours['pr']) < 4.5: print('LOW CONTRAST, check by eye:', extra[-1])
with open(os.path.join(HERE, 'includes/templates-made.json'), 'w', encoding='utf-8') as f:
    f.write('[\n' + ',\n'.join(json.dumps(x, ensure_ascii=False) for x in extra) + '\n]\n')
print(len(extra), 'looks for websites made for one job')
lost = {m for j in out for m in j['m']} - have - {x['c'] for x in extra}
if lost: sys.exit('STOP: no colours or fonts for ' + ', '.join(sorted(lost)) + '. Put them right before committing.')
