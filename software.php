<?php
$page = ['title' => 'Software', 'description' => 'Custom software built around the way your business works, from booking systems to internal tools, designed to join up with your website and dashboard.', 'nav' => 'software'];
require __DIR__ . '/includes/header.php';
page_hero('Software', 'Software shaped around your business', 'Not the other way round.', 'software.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Software</span>
            <h2 class="kit-h2">Built for you</h2>
            <?= wave() ?>
            <p>Booking systems, client portals, quoting tools, stock and job tracking: anything you'd normally rent from a separate service, built to fit how you actually work.</p>
            <p>We start by mapping your business: who does what, what information moves where, and what slows you down. Then we design the software around that, so it's simple to use from day one.</p>
        </div>
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x3" src="/assets/img/software.jpg" alt="" width="1200" height="900" loading="lazy"></div>
    </div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container kit-container--narrow">
    <?php section_head('Our own products', 'Built by PSP', 'We also build our own products, which clients can use or buy.'); ?>
    <article class="kit-card kit-corners">
        <span class="kit-corners__marks" aria-hidden="true"></span>
        <h3 class="kit-h3 kit-card__title">PSP Tokens</h3>
        <p class="kit-card__text">Pre-paid time tracking for client work. Clients buy tokens, see every one used, and get an evening summary. It's what we use ourselves, and it can be set up in your own brand.</p>
    </article>
</div>
</section>

<section class="kit-intro">
    <div class="kit-container kit-intro__inner">
        <h2 class="kit-h2">Part of something bigger</h2>
        <?= wave() ?>
        <p class="kit-intro__text">Software works best alongside a website that brings customers in and a dashboard to run it from. See <a class="kit-text-link" href="/package">the package</a>.</p>
        <div class="kit-btn-row"><a class="kit-btn" href="/contact">Get in touch</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
