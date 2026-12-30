<?php
$page = ['title' => 'Websites', 'description' => 'Fast, clear websites that win you enquiries and are easy to keep up to date. Find example websites for your own job, trade or profession.', 'nav' => 'websites', 'scripts' => ['/assets/js/professions.js']];
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/business-finder.php';
page_hero('Websites', 'A website for what you do', 'Tell us your job and see websites for it, with the right words and photos.', 'real/websites.jpg');
?>
<section class="kit-section psp-navy psp-examples-band" id="examples">
<div class="kit-container">
    <?php profession_finder(); ?>
    <?php require __DIR__ . '/includes/profession-list.php'; ?>
    <p class="psp-jobs__note">Every site is planned around your own customers, so these are starting points, not templates.</p>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Websites</span>
            <h2 class="kit-h2">Who it's for</h2>
            <?= title_line() ?>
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
        <?= title_line() ?>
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
