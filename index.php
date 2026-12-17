<?php
$page = ['title' => 'Websites, software and dashboards', 'description' => 'Paul Smith Publications designs and builds websites, software and dashboards around your business, paid for in simple time tokens.', 'nav' => 'home', 'extra_fonts' => 'family=Playfair+Display:ital,wght@0,500;0,700;1,500&family=Cormorant+Garamond:wght@400;500&family=Jost:wght@300;400;500&family=Allura'];
require __DIR__ . '/includes/header.php';
?>
<section class="psp-hh" aria-labelledby="hero-title">
    <div class="psp-hh__media"><img src="/assets/img/hero.jpg" alt="" width="1920" height="1280"></div>
    <div class="kit-container psp-hh__in">
        <div class="psp-hh__words">
            <span class="psp-hh__label">PSP · Paul Smith Publications</span>
            <h1 class="psp-hh__title" id="hero-title">Websites, software and dashboards, built for your business</h1>
            <?= wave() ?>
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

<section class="kit-section psp-navy">
<div class="kit-container">
    <?php section_head('What we build', 'Three services'); ?>
    <div class="kit-grid kit-grid--3">
        <?php
        service_card('Websites', 'Fast, clear websites that win you enquiries and are easy to keep up to date.', '/websites', 'websites.jpg', 'A website that works as hard as you do');
        service_card('Software', 'Tools built for the way you work, from booking systems to internal apps.', '/software', 'software.jpg', 'Software shaped around your business');
        service_card('Dashboards', 'One login for everything you run. Replace separate subscriptions with one place that\'s yours.', '/dashboards', 'dashboards.jpg', 'Everything you run, in one place');
        ?>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <?php section_head('See it for yourself', 'Every example works like this', 'Our example websites open without photos so they load in a flash. Flick the switch to see them with photos fitted.'); ?>
    <?php photo_teaser(); ?>
    <div class="kit-btn-row psp-teaser-link"><a class="kit-btn" href="/websites#examples">Browse the example websites</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
</div>
</section>

<section class="kit-cta kit-cta--light" aria-labelledby="together-title">
    <div class="kit-container">
        <span class="kit-label">The Package</span>
        <h2 class="kit-h2" id="together-title">Better together</h2>
        <p class="kit-cta__text">Your website, the software behind it and the dashboard you run it from, planned as one system. Everything connects, nothing is duplicated, and you have one point of contact.</p>
        <div class="kit-btn-row"><a class="kit-btn" href="/package">Explore the package</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
    </div>
</section>

<section class="kit-section" id="how">
<div class="kit-container">
    <?php section_head('From first chat to first build', 'How it works'); ?>
    <?php steps(); ?>
</div>
</section>

<section class="kit-section kit-section--alt">
<div class="kit-container">
    <?php section_head('Try it for yourself', 'Two quick tools', 'See what your subscriptions really cost, and get a rough idea of what your project might need.'); ?>
    <div class="kit-grid kit-grid--2 psp-light-grid">
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="5" y="3" width="14" height="18" rx="1"/><path d="M8 7h8M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M8 18h6"/></svg>Savings calculator</h3>
            <p>Tick the apps and subscriptions you pay for and see what they add up to each year, and what that money could build instead.</p>
            <p><a class="kit-btn kit-btn--outline" href="/savings">Work out my savings</a></p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l3 2M9 2h6"/></svg>Token estimator</h3>
            <p>Answer a few quick questions for a rough guide to the tokens your website, software or dashboard might need.</p>
            <p><a class="kit-btn kit-btn--outline" href="/estimate">Estimate my project</a></p>
        </article>
    </div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Tokens</span>
            <h2 class="kit-h2">Simple, fair tokens</h2>
            <?= wave() ?>
            <p class="psp-lead">One token is 30 minutes of work. You buy tokens up front, see each one used, and get a summary every evening. No surprise invoices.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="/how-it-works">How tokens work</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
        </div>
        <div><?php token_prices($config); ?></div>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x5" src="/assets/img/about-plans-portrait.jpg" alt="An architect's hands drawing on building plans with a pencil and scale ruler" width="800" height="1000" loading="lazy"></div>
        <div class="kit-split__body">
            <span class="kit-label">About</span>
            <h2 class="kit-h2">The architect behind it</h2>
            <?= wave() ?>
            <p>Paul Smith Publications is led by Paul Smith, a systems architect. We see how a service is built and plan yours carefully before anything is built. Then we build it carefully, test it thoroughly and support it as your business grows.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="/about">More about us</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
        </div>
    </div>
</div>
</section>

<?php cta_band(true); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
