</main>

<footer class="kit-footer">
    <div class="kit-container kit-footer__grid">
        <div>
            <a class="kit-logo" href="/" aria-label="<?= e($config['site_name']) ?>: home">
                <span class="kit-logo__name">Paul Smith</span>
                <span class="kit-logo__sub">Publications</span>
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
            </ul>
        </div>
        <div>
            <h2 class="kit-footer__heading">Explore</h2>
            <ul class="kit-footer__list">
                <li><a href="/build-your-own">Build your own</a></li>
                <li><a href="/how-it-works">How it works</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/contact">Contact</a></li>
                <li><a href="<?= e($config['client_login']) ?>">Client login</a></li>
            </ul>
        </div>
        <div>
            <h2 class="kit-footer__heading">Get in touch</h2>
            <ul class="kit-footer__list">
                <li><a class="kit-footer__social" href="mailto:<?= e($config['email']) ?>"><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg><span><?= e($config['email']) ?></span></a></li>
                <li><a class="kit-footer__social" href="tel:<?= e($config['phone_link']) ?>"><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span><?= e($config['phone_display']) ?></span></a></li>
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
</body>
</html>
