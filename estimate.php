<?php
$page = [
    'title' => 'Token estimator',
    'description' => 'Answer a few quick questions for a rough idea of how many tokens your website, software or dashboard might need, and what that costs.',
    'nav' => 'estimate',
    'scripts' => ['/assets/js/tools.js'],
];
require __DIR__ . '/includes/header.php';
page_hero('Token estimator', 'What might my project cost?', 'A few quick questions give you a rough guide. Your free consultation and written plan give you the real figure.', 'package.jpg');
require_once __DIR__ . '/includes/price-list.php';
psp_price_items();   // refreshes the kept copy when it is an hour old
$config['token_packs'] = psp_token_packs($config['token_packs']);
$est = psp_price_estimator($config['estimator']);   // numbers from the master price list on Mr Smith's dashboard
$addons = psp_price_groups()['Dashboard add-ons'] ?? [];
usort($addons, fn($a, $b) => strcasecmp($a['name'], $b['name']));
$picks = ($config['addon_picks'] ?? []) + ['percent' => 10, 'min' => 3];
$packs = array_map(fn($p) => ['tokens' => (int)$p['tokens'], 'price' => (float)preg_replace('/[^\d.]/', '', $p['price'])], $config['token_packs']);

/** One question: radio buttons (pick one) or checkboxes (pick any). */
$question = function (string $key, string $type, bool $first = true) use ($est) { ?>
    <fieldset class="psp-est__q" data-q="<?= e($key) ?>">
        <legend class="kit-field__label"><?= e($est[$key]['label']) ?></legend>
        <div class="psp-est__opts">
        <?php foreach ($est[$key]['options'] as $i => $o): ?>
            <label class="kit-check"><input type="<?= $type ?>" name="<?= e($key) ?><?= $type === 'checkbox' ? '[]' : '' ?>" data-min="<?= (int)$o['tokens'][0] ?>" data-max="<?= (int)$o['tokens'][1] ?>"<?= $type === 'radio' && $first && $i === 0 ? ' checked' : '' ?>> <span><?= e($o['label']) ?></span></label>
        <?php endforeach; ?>
        </div>
    </fieldset>
<?php };
?>
<section class="kit-section">
<div class="kit-container">
    <div class="psp-calc" data-psp-estimate data-packs="<?= e(json_encode($packs)) ?>" data-picks="<?= e(json_encode(['percent' => (int)$picks['percent'], 'min' => (int)$picks['min']])) ?>">
        <form class="psp-calc__panel psp-est" onsubmit="return false">
            <h2 class="kit-h3 psp-calc__title">Tell us a little about it</h2>
            <fieldset class="psp-est__q">
                <legend class="kit-field__label">What do you need?</legend>
                <div class="psp-est__opts">
                    <label class="kit-check"><input type="checkbox" data-part="website" checked> <span>A website</span></label>
                    <label class="kit-check"><input type="checkbox" data-part="software"> <span>Software</span></label>
                    <label class="kit-check"><input type="checkbox" data-part="dashboard"> <span>A dashboard</span></label>
                </div>
            </fieldset>
            <div class="psp-est__part" data-for="website"><?php $question('website', 'radio'); $question('website_extras', 'checkbox'); ?></div>
            <div class="psp-est__part" data-for="software" hidden><?php $question('software', 'radio'); ?></div>
            <div class="psp-est__part" data-for="dashboard" hidden>
                <?php $core = $est['dashboard']['options'][0]; $coreN = (int)$core['tokens'][0]; $coreItem = psp_price('dashboard-core'); ?>
                <fieldset class="psp-est__q">
                    <legend class="kit-field__label"><?= e($est['dashboard']['label']) ?></legend>
                    <label class="kit-check psp-est__core"><input type="checkbox" checked disabled data-min="<?= $coreN ?>" data-max="<?= (int)$core['tokens'][1] ?>"> <span><strong><?= e($core['label']) ?>: <?= $coreN ?> tokens</strong><?php if ($coreItem && $coreItem['description'] !== ''): ?><br><small><?= e($coreItem['description']) ?></small><?php endif; ?></span></label>
                </fieldset>
                <?php if ($addons): ?>
                <fieldset class="psp-est__q">
                    <legend class="kit-field__label">Which add-ons would you like?</legend>
                    <p class="psp-est__note">Tick as many as you like. Each one has its own price<?php if ($picks['percent'] > 0): ?>, and taking <?= (int)$picks['min'] ?> or more at once saves <?= (int)$picks['percent'] ?>%<?php endif; ?>.</p>
                    <div class="psp-est__opts psp-est__addons">
                    <?php foreach ($addons as $a): ?>
                        <label class="kit-check"><input type="checkbox" name="addons[]" data-addon="<?= (int)$a['tokens_from'] ?>"> <span><?= e($a['name']) ?> <span class="psp-est__tok"><?= e(psp_price_label($a)) ?></span></span></label>
                    <?php endforeach; ?>
                    </div>
                </fieldset>
                <?php endif; ?>
            </div>
            <?php $question('content', 'radio'); $question('move', 'radio'); ?>
        </form>
        <aside class="psp-calc__result" id="psp-total" aria-live="polite">
            <p class="psp-calc__label">A rough guide</p>
            <p class="psp-calc__big"><span data-out="tokens">0</span><span class="psp-calc__unit">tokens</span></p>
            <dl class="psp-calc__rows">
                <div data-saving-row hidden><dt>Add-on picks saving</dt><dd data-out="saving">0 tokens</dd></div>
                <div><dt>Time</dt><dd data-out="hours">0 hours</dd></div>
                <div><dt>Cost, with the best-value packs</dt><dd data-out="cost">£0</dd></div>
            </dl>
            <p class="psp-calc__text">This is only a starting point. After your free consultation we send a written plan with every part costed in tokens, and nothing starts until you're happy with it.</p>
            <div class="kit-btn-row kit-btn-row--left">
                <a class="kit-btn kit-btn--on-dark" href="/contact">Book a free consultation</a>
                <a class="kit-btn kit-btn--outline-on-dark" href="/prices">See every price</a>
            </div>
        </aside>
    </div>
    <a class="psp-calc__mini" href="#psp-total" data-mini hidden><span>Rough guide</span> <strong data-out="tokens2">0</strong> <span>tokens</span></a>
    <noscript><p class="psp-calc__hint">This estimator needs JavaScript switched on in your browser.</p></noscript>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
