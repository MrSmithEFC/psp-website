<?php
$page = ['title' => 'Software', 'description' => 'Ready-made add-ons that replace the apps your business rents, bought once with tokens and plugged into your dashboard, plus software built around the way you work.', 'nav' => 'software'];
require __DIR__ . '/includes/header.php';
page_hero('Software', 'Software shaped around your business', 'Not the other way round.', 'real/software.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Software</span>
            <h2 class="kit-h2">Built for you</h2>
            <?= title_line() ?>
            <p>Bookings, reminders, email campaigns, invoices, job tracking and more: ready-made add-ons for the jobs you'd normally rent a separate app for. Each one is bought once with tokens, plugs into your dashboard and already knows your clients. Need something different? We can build that too.</p>
            <p>We start by mapping your business: who does what, what information moves where, and what slows you down. Then we design the software around that, so it's simple to use from day one.</p>
        </div>
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x3 psp-screen" src="/assets/img/dash/diary-thumb.jpg" alt="The Bookings add-on in a dashboard: today's diary with each person's appointments on one line, in navy, plum and green" width="960" height="600" loading="lazy"></div>
    </div>
</div>
</section>

<section class="kit-section kit-section--alt" id="what-we-replace">
<div class="kit-container">
    <?php section_head('What we replace', 'One system instead of a stack of subscriptions', 'Each add-on does the job of a service many businesses rent every month. You buy it once with tokens, it plugs into your dashboard, and it already knows your clients.'); ?>
    <div class="kit-grid kit-grid--2 psp-light-grid psp-replace">
        <?php foreach ($config['replaces'] as $group => $rows): ?>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><?= e($group) ?></h3>
            <ul class="psp-replace__list">
                <?php foreach ($rows as $r): ?>
                <li><span class="psp-replace__addon"><?= e($r['addon']) ?></span><span class="psp-replace__instead">Instead of <?= e($r['instead']) ?></span></li>
                <?php endforeach; ?>
            </ul>
        </article>
        <?php endforeach; ?>
    </div>
    <p class="psp-replace__small">Names are shown only so you can see what each add-on does. They belong to their owners, who are not connected with us. Many of these services are very good; our add-ons simply put everything in one place.</p>
</div>
</section>

<?php $ex = $config['replaces_example']; $exTotal = array_sum(array_column($ex['lines'], 'monthly')); ?>
<section class="kit-section">
<div class="kit-container kit-container--narrow">
    <?php section_head('A savings example', $ex['title'], 'What four everyday subscriptions cost, at their published UK prices.'); ?>
    <div class="kit-prices psp-replace__example">
        <div class="kit-prices__group">
            <h3 class="kit-h3 kit-prices__title">Every month</h3>
            <ul class="kit-prices__list">
                <?php foreach ($ex['lines'] as $l): ?>
                <li class="kit-price"><span class="kit-price__name"><?= e($l['what']) ?><span class="psp-replace__svc"><?= e($l['service']) ?></span></span><span class="kit-price__leader" aria-hidden="true"></span><span class="kit-price__amount">£<?= number_format($l['monthly'], 2) ?></span></li>
                <?php endforeach; ?>
                <li class="kit-price psp-replace__total"><span class="kit-price__name">Total</span><span class="kit-price__leader" aria-hidden="true"></span><span class="kit-price__amount">£<?= number_format($exTotal, 2) ?> a month</span></li>
                <li class="kit-price psp-replace__total"><span class="kit-price__name">Over a year</span><span class="kit-price__leader" aria-hidden="true"></span><span class="kit-price__amount">£<?= number_format($exTotal * 12) ?></span></li>
                <li class="kit-price psp-replace__total"><span class="kit-price__name">Over three years</span><span class="kit-price__leader" aria-hidden="true"></span><span class="kit-price__amount">£<?= number_format($exTotal * 36) ?></span></li>
            </ul>
        </div>
        <p class="kit-prices__notes">Prices as of <?= e($config['replaces_checked']) ?>, from published UK prices, before VAT. Introductory and yearly-plan prices where those are the ones shown. Card fees and extra charges are not included.</p>
    </div>
    <p class="psp-replace__with">With us, the matching add-ons are paid for once, in tokens, and they're yours to use forever. No monthly software subscriptions. You just pay for hosting, and your plan sets out that and any other running costs, such as text messages, before any work starts.</p>
    <div class="kit-btn-row"><a class="kit-btn" href="/savings">Work out your own savings</a><a class="kit-btn kit-btn--outline" href="/estimate">Estimate your build</a></div>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container kit-container--narrow">
    <?php section_head('Our own products', 'Built by PSP', 'We also build our own products, which clients can use or buy.'); ?>
    <article class="kit-card kit-corners">
        <span class="kit-corners__marks" aria-hidden="true"></span>
        <h3 class="kit-h3 kit-card__title">PSP Tokens</h3>
        <p class="kit-card__text">Pre-paid time tracking for client work. Clients buy tokens, see every one used, and get an evening summary on any day they're used. It's what we use ourselves, and it can be set up in your own brand.</p>
    </article>
</div>
</section>

<section class="kit-intro">
    <div class="kit-container kit-intro__inner">
        <h2 class="kit-h2">Part of something bigger</h2>
        <?= title_line() ?>
        <p class="kit-intro__text">Software works best alongside a website that brings customers in and a dashboard to run it from. See <a class="kit-text-link" href="/package">the package</a>.</p>
        <div class="kit-btn-row"><a class="kit-btn" href="/contact">Book a free consultation</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
