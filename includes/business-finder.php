<?php
/**
 * "Find your business" box above the 25 website categories (websites.php).
 * As you type (assets/js/site.js) it shows the best matching categories as buttons;
 * pressing one scrolls to that category and lights it up. No exact match: the nearest
 * 2-3 categories, plus "Book a free call". Without JavaScript the form is sent and
 * the same results are worked out here (includes/business-search.php).
 * Sets $finder_found (category indexes to light up) for websites.php.
 */
require_once __DIR__ . '/business-search.php';
require_once __DIR__ . '/example-lookup.php';
$finder_titles = require __DIR__ . '/examples.php';
$finder_words = require __DIR__ . '/business-keywords.php';
$finder_jobs = business_job_names();
$finder_specials = example_specials();
$finder_data = [];
foreach ($finder_titles as $i => [$t]) {
    $finder_data[] = ['n' => str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT), 't' => $t, 'k' => array_merge($finder_words[$i], [$t]), 'j' => $finder_jobs[$i]];
}
$finder_q = trim((string)($_GET['business'] ?? ''));
$finder_q = mb_substr($finder_q, 0, 60);
$finder_hits = $finder_q !== '' ? business_matches($finder_q) : [];
$finder_top = $finder_hits[0]['score'] ?? 0;
$finder_good = array_values(array_filter($finder_hits, fn($m) => $m['score'] >= 70 && $m['score'] >= $finder_top - 5));
$finder_special = array_values(array_filter($finder_specials, fn($x) => preg_match('/\b' . $x['w'] . '/i', $finder_q)));
$finder_found = array_map(fn($m) => $m['index'], $finder_good ?: []);
?>
<form class="psp-finder" method="get" action="/websites#examples" role="search" data-finder='<?= e(json_encode($finder_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>' data-specials='<?= e(json_encode($finder_specials, JSON_UNESCAPED_SLASHES)) ?>'>
    <label class="psp-finder__label" for="psp-finder-q">Find your business</label>
    <div class="psp-finder__row">
        <input class="psp-finder__input" id="psp-finder-q" name="business" type="search" autocomplete="off" maxlength="60"
               placeholder="Type your business, e.g. bakery, plumber, hair salon" value="<?= e($finder_q) ?>"
               aria-describedby="psp-finder-help" aria-controls="psp-finder-results">
        <button class="kit-btn psp-finder__go" type="submit">Find</button>
    </div>
    <p class="psp-finder__help" id="psp-finder-help">We'll take you straight to the right kind of website.</p>
    <div class="psp-finder__results" id="psp-finder-results" aria-live="polite"><?php if ($finder_q !== ''): ?>
            <?php $show = $finder_good ?: $finder_hits; ?>
            <?php if ($show): ?>
            <p class="psp-finder__title"><?= $finder_good ? (count($finder_good) > 1 ? 'Best matches' : 'Best match') : 'No exact match. Nearest matches:' ?></p>
            <div class="psp-finder__buttons">
                <?php foreach ($finder_special as $x): ?>
                <a class="kit-btn psp-finder__special" href="<?= e($x['u']) ?>" target="_blank" rel="noopener"><?= e($x['t']) ?><?= new_tab_mark() ?></a>
                <?php endforeach; ?>
                <?php foreach ($show as $m): $n = str_pad((string)($m['index'] + 1), 2, '0', STR_PAD_LEFT); ?>
                <a class="kit-btn psp-finder__hit" href="#cat-<?= $n ?>"><span class="psp-finder__num"><?= $n ?></span> <?= e($finder_titles[$m['index']][0]) ?></a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="psp-finder__title">We build for many more businesses than these.</p>
            <?php endif; ?>
            <p class="psp-finder__call"><?= $finder_good ? 'Not quite right?' : 'Not sure which fits?' ?> <a class="kit-btn kit-btn--outline-on-dark kit-btn--small" href="/contact">Book a free call</a></p>
        <?php endif; ?></div>
</form>
