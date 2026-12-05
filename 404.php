<?php
http_response_code(404);
$page = ['title' => 'Page not found', 'description' => 'This page could not be found.', 'noindex' => true, 'nav' => ''];
require __DIR__ . '/includes/header.php';
?>
<section class="kit-404 psp-navy" aria-labelledby="nf-title">
    <div class="kit-container">
        <div class="kit-panel kit-404__panel">
            <p class="kit-404__code" aria-hidden="true">404</p>
            <h1 class="kit-h2" id="nf-title">Page not found</h1>
            <?= wave() ?>
            <p>Sorry, we couldn't find that page.</p>
            <div class="kit-btn-row">
                <a class="kit-btn" href="/">Back to the home page</a>
                <a class="kit-btn kit-btn--outline" href="/contact">Contact</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
