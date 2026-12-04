<?php
// Small reusable pieces built from the PSP layout kit.

if (!function_exists('e')) {
    function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}

function wave(string $extra = ''): string {
    return '<svg class="kit-wave' . ($extra ? ' ' . $extra : '') . '" viewBox="0 0 120 14" aria-hidden="true" focusable="false"><path d="M1 7 Q 8.5 1 16 7 T 31 7 T 46 7 T 61 7 T 76 7 T 91 7 T 106 7 T 119 7"/></svg>';
}

/** Inner-page banner. With $image it's the photo banner (dark wash over the photo); without, the plain one. */
function page_hero(string $label, string $title, string $text, ?string $image = null): void {
    $cls = $image ? 'kit-hero kit-hero--photo kit-hero--page' : 'kit-hero kit-hero--plain kit-hero--page'; ?>
<section class="<?= $cls ?>" aria-labelledby="hero-title">
    <?php if ($image): ?><div class="kit-hero__media"><img src="/assets/img/<?= e($image) ?>" alt="" width="1920" height="1280"></div><?php endif; ?>
    <div class="kit-container kit-hero__inner">
        <div class="kit-hero__content">
            <span class="kit-label"><?= e($label) ?></span>
            <h1 class="kit-h1" id="hero-title"><?= e($title) ?></h1>
            <?= wave() ?>
            <p class="kit-hero__text"><?= e($text) ?></p>
        </div>
    </div>
</section>
<?php }

function cta_band(bool $light = false): void { ?>
<section class="kit-cta<?= $light ? ' kit-cta--light' : '' ?>" aria-label="Call to action">
    <div class="kit-container">
        <span class="kit-label<?= $light ? '' : ' kit-label--on-dark' ?>">Free consultation</span>
        <h2 class="kit-h2">Tell us what you need</h2>
        <p class="kit-cta__text">A free consultation by phone or video call. You'll leave with a clearer picture of what's possible.</p>
        <div class="kit-btn-row">
            <a class="kit-btn<?= $light ? '' : ' kit-btn--on-dark' ?>" href="/contact">Book a free consultation</a>
            <a class="kit-btn<?= $light ? ' kit-btn--outline' : ' kit-btn--outline-on-dark' ?>" href="/how-it-works">How it works</a>
        </div>
    </div>
</section>
<?php }

function steps(): void { ?>
<ol class="kit-steps">
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">1</span><div><h3 class="kit-h3 kit-step__title">Get in touch</h3><p class="kit-step__text">Tell us about your business and what you need.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">2</span><div><h3 class="kit-h3 kit-step__title">Free consultation</h3><p class="kit-step__text">A phone or video call. We talk it through and map out how it should work.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">3</span><div><h3 class="kit-h3 kit-step__title">Your plan and costing</h3><p class="kit-step__text">A written plan of what we'll build, estimated in tokens.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">4</span><div><h3 class="kit-h3 kit-step__title">Buy tokens</h3><p class="kit-step__text">Choose a pack in your client account.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">5</span><div><h3 class="kit-h3 kit-step__title">Work begins</h3><p class="kit-step__text">See every token used, with a summary each evening.</p></div></li>
</ol>
<?php }

/** Token packs as the kit's price list. */
function token_prices(array $config): void { ?>
<div class="kit-prices">
    <div class="kit-prices__group">
        <h3 class="kit-h3 kit-prices__title">Token packs</h3>
        <ul class="kit-prices__list">
            <?php foreach ($config['token_packs'] as $p): ?>
            <li class="kit-price"><span class="kit-price__name"><?= (int)$p['tokens'] ?> token<?= $p['tokens'] > 1 ? 's' : '' ?></span><?php if ($p['each']): ?><span class="kit-price__time"><?= e($p['each']) ?></span><?php endif; ?><span class="kit-price__leader" aria-hidden="true"></span><span class="kit-price__amount"><?= e($p['price']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <p class="kit-prices__notes">One token is 30 minutes of work. Tokens last 12 months from purchase, and the oldest are used first.</p>
</div>
<?php }

/** Service card with a photo, for the three-across grid. */
function service_card(string $title, string $text, string $href, string $image): void { ?>
<article class="kit-card kit-corners">
    <span class="kit-corners__marks" aria-hidden="true"></span>
    <img class="kit-photo kit-card__photo kit-photo--3x2" src="/assets/img/<?= e($image) ?>" alt="" width="1200" height="800" loading="lazy">
    <h3 class="kit-h3 kit-card__title"><?= e($title) ?></h3>
    <p class="kit-card__text"><?= e($text) ?></p>
    <div class="kit-card__meta"><a class="kit-text-link" href="<?= e($href) ?>">Find out more</a></div>
</article>
<?php }

/** Tick list. */
function psp_list(array $items): void { ?>
<ul class="psp-list">
    <?php foreach ($items as $i): ?><li><?= e($i) ?></li><?php endforeach; ?>
</ul>
<?php }

/** Centred section heading with the small spaced label. */
function section_head(string $label, string $title, string $intro = ''): void { ?>
<div class="kit-section-head">
    <?php if ($label): ?><span class="kit-label"><?= e($label) ?></span><?php endif; ?>
    <h2 class="kit-h2"><?= e($title) ?></h2>
    <?php if ($intro): ?><p class="kit-section-head__intro"><?= e($intro) ?></p><?php endif; ?>
</div>
<?php }

/** Legal page body: $sections is [heading => paragraph text (may hold safe HTML)]. */
function legal_page(string $intro, array $sections): void { $n = 0; ?>
<div class="kit-legal">
    <div class="kit-container">
        <div class="kit-legal__body">
            <p class="kit-legal__updated">Draft, to be reviewed before launch. Last updated <?= date('j F Y') ?>.</p>
            <p class="kit-legal__intro"><?= e($intro) ?></p>
            <nav class="kit-legal__toc" aria-label="On this page">
                <p class="kit-legal__toc-title">On this page</p>
                <ol><?php $i = 0; foreach ($sections as $h => $_): $i++; ?><li><a href="#section-<?= $i ?>"><?= e($h) ?></a></li><?php endforeach; ?></ol>
            </nav>
            <?php foreach ($sections as $h => $html): $n++; ?>
            <section class="kit-legal__section" id="section-<?= $n ?>" aria-labelledby="section-<?= $n ?>-title">
                <h2 class="kit-h3 kit-legal__title" id="section-<?= $n ?>-title"><?= $n ?>. <?= e($h) ?></h2>
                <p><?= $html ?></p>
            </section>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php }
