<?php
$page = ['title' => 'How it works', 'description' => 'From a free consultation to a written plan, tokens and work beginning.', 'nav' => 'how-it-works'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('How it works', 'From first chat to first build', 'Five simple steps, and you can see where your money goes at every one.', 'hero.jpg');
?>
<section class="section">
  <div class="wrap">
    <?php include __DIR__ . '/includes/steps.php'; ?>
  </div>
</section>
<section class="band band-light">
  <div class="wrap grid-2">
    <div class="stack">
      <h2>Tokens</h2>
      <p class="lead">One token is 30 minutes of work. Larger packs cost less per token.</p>
      <ul class="list">
        <li>Buy tokens up front in your client account.</li>
        <li>See the tokens used each day and your balance.</li>
        <li>Get a summary email every evening with what was done.</li>
        <li>We'll let you know before you run low.</li>
      </ul>
      <p class="small">Tokens last 12 months from purchase and the oldest are used first.</p>
    </div>
    <?php include __DIR__ . '/includes/packs.php'; ?>
  </div>
</section>
<section class="section">
  <div class="wrap narrow center stack">
    <h2>Already a client?</h2>
    <p class="lead">Log in to see your tokens, balance and daily summaries.</p>
    <a class="btn btn-dark" href="<?= e($config['client_login']) ?>">Client login</a>
  </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
