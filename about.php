<?php
$page = ['title' => 'About', 'description' => 'Paul Smith Publications is led by Paul Smith, a business systems architect. We design how your business should work, then build the website, software and dashboard to match.', 'nav' => 'about'];
require __DIR__ . '/includes/header.php';
page_hero('About', 'The architect behind it', 'We design it properly first, then we build it.', 'about.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x5 psp-about-plan" src="/assets/img/about-architecture.svg" alt="A blueprint of a business: how it works at the top, joined into one system, with the website, software and dashboard built from it" width="800" height="1000" loading="lazy"></div>
        <div class="kit-split__body">
            <span class="kit-label">Who we are</span>
            <h2 class="kit-h2">The architecture of a business</h2>
            <?= wave() ?>
            <p>Paul Smith Publications is led by Paul Smith, a business systems architect. An architect doesn't start with bricks. He starts with how a building will be lived in, then draws the plan that makes it work. We do the same for businesses.</p>
            <p>Before anything is built, we look at how your business really runs: how enquiries arrive, how bookings and orders are taken, who does what and when, where information is kept, and where time and money quietly leak away. From that, we design one joined-up system: your processes, tasks and schedules working together, rather than a collection of separate tools that never quite agree.</p>
            <p>Only then do we build it. Your website, software and dashboard come from the same plan, so they fit together from day one and can grow as your business does.</p>
        </div>
    </div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <?php section_head('What we do', 'Design first, then build', 'Most businesses end up with systems that grew by accident. We put that right in four stages.'); ?>
    <div class="kit-grid kit-grid--4">
        <article class="kit-card">
            <h3 class="kit-h3 kit-card__title">Understand</h3>
            <p class="kit-card__text">We listen first. We learn how your business works today, what your customers expect, and what slows you and your team down.</p>
        </article>
        <article class="kit-card">
            <h3 class="kit-h3 kit-card__title">Map</h3>
            <p class="kit-card__text">We map your work as it flows: every enquiry, booking, payment, reminder and report, and the people and schedules behind them.</p>
        </article>
        <article class="kit-card">
            <h3 class="kit-h3 kit-card__title">Design</h3>
            <p class="kit-card__text">We design one system that brings it all together, and give you a clear written plan with every part costed in tokens before work begins.</p>
        </article>
        <article class="kit-card">
            <h3 class="kit-h3 kit-card__title">Build</h3>
            <p class="kit-card__text">We build your website, software and dashboard to that plan, show you the progress, and keep improving it as your business grows.</p>
        </article>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container">
    <?php section_head('Why it matters', 'One system, not a pile of subscriptions', ''); ?>
    <div class="kit-grid kit-grid--2 psp-about-points">
        <div>
            <h3 class="kit-h3">Everything joined up</h3>
            <p>When your website, bookings, payments, customer records and reports are designed together, information is entered once and appears everywhere it's needed. No copying between apps, and no figures that don't match.</p>
        </div>
        <div>
            <h3 class="kit-h3">Built around you</h3>
            <p>Off-the-shelf tools make you work their way. A system designed for your business works your way, and can change when the way you work changes.</p>
        </div>
        <div>
            <h3 class="kit-h3">Yours to keep</h3>
            <p>What we build for you is yours. You're not renting your own business back each month from a string of providers.</p>
        </div>
        <div>
            <h3 class="kit-h3">Clear costs</h3>
            <p>You see the plan and its cost in tokens before anything starts, and every token used afterwards, with a summary each evening. You only ever pay for time spent.</p>
        </div>
    </div>
</div>
</section>

<section class="kit-intro kit-section--alt">
    <div class="kit-container kit-intro__inner">
        <span class="kit-label">Our standards</span>
        <h2 class="kit-h2">Planned, built, tested, supported</h2>
        <?= wave() ?>
        <p class="kit-intro__text">Paul designs every system and personally oversees every piece of work. Nothing is built until you've agreed the plan and its cost. Everything is tested on computers, tablets and phones before it goes live, and checked for speed, accessibility and security. Afterwards we stay with you: improving what we've built, adding new features when you need them, and keeping it running smoothly as your business grows.</p>
    </div>
</section>

<section class="kit-section">
<div class="kit-container kit-container--narrow">
    <?php section_head('A note from Paul', 'Why I started Paul Smith Publications', ''); ?>
    <div class="psp-about-note">
        <p>I've spent my working life looking at how things are put together, and I kept meeting the same problem: good small businesses held back by systems that were never designed, just added one at a time. A booking app here, a payments service there, a spreadsheet to hold it all together.</p>
        <p class="psp-placeholder">[PLACEHOLDER, PAUL TO COMPLETE: one or two sentences on your background, for example the kind of systems you've designed and for which kinds of business. Please don't let us guess this.]</p>
        <p>Paul Smith Publications exists to give small and growing businesses what larger companies take for granted: a system designed around how they work, built properly, and owned by them.</p>
        <p class="psp-about-sign">Paul Smith</p>
    </div>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
