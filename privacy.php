<?php
$page = ['title' => 'Privacy notice', 'description' => 'How Paul Smith Publications uses your information.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
?>
<section class="section">
  <div class="wrap prose">
    <h1 style="color: var(--navy); font-size: clamp(30px, 4vw, 48px);">Privacy notice</h1>
    <p class="small">Draft, to be reviewed before launch. Last updated <?= date('j F Y') ?>.</p>
    <h2>Who we are</h2>
    <p>Paul Smith Publications ("we") runs this website. You can contact us at <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a> or <?= e($config['phone_display']) ?>.</p>
    <h2>What we collect</h2>
    <p>When you use our enquiry form we collect your name, email address, and anything else you choose to give us: phone number, business name, the services you're interested in, a rough budget and your message.</p>
    <h2>How we use it</h2>
    <p>Only to reply to your enquiry and arrange your consultation. If you become a client, we use your details to deliver the work and run your client account. We do not sell your information or use it for unrelated marketing.</p>
    <h2>How long we keep it</h2>
    <p>Enquiries that don't lead to work are deleted within 12 months. Client records are kept for as long as the law requires for business records.</p>
    <h2>Your rights</h2>
    <p>You can ask to see, correct or delete the information we hold about you by emailing us. You can also complain to the Information Commissioner's Office (ico.org.uk).</p>
    <h2>Cookies</h2>
    <p>This website uses one essential cookie to keep the enquiry form secure. It does not use tracking or advertising cookies.</p>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
