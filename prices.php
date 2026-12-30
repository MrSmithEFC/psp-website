<?php
// PRICES IN TOKENS (2026-12-14). Every number on this page comes from the master price list on Mr Smith's
// own dashboard (includes/price-list.php), so change prices THERE. Token packs too (config.php only until then).
$page = [
    'title' => 'Prices',
    'description' => 'What websites, software, dashboards, add-ons and hosting cost in PSP tokens, and what tokens cost.',
    'nav' => 'prices',
];
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/price-list.php';
psp_price_items();   // refreshes the kept copy when it is an hour old
$config['token_packs'] = psp_token_packs($config['token_packs']);
page_hero('Prices', 'Every price, in tokens', 'One token is 30 minutes of work. You buy tokens in packs, and the bigger the pack, the less each token costs.', 'package.jpg');
$groups = psp_price_groups();
$addOns = $groups['Dashboard add-ons'] ?? [];
unset($groups['Dashboard add-ons']);
$bands = [];
foreach ($addOns as $a) {
    $bands[$a['tokens_from']][] = $a['name'];
}
ksort($bands);
?>
<section class="kit-section">
<div class="kit-container">
    <?php section_head('Tokens', 'What tokens cost', 'Tokens last 12 months from when you buy them, and the oldest are always used first.'); ?>
    <div class="kit-grid kit-grid--4 psp-light-grid psp-packs">
        <?php foreach ($config['token_packs'] as $p): ?>
        <article class="psp-light-card psp-pack">
            <h3 class="kit-h3 psp-light-card__title"><?= (int)$p['tokens'] ?> token<?= $p['tokens'] > 1 ? 's' : '' ?></h3>
            <p class="psp-pack__price"><?= e($p['price']) ?></p>
            <?php if ($p['each']): ?><p class="psp-pack__each"><?= e($p['each']) ?></p><?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div>
</div>
</section>

<section class="kit-section kit-section--alt" id="what-things-cost">
<div class="kit-container">
    <?php section_head('Our work', 'What things cost', 'Every project is different, so most of these are "from" prices. After your free consultation you get a written plan with every part costed in tokens, and nothing starts until you\'re happy with it. The pound figures show the range from our best-value pack (£' . number_format(min(array_map(fn($p) => (float)preg_replace('/[^\d.]/', '', $p['price']) / $p['tokens'], $config['token_packs'])), 0) . ' a token) to a single token (£' . number_format(max(array_map(fn($p) => (float)preg_replace('/[^\d.]/', '', $p['price']) / $p['tokens'], $config['token_packs'])), 0) . ').'); ?>
    <div class="kit-grid kit-grid--2 psp-light-grid psp-replace">
        <?php foreach ($groups as $cat => $items): ?>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><?= e($cat) ?></h3>
            <ul class="psp-replace__list">
                <?php foreach ($items as $it): ?>
                <li><span class="psp-replace__addon"><?= e($it['name']) ?></span><span class="psp-replace__instead"><?= e(psp_price_label($it, true)) ?><?php if ($gbp = psp_pounds((int)$it['tokens_from'], $config['token_packs'])): ?><small class="psp-gbp"><?= e(($it['from'] || $it['tokens_to'] !== null ? 'from ' : '') . $gbp) ?></small><?php endif; ?></span></li>
                <?php endforeach; ?>
            </ul>
        </article>
        <?php endforeach; ?>
    </div>
</div>
</section>

<?php if ($bands): ?>
<section class="kit-section" id="add-ons">
<div class="kit-container">
    <?php section_head('Dashboard add-ons', 'Add-ons, bought once', 'Each add-on plugs into your dashboard and already knows your clients. You pay once in tokens and it\'s yours to use forever. There\'s no monthly fee for each one, you just pay for hosting. Each add-on goes on top of the Core dashboard' . (!empty($config['addon_picks']['percent']) ? ', and taking ' . (int)$config['addon_picks']['min'] . ' or more at once saves ' . (int)$config['addon_picks']['percent'] . '%' : '') . '.'); ?>
    <div class="kit-grid kit-grid--2 psp-light-grid psp-replace">
        <?php foreach ($bands as $n => $names): sort($names); ?>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><?= (int)$n ?> token<?= $n === 1 ? '' : 's' ?> each</h3>
            <p class="psp-gbp psp-gbp--band"><?= e(psp_pounds((int)$n, $config['token_packs'])) ?> each</p>
            <ul class="psp-replace__list psp-prices__names">
                <?php foreach ($names as $nm): ?><li><span class="psp-replace__addon"><?= e($nm) ?></span></li><?php endforeach; ?>
            </ul>
        </article>
        <?php endforeach; ?>
    </div>
    <p class="psp-replace__small">Running costs that come from other companies, such as text messages or card fees, are separate and set out in your plan.</p>
</div>
</section>
<?php endif; ?>

<section class="kit-section kit-section--alt">
<div class="kit-container psp-prices__next">
    <p>Want a rough total for your own project?</p>
    <div class="kit-btn-row"><a class="kit-btn" href="/estimate">Try the token estimator</a> <a class="kit-btn kit-btn--outline" href="/contact">Book a free consultation</a></div>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
