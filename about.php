<?php
$page = ['title' => 'About', 'description' => 'Paul Smith Publications is led by Paul Smith, a business systems architect. You know your business. We build the website, software and dashboard around it, as one system.', 'nav' => 'about'];
require __DIR__ . '/includes/header.php';
page_hero('About', 'The architect behind it', 'We design it properly first, then we build it.', 'about-plans.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__media"><div class="psp-about-plan-wrap"><img class="kit-photo kit-photo--4x5 psp-about-plan" src="/assets/img/about-architecture.svg?v=<?= @filemtime(__DIR__ . '/assets/img/about-architecture.svg') ?>" alt="A blueprint of a business: how it works at the top, joined into one system, with the website, software and dashboard built from it" width="800" height="1000" loading="lazy"></div></div>
        <div class="kit-split__body">
            <span class="kit-label">Who we are</span>
            <h2 class="kit-h2">The architecture of a business</h2>
            <?= title_line() ?>
            <p>Paul Smith Publications is led by Paul Smith, a business systems architect. An architect doesn't start with bricks. He starts with how a building will be lived in, then draws the plan that makes it work. We do the same for businesses.</p>
            <p>Before anything is built, we look at how your business really runs: how enquiries arrive, how bookings and orders are taken, who does what and when, where information is kept, and where time and money could be saved. From that, we design one joined-up system: your processes, tasks and schedules working together, rather than a collection of separate tools that never quite agree.</p>
            <p>We believe you have to understand something before you can build it well. Copying another business's tools is easy. Designing a system that fits the way your business really works takes understanding, so that's where we start. Then we build. Your website, software and dashboard all come from the same plan, so they run seamlessly together from day one and can grow as your business does.</p>
        </div>
    </div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <?php section_head('What we do', 'Design first, then build', 'Most businesses add tools one at a time as they grow. We bring them together in four stages.'); ?>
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
    <div class="kit-grid kit-grid--2 psp-light-grid">
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 12h8M5 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM19 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>Everything joined up</h3>
            <p>When your website, bookings, payments, customer records and reports are designed together, information is entered once and appears everywhere it's needed. No copying between apps, and no figures that don't match.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>Built around you</h3>
            <p>Off-the-shelf tools make you work their way. A system designed for your business works your way, and can change when the way you work changes.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="8" cy="12" r="4"/><path d="M12 12h9M18 12v3M21 12v2"/></svg>Yours to use</h3>
            <p>Your words, photos and customer records always belong to you, and your dashboard and add-ons are yours to use for as long as you like. You just pay for hosting, instead of renting your own business back each month from a string of providers.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 10h18M7 15h4"/></svg>Clear costs</h3>
            <p>You see the plan and its cost in tokens before anything starts, and every token used afterwards, with an evening summary on any day we use them. You only pay for the work we do and the set prices you've agreed, such as add-ons and hosting.</p>
        </article>
    </div>
</div>
</section>

<section class="kit-section kit-section--alt">
<div class="kit-container">
    <?php section_head('Our standards', 'Planned, built, tested, supported', 'Every system is designed by Paul and built by us, with Paul overseeing every stage from first plan to final check.'); ?>
    <div class="kit-grid kit-grid--4 psp-light-grid">
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 4h16v16H4zM4 9h16M9 9v11"/></svg>Planned</h3>
            <p>Nothing is built until you've agreed the plan and its cost, so you always know what you're getting.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 20h16M6 20V10l6-5 6 5v10M10 20v-5h4v5"/></svg>Built</h3>
            <p>Built carefully to the plan, with your website, software and dashboard working as one.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12l4 4 10-10"/><path d="M3 3h18v18H3z" opacity=".5"/></svg>Tested</h3>
            <p>Tested on computers, tablets and phones before it goes live, and checked for speed, accessibility and security.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 13a8 8 0 0 1 16 0M4 13v4h3v-5H4M20 13v4h-3v-5h3M17 17c0 2-2 3-5 3"/></svg>Supported</h3>
            <p>We stay with you afterwards: improving what we've built and adding features as your business grows.</p>
        </article>
    </div>
</div>
</section>

<section class="kit-section">
<div class="kit-container kit-container--narrow">
    <?php section_head('A note from Paul', 'Why I started Paul Smith Publications', ''); ?>
    <div class="psp-about-note">
        <p>I've spent my working life looking at how things are put together. It's simply the way my mind works. Whatever I'm looking at, I want to know how it works: what each part does, how the parts connect, and why. Anyone can copy something. But until you truly understand it, you can't make it better, and you can't build it to fit a business that works differently. That way of seeing things has shaped everything I've done, including more than 25 years in marketing, where I learned first-hand what brings customers in and what keeps them coming back.</p>
        <p>Again and again, I met the same problem: good businesses held back by systems that were never designed, just added one at a time. A booking app here, a payments service there, a spreadsheet to hold it all together.</p>
        <p>So I set out to do it properly. That's why we design every detail of the systems we build. Every section of your dashboard is there for a reason: to make the most of each part of your business, and to tell you exactly what you need to know, when you need to know it.</p>
        <p>Paul Smith Publications exists to give growing businesses what larger companies take for granted: a system designed around how they work, built properly, and theirs to use for as long as they need it.</p>
        <div class="psp-about-why">
            <h3 class="kit-h3 psp-about-why__title">Why Publications?</h3>
            <p>Because a website, a newspaper or a guide that's always up to date all have to be published. We build it, then we publish it.</p>
        </div>
        <p>When you work with us, you deal with me. I'll listen first, ask a lot of questions, and only build what will genuinely help. And if you need something we don't offer yet, we'll do our very best to build it just for you. That's the part of the job that makes us happiest.</p>
        <p class="psp-about-sign">Paul Smith</p>
    </div>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
