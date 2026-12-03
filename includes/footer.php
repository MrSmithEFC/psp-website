</main>
<footer class="site-footer">
  <div class="wrap footer-inner">
    <div>
      <p class="footer-name"><?= e($config['site_name']) ?></p>
      <p><a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a> · <a href="tel:<?= e($config['phone_link']) ?>"><?= e($config['phone_display']) ?></a></p>
    </div>
    <nav aria-label="Footer" class="footer-nav">
      <a href="<?= e($config['client_login']) ?>">Client login</a>
      <a href="/privacy">Privacy</a>
      <a href="/terms">Terms</a>
    </nav>
  </div>
  <div class="wrap footer-small">© <?= date('Y') ?> <?= e($config['site_name']) ?></div>
</footer>
<script>
  (function () {
    var b = document.querySelector('.menu-toggle'), n = document.getElementById('site-nav');
    if (!b || !n) return;
    b.addEventListener('click', function () {
      var open = n.classList.toggle('open');
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  })();
</script>
</body>
</html>
