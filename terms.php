<?php
$page = ['title' => 'Terms', 'description' => 'Terms for working with Paul Smith Publications.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
?>
<section class="section">
  <div class="wrap prose">
    <h1 style="color: var(--navy); font-size: clamp(30px, 4vw, 48px);">Terms</h1>
    <p class="small">Draft, to be reviewed before launch. Last updated <?= date('j F Y') ?>.</p>
    <h2>Consultations and plans</h2>
    <p>Your first consultation is free and you are under no obligation. After it we send a written plan with an estimate in tokens. Work starts only when you have accepted the plan and bought tokens.</p>
    <h2>Tokens</h2>
    <p>One token is 30 minutes of work. Time is totalled per project each day and rounded up to the next 30 minutes. Tokens are bought in advance, last 12 months from purchase, and the oldest tokens are used first. We will email you before your balance runs low.</p>
    <h2>Estimates</h2>
    <p>Token estimates are our best judgement at the time of the plan. If the work changes or turns out larger than expected, we will tell you before using more tokens than planned.</p>
    <h2>Refunds</h2>
    <p>Tokens are not refunded through your client account. If something has gone wrong, please contact us and we will put it right.</p>
    <h2>Ownership</h2>
    <p>Once paid for, the website content and software built specifically for you belong to you. Our own products, such as PSP Tokens, are licensed to you rather than sold outright.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
