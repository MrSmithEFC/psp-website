<?php
$page = ['title' => 'The Package', 'description' => 'Your website, software and dashboard planned and built as one system.', 'nav' => 'package'];
require __DIR__ . '/includes/header.php';
page_hero('The Package', 'One plan. One system. One point of contact.', 'Your website, the software behind it and the dashboard you run it from, planned and built together.', 'package.jpg');
?>
<section class="kit-section kit-section--alt">
<div class="kit-container">
    <?php section_head('', 'How the three fit together'); ?>
    <div class="kit-grid kit-grid--3">
        <article class="kit-card kit-corners">
            <span class="kit-corners__marks" aria-hidden="true"></span>
            <svg class="kit-icon kit-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="4" width="18" height="14" rx="1"/><path d="M3 8h18M8 21h8M12 18v3"/></svg>
            <h3 class="kit-h3 kit-card__title">Website</h3>
            <p class="kit-card__text">Brings customers in.</p>
        </article>
        <article class="kit-card kit-corners">
            <span class="kit-corners__marks" aria-hidden="true"></span>
            <svg class="kit-icon kit-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></svg>
            <h3 class="kit-h3 kit-card__title">Software</h3>
            <p class="kit-card__text">Does the work.</p>
        </article>
        <article class="kit-card kit-corners">
            <span class="kit-corners__marks" aria-hidden="true"></span>
            <svg class="kit-icon kit-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="8" height="10" rx="1"/><rect x="13" y="3" width="8" height="6" rx="1"/><rect x="13" y="11" width="8" height="10" rx="1"/><rect x="3" y="15" width="8" height="6" rx="1"/></svg>
            <h3 class="kit-h3 kit-card__title">Dashboard</h3>
            <p class="kit-card__text">Lets you run it all.</p>
        </article>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x3" src="/assets/img/package.jpg" alt="" width="1200" height="900" loading="lazy"></div>
        <div class="kit-split__body">
            <span class="kit-label">The Package</span>
            <h2 class="kit-h2">Why together works better</h2>
            <?= wave('kit-wave--left') ?>
            <?php psp_list([
                'Everything connects: a booking on your website appears in your dashboard straight away.',
                'Nothing is entered twice, and nothing is paid for twice.',
                'One combined plan and costing, so you see the whole picture up front.',
                'One point of contact who understands how all of it fits.',
            ]); ?>
            <p>You can still start with one part and add the others later. We'll plan it so they join up when you do.</p>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn" href="/contact">Talk to us about the package</a></div>
        </div>
    </div>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
