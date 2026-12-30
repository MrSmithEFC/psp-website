<?php
// "Client login": coming soon (his choice 2026-12-20, gap 1). Later each client sees their tokens
// and work inside their own dashboard; until then this page explains and points to email.
$page = ['title' => 'Client login: coming soon', 'description' => 'Client login is coming soon.', 'noindex' => true, 'nav' => ''];
require __DIR__ . '/includes/header.php';
?>
<section class="kit-404 psp-navy" aria-labelledby="cl-title">
    <div class="kit-container">
        <div class="kit-panel kit-404__panel">
            <h1 class="kit-h2" id="cl-title">Client login is coming soon</h1>
            <?= title_line() ?>
            <p>We're getting this ready for you. Soon you'll sign in to your own dashboard, where you can see your tokens, the work we've done for you and anything waiting for your OK, all in one place.</p>
            <p>Until then, everything carries on as normal. We email you a short summary on any day we work for you, and you can reach us any time at <a class="kit-text-link" href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a>.</p>
            <div class="kit-btn-row">
                <a class="kit-btn kit-btn--on-dark" href="/contact">Contact us</a>
                <a class="kit-btn kit-btn--outline" href="/">Back to the home page</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
