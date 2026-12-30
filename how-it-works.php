<?php
$page = ['title' => 'How it works', 'description' => 'Five simple steps from a free consultation to a written plan costed in tokens and work beginning. One token is 30 minutes of work.', 'nav' => 'how-it-works'];
require __DIR__ . '/includes/header.php';
page_hero('How it works', 'From first chat to first build', 'Five simple steps, and you can see where your money goes at every one.', 'hero.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <?php steps(); ?>
</div>
</section>

<section class="kit-section psp-navy">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__body">
            <span class="kit-label">Tokens</span>
            <h2 class="kit-h2">Tokens</h2>
            <?= title_line() ?>
            <p class="psp-lead">One token is 30 minutes of work. Larger packs cost less per token.</p>
            <?php psp_list([
                'Buy tokens up front in your client account.',
                'See the tokens used each day and your balance.',
                'Get a summary email in the evening, on any day we use your tokens.',
                'We\'ll let you know before you run low.',
            ]); ?>
            <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="/estimate">Estimate my project</a><a class="kit-btn kit-btn--outline" href="/faq">Questions and answers</a></div>
        </div>
        <div><?php token_prices($config); ?></div>
    </div>
</div>
</section>

<section class="kit-intro">
    <div class="kit-container kit-intro__inner">
        <span class="kit-label">Clients</span>
        <h2 class="kit-h2">Already a client?</h2>
        <?= title_line() ?>
        <p class="kit-intro__text">Log in to see your tokens, balance and daily summaries.</p>
        <div class="kit-btn-row"><a class="kit-btn" href="<?= e($config['client_login']) ?>">Client login</a><a class="kit-btn kit-btn--outline" href="/build-your-own">Build your own</a></div>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
