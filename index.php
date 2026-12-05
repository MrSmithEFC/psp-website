<?php
$page = ['title' => 'Websites, software and dashboards', 'description' => 'Paul Smith Publications designs and builds websites, software and dashboards around your business, paid for in simple time tokens.', 'nav' => 'home'];
require __DIR__ . '/includes/header.php';
?>
<section class="kit-hero kit-hero--photo" aria-labelledby="hero-title">
    <div class="kit-hero__media"><img src="/assets/img/hero.jpg" alt="" width="1920" height="1280"></div>
    <div class="kit-container kit-hero__inner">
        <div class="kit-hero__content">
            <span class="kit-label">Paul Smith Publications</span>
            <h1 class="kit-h1" id="hero-title">Websites, software and dashboards, built around your business</h1>
            <?= wave() ?>
            <p class="kit-hero__text">We design how your business should work, then build it, so you stop paying for five tools that don't talk to each other.</p>
            <div class="kit-btn-row">
                <a class="kit-btn kit-btn--on-dark" href="/contact">Book a free consultation</a>
                <a class="kit-btn kit-btn--outline-on-dark" href="#how">See how it works</a>
                <a class="kit-btn kit-btn--outline-on-dark" href="/build-your-own">Build your own</a>
            </div>
        </div>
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
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x5" src="/assets/img/about.jpg" alt="" width="800" height="1000" loading="lazy"></div>
        <div class="kit-split__body">
            <span class="kit-label">About</span>
            <h2 class="kit-h2">The architect behind it</h2>
            <?= wave() ?>
            <p>Paul Smith Publications is led by Paul Smith, a systems architect. We see how a service is built and design yours properly before anything is written. Then we build it with Claude, the AI assistant, which means you get quality work quicker.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="/about">More about us</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
        </div>
    </div>
</div>
</section>

<?php cta_band(true); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
