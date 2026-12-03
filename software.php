<?php
$page = ['title' => 'Software', 'description' => 'Software built around the way your business works, plus our own products.', 'nav' => 'software'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('Software', 'Software shaped around your business', 'Not the other way round.', 'software.jpg');
?>
<section class="section">
  <div class="wrap grid-2">
    <div class="stack">
      <h2>Built for you</h2>
      <p>Booking systems, client portals, quoting tools, stock and job tracking: anything you'd normally rent from a separate service, built to fit how you actually work.</p>
      <p>We start by mapping your business: who does what, what information moves where, and what slows you down. Then we design the software around that, so it's simple to use from day one.</p>
    </div>
    <img class="photo" src="/assets/img/software.jpg" alt="" loading="lazy">
  </div>
</section>
<section class="band band-light">
  <div class="wrap narrow stack">
    <h2>Built by PSP</h2>
    <p>We also build our own products, which clients can use or buy.</p>
    <div class="compare">
      <div>
        <h3>PSP Tokens</h3>
        <p>Pre-paid time tracking for client work. Clients buy tokens, see every one used, and get an evening summary. It's what we use ourselves, and it can be set up in your own brand.</p>
      </div>
    </div>
  </div>
</section>
<section class="section">
  <div class="wrap narrow center stack">
    <h2>Part of something bigger</h2>
    <p class="lead">Software works best alongside a website that brings customers in and a dashboard to run it from. See <a href="/package">the package</a>.</p>
    <a class="btn btn-dark" href="/contact">Get in touch</a>
  </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
