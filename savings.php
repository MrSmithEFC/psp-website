<?php
$page = [
    'title' => 'Subscription savings calculator',
    'description' => 'Tick the apps and subscriptions your business pays for and see what they cost you every year, compared with one system built around you and bought once.',
    'nav' => 'savings',
    'scripts' => ['/assets/js/tools.js'],
];
require __DIR__ . '/includes/header.php';
page_hero('Savings calculator', 'What are your subscriptions costing you?', 'Tick the tools you pay for each month. See what they add up to, and what that money could build instead.', 'real/dashboards.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="psp-calc" data-psp-savings>
        <div class="psp-calc__panel">
            <h2 class="kit-h3 psp-calc__title">Which of these do you pay for?</h2>
            <p class="psp-calc__hint">Amounts are typical monthly prices for a small business. Change any of them to match your own bills.</p>
            <ul class="psp-tools">
                <?php foreach ($config['savings_tools'] as $i => $t): ?>
                <li class="psp-tool">
                    <label class="psp-tool__pick" for="tool-<?= $i ?>">
                        <input type="checkbox" id="tool-<?= $i ?>" data-tool>
                        <span><span class="psp-tool__name"><?= e($t['name']) ?></span><span class="psp-tool__eg"><?= e($t['eg']) ?></span></span>
                    </label>
                    <span class="psp-tool__cost">£<input class="kit-input psp-tool__input" type="number" inputmode="decimal" min="0" max="5000" step="1" value="<?= (int)$t['monthly'] ?>" aria-label="Monthly cost of <?= e($t['name']) ?>" data-monthly><span class="psp-tool__per">a month</span></span>
                </li>
                <?php endforeach; ?>
                <li class="psp-tool psp-tool--other">
                    <label class="psp-tool__pick" for="tool-other">
                        <input type="checkbox" id="tool-other" data-tool>
                        <span><span class="psp-tool__name">Anything else</span><span class="psp-tool__eg">other apps and add-ons</span></span>
                    </label>
                    <span class="psp-tool__cost">£<input class="kit-input psp-tool__input" type="number" inputmode="decimal" min="0" max="5000" step="1" value="0" aria-label="Monthly cost of anything else" data-monthly><span class="psp-tool__per">a month</span></span>
                </li>
            </ul>
        </div>
        <aside class="psp-calc__result" id="psp-total" aria-live="polite">
            <p class="psp-calc__label">You're paying</p>
            <p class="psp-calc__big"><span data-out="year">£0</span><span class="psp-calc__unit">a year</span></p>
            <dl class="psp-calc__rows">
                <div><dt>Each month</dt><dd data-out="month">£0</dd></div>
                <div><dt>Over 3 years</dt><dd data-out="three">£0</dd></div>
                <div><dt>Separate logins</dt><dd data-out="count">0</dd></div>
            </dl>
            <p class="psp-calc__text" data-out="message">Tick the tools you use to see your total.</p>
            <div class="kit-btn-row kit-btn-row--left">
                <a class="kit-btn kit-btn--on-dark" href="/contact">Book a free consultation</a>
                <a class="kit-btn kit-btn--outline-on-dark" href="/estimate">Estimate your build</a>
            </div>
        </aside>
    </div>
    <a class="psp-calc__mini" href="#psp-total" data-mini hidden><span>You're paying</span> <strong data-out="year2">£0</strong> <span>a year</span></a>
    <noscript><p class="psp-calc__hint">This calculator needs JavaScript switched on in your browser.</p></noscript>
</div>
</section>

<section class="kit-section kit-section--alt">
<div class="kit-container">
    <?php section_head('Why it adds up', 'Rent it forever, or buy it once', ''); ?>
    <div class="kit-grid kit-grid--3 psp-light-grid">
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12a8 8 0 1 0 2.3-5.6M4 4v4h4"/></svg>Subscriptions never end</h3>
            <p>Monthly fees keep coming for as long as you trade, and they tend to rise. Every new need usually means another app.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 12h8M5 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM19 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>One system that joins up</h3>
            <p>We plan your website, software and dashboard together, so information is entered once and appears everywhere it's needed.</p>
        </article>
        <article class="psp-light-card">
            <h3 class="kit-h3 psp-light-card__title"><svg class="kit-icon psp-light-card__icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="8" cy="12" r="4"/><path d="M12 12h9M18 12v3M21 12v2"/></svg>Yours to use forever</h3>
            <p>No monthly software subscriptions. You just pay for hosting, and your plan sets out that and any other running costs clearly.</p>
        </article>
    </div>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
