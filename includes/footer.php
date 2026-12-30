</main>

<aside class="psp-trust" aria-label="Our promises">
    <ul class="kit-container psp-trust__list">
        <li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><span>UK based</span></li>
        <li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="4" y="4" width="16" height="6" rx="1"/><rect x="4" y="14" width="16" height="6" rx="1"/><path d="M8 7h.01M8 17h.01"/></svg><span>Hosted in the UK</span></li>
        <li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="8" cy="12" r="4"/><path d="M12 12h9M18 12v3M21 12v2"/></svg><span>Yours to use forever<small>You just pay for hosting</small></span></li>
        <li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg><span>No tracking cookies</span></li>
    </ul>
</aside>

<footer class="kit-footer">
    <div class="kit-container kit-footer__grid">
        <div>
            <a class="kit-logo psp-foot-logo" href="/" aria-label="<?= e($config['site_name']) ?>: home">
                <img class="psp-foot-logo__img" src="/assets/img/logo/psp-full-navy.svg?v=<?= $v('/assets/img/logo/psp-full-navy.svg') ?>" width="5814" height="1490" alt="PSP, Paul Smith Publications" loading="lazy">
            </a>
            <p class="kit-footer__tagline">Websites, software and dashboards, built around your business.</p>
        </div>
        <div>
            <h2 class="kit-footer__heading">Services</h2>
            <ul class="kit-footer__list">
                <li><a href="/websites">Websites</a></li>
                <li><a href="/software">Software</a></li>
                <li><a href="/dashboards">Dashboards</a></li>
                <li><a href="/package">The Package</a></li>
                <li><a href="/savings">Savings calculator</a></li>
                <li><a href="/estimate">Token estimator</a></li>
                <li><a href="/prices">Prices</a></li>
            </ul>
        </div>
        <div>
            <h2 class="kit-footer__heading">Explore</h2>
            <ul class="kit-footer__list">
                <li><a href="/build-your-own">Build your own</a></li>
                <li><a href="/how-it-works">How it works</a></li>
                <li><a href="/faq">Questions and answers</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/contact">Contact</a></li>
                <li><a href="<?= e($config['client_login']) ?>">Client login</a></li>
            </ul>
        </div>
        <div>
            <h2 class="kit-footer__heading">Get in touch</h2>
            <ul class="kit-footer__list">
                <li><a class="kit-footer__social" href="mailto:<?= e($config['email']) ?>"><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg><span><?= e($config['email']) ?></span></a></li>
                <?php if (!empty($config['show_phone'])): ?><li><a class="kit-footer__social" href="tel:<?= e($config['phone_link']) ?>"><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span><?= e($config['phone_display']) ?></span></a></li><?php else: ?><li><a class="kit-footer__social" href="/contact"><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span>Book a free call</span></a></li><?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="kit-footer__top"><a class="kit-back-to-top" href="#top"><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 19V5M6 11l6-6 6 6"/></svg><span>Back to top</span></a></div>
    <div class="kit-footer__bottom">
        <div class="kit-container kit-footer__bottom-inner">
            <span>© <?= date('Y') ?> <?= e($config['site_name']) ?></span>
            <span><a href="/privacy">Privacy</a> · <a href="/terms">Terms</a></span>
        </div>
    </div>
</footer>
<?php require_once __DIR__ . '/home-extras.php'; phone_book_bar($current ?? ''); ?>
<script src="/assets/js/improve.js?v=<?= $v('/assets/js/improve.js') ?>" defer></script>
</body>
</html>
