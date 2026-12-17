<?php
$page = ['title' => 'Websites', 'description' => 'Fast, clear websites that win you enquiries and are easy to keep up to date. Browse example websites for 25 kinds of business.', 'nav' => 'websites'];
require __DIR__ . '/includes/header.php';
page_hero('Websites', 'A website that works as hard as you do', 'Fast, clear websites that win you enquiries and are easy to keep up to date.', 'real/websites.jpg');
?>
<section class="kit-section psp-navy psp-examples-band" id="examples">
<div class="kit-container">
    <?php section_head('Website examples', 'A website for every kind of business', 'Here are some of the businesses we build for, and what a website could do for each of them. Every site is planned around your own customers, so these are starting points, not templates.'); ?>
    <?php require __DIR__ . '/includes/business-finder.php'; ?>
    <div class="kit-grid kit-grid--3 psp-examples">
        <?php $example_slugs = require __DIR__ . '/includes/example-links.php'; ?>
        <?php foreach (require __DIR__ . '/includes/examples.php' as $i => [$type, $line, $features]): ?>
        <article class="kit-card kit-corners psp-example<?= in_array($i, $finder_found ?? [], true) ? ' psp-example--found' : '' ?>" id="cat-<?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?>" tabindex="-1">
            <span class="kit-corners__marks" aria-hidden="true"></span>
            <span class="psp-example__number" aria-hidden="true"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
            <h3 class="kit-h3 kit-card__title"><?= e($type) ?></h3>
            <p class="psp-example__line"><?= e($line) ?></p>
            <?php psp_list($features); ?>
            <?php if (!empty($example_slugs[$i])): ?>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn" href="/examples/<?= e($example_slugs[$i]) ?>/" target="_blank" rel="noopener">See example websites<span class="kit-sr-only"> for <?= e($type) ?></span><?= new_tab_mark() ?></a></div>
            <?php endif; ?>
        </article>
        <?php endforeach; ?>
        <article class="kit-card psp-example psp-example--invite psp-cream-card" id="cat-26">
            <span class="psp-example__number" aria-hidden="true">26</span>
            <h3 class="kit-h3 kit-card__title">Your business</h3>
            <p class="psp-example__line">Don't see your business here? We build for many more. Tell us what you do and we'll show you what your website could do.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn" href="/contact">Tell us what you do</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
        </article>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Websites</span>
            <h2 class="kit-h2">Who it's for</h2>
            <?= wave() ?>
            <p>Businesses that need a proper home online: somewhere customers can understand what you do, trust you, and get in touch or book in a couple of taps.</p>
            <p>Whether you're starting from scratch or your current site has become hard to keep up to date, we'll plan it around what your customers need to do, then build it.</p>
        </div>
        <div class="kit-split__media"><?php blueprint('real/websites-side.jpg'); ?></div>
    </div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container kit-container--narrow">
    <?php section_head('', 'What\'s included'); ?>
    <div class="kit-card kit-corners">
        <span class="kit-corners__marks" aria-hidden="true"></span>
        <?php psp_list([
            'Design in your own brand colours and style',
            'Pages that work properly on phones, tablets and computers',
            'Contact and booking forms that send straight to you',
            'Set up to be found on Google and AI search',
            'Hosting and secure (SSL) set-up',
            'Simple ways to keep it up to date',
        ]); ?>
    </div>
</div>
</section>

<section class="kit-intro">
    <div class="kit-container kit-intro__inner">
        <h2 class="kit-h2">Want it to do more?</h2>
        <?= wave() ?>
        <p class="kit-intro__text">Add the software behind it and a dashboard to run it all from. That's <a class="kit-text-link" href="/package">the package</a>.</p>
        <div class="kit-btn-row"><a class="kit-btn" href="/contact">Book a free consultation</a><a class="kit-btn kit-btn--outline" href="/package">Explore the package</a></div>
    </div>
</section>

<section class="kit-section">
<div class="kit-container">
    <?php section_head('Before and after', 'See the difference', 'Drag the handle to see a website brought up to date: clearer, easier to use and built to win enquiries.'); ?>
    <?php before_after(); ?>
</div>
</section>

<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
