<?php
http_response_code(404);
// The address they tried, passed to the contact form so the enquiry is marked as a 404 enquiry
$missing = substr(preg_replace('/[^\x21-\x7E]/', '', parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), 0, 200);
$page = ['title' => 'Page not found', 'description' => 'This page could not be found.', 'noindex' => true, 'nav' => ''];
require __DIR__ . '/includes/header.php';
?>
<section class="kit-404 psp-navy" aria-labelledby="nf-title">
    <div class="kit-container">
        <div class="kit-panel kit-404__panel">
            <p class="kit-404__code" aria-hidden="true">404</p>
            <h1 class="kit-h2" id="nf-title">Page not found</h1>
            <?= title_line() ?>
            <p>Sorry, we couldn't find that page. It may have moved, or the address may have a small typing mistake. These should help you find your way:</p>
            <ul class="psp-404-links">
                <li><a href="/">Home</a></li>
                <li><a href="/package">Our services</a></li>
                <li><a href="/websites#examples">Example websites</a></li>
                <li><a href="/build-your-own">Build your own</a></li>
                <li><a href="/faq">Questions and answers</a></li>
                <li><a href="/contact?from=404&amp;missing=<?= e(rawurlencode($missing)) ?>">Contact us</a></li>
            </ul>
            <div class="kit-btn-row">
                <a class="kit-btn kit-btn--on-dark" href="/">Back to the home page</a>
                <a class="kit-btn kit-btn--outline" href="/contact?from=404&amp;missing=<?= e(rawurlencode($missing)) ?>">Tell us what you were looking for</a>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
