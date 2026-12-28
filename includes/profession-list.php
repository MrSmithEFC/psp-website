<?php
/**
 * Every profession on the Websites page: grouped under quiet headings (the 25 categories' short names), a few showing and
 * the rest under "Show all". assets/js/professions.js adds the A to Z view from these same links. Works without JavaScript.
 */
require_once __DIR__ . '/professions.php';
$groups = array_fill_keys(array_keys(PSP_PROFESSION_GROUPS), []);
foreach (psp_professions() as $p) if (isset($groups[$p['c']])) $groups[$p['c']][$p['n']] = $p;
$total = array_sum(array_map('count', $groups));
$row = function (array $p): void { ?><li><a href="/websites-for/<?= e($p['s']) ?>"><?= e($p['n']) ?></a></li><?php };
?>
<div class="psp-jobs" id="professions">
    <div class="psp-jobs__top">
        <h3 class="kit-h3">Or pick from <?= number_format($total) ?> professions</h3>
        <div class="psp-jobs__views" role="group" aria-label="How to list them" hidden>
            <button type="button" data-view="work" aria-pressed="true">By type of work</button>
            <button type="button" data-view="az" aria-pressed="false">A to Z</button>
        </div>
    </div>
    <div class="psp-jobs__groups">
        <?php foreach (PSP_PROFESSION_GROUPS as $n => [$heading, $first]):
            $in = $groups[$n]; if (!$in) continue;
            $top = array_values(array_intersect_key(array_merge(array_flip($first), $in), array_intersect_key(array_flip($first), $in)));
            $rest = array_values(array_diff_key($in, array_flip($first)));
            if (count($top) < 6) { $top = array_merge($top, array_splice($rest, 0, 8 - count($top))); } ?>
        <section class="psp-jobs__group" id="cat-<?= $n ?>" aria-labelledby="cat-<?= $n ?>-t">
            <h4 id="cat-<?= $n ?>-t"><?= e($heading) ?></h4>
            <ul class="psp-jobs__list"><?php foreach ($top as $p) $row($p); ?></ul>
            <?php if ($rest): ?>
            <details>
                <summary><span class="psp-jobs__more">Show <?= count($rest) ?> more</span><span class="psp-jobs__less">Show fewer</span></summary>
                <ul class="psp-jobs__list"><?php foreach ($rest as $p) $row($p); ?></ul>
            </details>
            <?php endif; ?>
        </section>
        <?php endforeach; ?>
        <section class="psp-jobs__group psp-jobs__group--you psp-cream-card">
            <h4>Can't see yours?</h4>
            <p>We build for many more. Tell us what you do and we'll show you what your website could do.</p>
            <a class="kit-btn" href="/contact">Tell us what you do</a>
        </section>
    </div>
    <div class="psp-jobs__az" hidden></div>
</div>
