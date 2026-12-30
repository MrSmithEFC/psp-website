<?php
/**
 * "What do you do?" search (websites.php, websites-for.php and the home page). As you type, assets/js/professions.js shows the best
 * matching professions; each goes to its own page (/websites-for/plumber). Without JavaScript the form is sent to
 * /websites and the same results are worked out here.
 */
require_once __DIR__ . '/professions.php';

function profession_finder(string $label = 'What do you do?', bool $popular = true): void
{
    $q = mb_substr(trim(is_string($_GET['business'] ?? null) ? $_GET['business'] : ''), 0, 60);
    $hits = $q !== '' ? psp_profession_search($q) : [];
    $good = array_values(array_filter($hits, fn($h) => $h[1] >= 55 && $h[1] >= $hits[0][1] - 25));
    $show = $good ?: array_slice($hits, 0, 3);
    $all = psp_professions(); ?>
<form class="psp-finder psp-finder--jobs" method="get" action="/websites#examples" role="search">
    <label class="psp-finder__label" for="psp-finder-q"><?= e($label) ?></label>
    <div class="psp-finder__row">
        <svg class="psp-finder__glass" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>
        <input class="psp-finder__input" id="psp-finder-q" name="business" type="search" autocomplete="off" maxlength="60" enterkeyhint="search"
               placeholder="Plumber, florist..." value="<?= e($q) ?>" aria-describedby="psp-finder-help">
        <button class="kit-btn psp-finder__go" type="submit">Find</button>
    </div>
    <p class="psp-finder__help" id="psp-finder-help">Type it your own way. Spelling doesn't need to be perfect.</p>
    <div class="psp-finder__results" aria-live="polite"><?php if ($q !== ''): ?>
        <p class="psp-finder__title"><?= $good ? 'Pick yours:' : ($show ? 'We can\'t see that one yet. The nearest are:' : 'We can\'t see that one yet, but we can still build for you.') ?></p>
        <?php if ($show): ?><ul class="psp-finder__list">
            <?php foreach ($show as [$p]): ?>
            <li><a class="psp-finder__job" href="/websites-for/<?= e($p['s']) ?>"><b><?= e($p['n']) ?></b><span><?= e(psp_profession_line($p)) ?></span></a></li>
            <?php endforeach; ?>
        </ul><?php endif; ?>
        <p class="psp-finder__call"><?= $good ? 'Not there?' : 'Every business is different.' ?> <a href="/contact?job=<?= rawurlencode($q) ?>">Tell us what you do</a></p>
    <?php endif; ?></div>
    <?php if ($popular): ?>
    <div class="psp-popular">
        <p class="psp-popular__title" id="psp-popular">Popular</p>
        <ul aria-labelledby="psp-popular">
            <?php foreach (PSP_PROFESSION_POPULAR as $name): $s = str_replace(' ', '-', PspJobMatch::plain($name)); if (!isset($all[$s])) continue; ?>
            <li><a href="/websites-for/<?= e($s) ?>"><?= e($name) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
</form>
<?php }
