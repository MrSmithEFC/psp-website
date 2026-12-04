<?php
$page = ['title' => 'Websites', 'description' => 'Fast, clear websites that win you enquiries and are easy to keep up to date.', 'nav' => 'websites'];
require __DIR__ . '/includes/header.php';
page_hero('Websites', 'A website that works as hard as you do', 'Fast, clear websites that win you enquiries and are easy to keep up to date.', 'websites.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Websites</span>
            <h2 class="kit-h2">Who it's for</h2>
            <?= wave('kit-wave--left') ?>
            <p>Businesses that need a proper home online: somewhere customers can understand what you do, trust you, and get in touch or book in a couple of taps.</p>
            <p>Whether you're starting from nothing or replacing a site that's tired and hard to change, we plan it around what your customers need to do, then build it.</p>
        </div>
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x3" src="/assets/img/websites.jpg" alt="" width="1200" height="900" loading="lazy"></div>
    </div>
</div>
</section>

<section class="kit-section kit-section--alt">
<div class="kit-container kit-container--narrow">
    <?php section_head('', 'What\'s included'); ?>
    <div class="kit-card kit-corners">
        <span class="kit-corners__marks" aria-hidden="true"></span>
        <?php psp_list([
            'Design in your own brand colours and style',
            'Pages that work properly on phones, tablets and computers',
            'Contact and booking forms that send straight to you',
            'Search-engine basics, so people can find you',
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
        <div class="kit-btn-row"><a class="kit-btn" href="/contact">Get in touch</a></div>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
