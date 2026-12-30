<?php
$page = ['title' => 'Dashboards', 'description' => 'One login for everything you run. A business dashboard built around you replaces separate subscriptions with one place that is yours to use, with no monthly software subscriptions.', 'nav' => 'dashboards'];
require __DIR__ . '/includes/header.php';
page_hero('Dashboards', 'Everything you run, in one place', 'One login for everything you run, and it\'s yours to use forever. No monthly software subscriptions. You just pay for hosting.', 'real/dashboards.jpg');
?>
<section class="kit-intro">
    <div class="kit-container kit-intro__inner">
        <h2 class="kit-h2 psp-tagline"><span>You see it your way.</span> <span>We organise it.</span> <span>Your way.</span></h2>
        <?= title_line() ?>
        <p class="kit-intro__text">Everyone sees things differently. PSP builds dashboards that allow you to organise everything how you see it. Then we just organise it for you.</p>
    </div>
</section>

<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Dashboards</span>
            <h2 class="kit-h2">The problem</h2>
            <?= title_line() ?>
            <p>Most businesses end up paying for a different service for every job. A salon might pay one company for bookings, another for payments, another for reminders, another for reviews and another for marketing.</p>
            <p>That's five logins, five monthly bills, and information that never quite matches up.</p>
        </div>
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x3 psp-screen" src="/assets/img/dash/builder-thumb.jpg" alt="A builder's dashboard in forest green: jobs on the go, money owed and what is ready to invoice, all on one screen" width="960" height="600" loading="lazy"></div>
    </div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <?php section_head('', 'Before and after'); ?>
    <div class="kit-grid kit-grid--2 psp-compare">
        <article class="kit-card kit-corners psp-keep-circuit">
            <span class="kit-corners__marks" aria-hidden="true"></span>
            <h3 class="kit-h3 kit-card__title">Before</h3>
            <?php psp_list(['A booking service', 'A payments service', 'A reminders service', 'A reviews service', 'A marketing service']); ?>
        </article>
        <article class="kit-card psp-cream-card">
            <h3 class="kit-h3 kit-card__title">After</h3>
            <?php psp_list(['One dashboard, one login', 'All your information in one place', 'Built for your business, with no monthly software subscriptions']); ?>
        </article>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <?php section_head('One login', 'What your dashboard could look like', 'Bookings, payments, reminders and reviews in one place, updating as things happen.'); ?>
    <?php dashboard_demo(); ?>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <?php section_head('Take a look around', 'More from inside the dashboard', 'Real screens from our dashboard, shown with made-up sample data. Click any screen to see it full size.'); ?>
    <?php dash_gallery(); ?>
</div>
</section>

<section class="kit-intro">
    <div class="kit-container kit-intro__inner">
        <h2 class="kit-h2">Better with the rest</h2>
        <?= title_line() ?>
        <p class="kit-intro__text">A dashboard is the control room for your website and software. See <a class="kit-text-link" href="/package">the package</a>.</p>
        <div class="kit-btn-row"><a class="kit-btn" href="/contact">Book a free consultation</a></div>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
