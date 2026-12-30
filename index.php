<?php
$page = ['title' => 'Websites, software and dashboards', 'description' => 'Paul Smith Publications designs and builds websites, software and dashboards around your business, paid for in simple time tokens.', 'nav' => 'home', 'extra_fonts' => 'home', 'scripts' => ['/assets/js/professions.js']];
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/home-extras.php';
require_once __DIR__ . '/includes/business-finder.php';
?>
<section class="psp-hh" aria-labelledby="hero-title">
    <div class="psp-hh__media"><img src="/assets/img/hero.jpg" alt="" width="1920" height="1280"></div>
    <div class="kit-container psp-hh__in">
        <div class="psp-hh__words">
            <span class="psp-hh__label">PSP · Paul Smith Publications</span>
            <h1 class="psp-hh__title" id="hero-title">Websites, software and dashboards, built for your business</h1>
            <?= title_line() ?>
            <p class="psp-hh__lead">You know your business. We build the systems around it, so you stop paying for tools that don't talk to each other.</p>
            <div class="kit-btn-row kit-btn-row--left">
                <a class="kit-btn" href="/contact">Book a free consultation</a>
                <a class="kit-btn kit-btn--outline-on-dark" href="#how">See how it works</a>
            </div>
            <ul class="psp-hh__ticks"><li>Free first consultation</li><li>Pay in simple time tokens</li><li>One point of contact</li></ul>
        </div>
        <?php require __DIR__ . '/includes/home-hero-picture.php'; ?>
    </div>
</section>

<section class="kit-section psp-navy psp-services-home">
<div class="kit-container">
    <?php section_head('What we build', 'Three services'); ?>
    <div class="kit-grid kit-grid--3">
        <?php
        service_card('Websites', 'Fast, clear websites that win you enquiries and are easy to keep up to date. ' . psp_example_count() . ' examples to start from.', '/websites', 'real/websites.jpg', 'A website that works as hard as you do');
        service_card('Software', 'Ready-made add-ons that replace the apps you rent, bought once with tokens.', '/software', 'real/software.jpg', 'Software shaped around your business');
        service_card('Dashboards', 'One login for everything you run. Yours to use forever, with no monthly software subscriptions. You just pay for hosting.', '/dashboards', 'real/dashboards.jpg', 'Everything you run, in one place');
        ?>
    </div>
    <p class="psp-swipe-hint" aria-hidden="true">Swipe to see all three →</p>
    <p class="psp-together"><b>Better together.</b> Planned as one system, so everything connects and you have one point of contact. <a class="kit-text-link" href="/package">Explore the package</a></p>
</div>
</section>

<section class="kit-section kit-section--alt psp-ex3-band">
<div class="kit-container">
    <?php section_head('Pick a look you love', 'Websites with dashboards to match', 'A few of our ' . psp_example_count() . ' example websites, each with its dashboard in the same colours. Or keep your own colours: everything still matches.'); ?>
    <div class="psp-navy psp-finder-box"><?php profession_finder('What do you do?', false); ?></div>
    <?php home_examples(); ?>
    <p class="psp-swipe-hint" aria-hidden="true">Swipe to see more →</p>
    <div class="kit-btn-row"><a class="kit-btn kit-btn--outline" href="/websites#examples">Browse all <?= psp_example_count() ?> examples</a></div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <?php section_head('See it for yourself', 'Every example works like this', 'Our example websites open without photos so they load in a flash. Flick the switch to see them with photos fitted.'); ?>
    <?php photo_teaser(); ?>
    <div class="kit-btn-row psp-teaser-link"><a class="kit-btn" href="/websites#examples">Browse the example websites</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
</div>
</section>


<section class="kit-section kit-section--alt psp-swaps-band">
<div class="kit-container">
    <?php section_head('What we replace', 'One system instead of a stack of apps', 'Each add-on does the job of an app many businesses rent every month. You buy it once with tokens, it plugs into your dashboard, and it already knows your clients.'); ?>
    <?php home_replaces($config); ?>
</div>
</section>

<section class="kit-section psp-ai-home">
<div class="kit-container">
    <?php home_ai(); ?>
</div>
</section>

<section class="kit-section psp-navy psp-sup-home">
<div class="kit-container">
    <?php section_head('Help when you need it', 'Support that\'s quick and easy', 'Need a change, or stuck on something? Ask from your dashboard in about a minute, in your own words.'); ?>
    <?php home_support(); ?>
</div>
</section>

<section class="kit-section psp-how-home" id="how">
<div class="kit-container">
    <?php section_head('From first chat to first build', 'How it works'); ?>
    <?php steps(); ?>
    <p class="psp-how-home__more"><a class="kit-text-link" href="/how-it-works">How it works, step by step</a></p>
</div>
</section>

<section class="kit-section kit-section--alt psp-first-home">
<div class="kit-container">
    <?php first_client($config); ?>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Tokens</span>
            <h2 class="kit-h2">Simple, fair tokens</h2>
            <?= title_line() ?>
            <p class="psp-lead">One token is 30 minutes of work. You buy tokens up front, see each one used, and get an evening summary on any day we use them. No surprise invoices.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="/how-it-works">How tokens work</a><a class="kit-btn kit-btn--outline" href="/prices">See every price</a></div>
        </div>
        <div><?php token_prices($config); ?></div>
    </div>
</div>
</section>

<section class="kit-section psp-about-home">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x5" src="/assets/img/about-plans-portrait.jpg" alt="An architect's hands drawing on building plans with a pencil and scale ruler" width="800" height="1000" loading="lazy"></div>
        <div class="kit-split__body">
            <span class="kit-label">About</span>
            <h2 class="kit-h2">The architect behind it</h2>
            <?= title_line() ?>
            <p>Paul Smith Publications is led by Paul Smith, a systems architect. We see how a service is built and plan yours carefully before anything is built. Then we build it carefully, test it thoroughly and support it as your business grows.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="/about">More about us</a></div>
        </div>
    </div>
</div>
</section>

<?php cta_band(true); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
