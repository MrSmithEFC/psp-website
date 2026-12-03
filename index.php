<?php
$page = ['title' => 'Websites, software and dashboards', 'description' => 'Paul Smith Publications designs and builds websites, software and dashboards around your business, paid for in simple time tokens.', 'nav' => 'home'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
?>
<section class="hero">
  <div class="wrap center stack">
    <p class="eyebrow">Paul Smith Publications</p>
    <?= zigzag() ?>
    <h1>Websites, software and dashboards, built around your business</h1>
    <p class="lead">We design how your business should work, then build it, so you stop paying for five tools that don't talk to each other.</p>
    <div class="btn-row">
      <a class="btn btn-light" href="/contact">Book a free consultation</a>
      <a class="btn btn-outline" href="#how">See how it works</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head"><p class="eyebrow">What we build</p><h2>Three services</h2></div>
    <div class="grid">
      <article class="card"><h3>Websites</h3><p>Fast, clear websites that win you enquiries and are easy to keep up to date.</p><a href="/websites">Find out more</a></article>
      <article class="card"><h3>Software</h3><p>Tools built for the way you work, from booking systems to internal apps.</p><a href="/software">Find out more</a></article>
      <article class="card"><h3>Dashboards</h3><p>One login for everything you run. Replace separate subscriptions with one place that's yours.</p><a href="/dashboards">Find out more</a></article>
    </div>
  </div>
</section>

<section class="band band-dark">
  <div class="wrap narrow center stack">
    <?= zigzag() ?>
    <h2>Better together</h2>
    <p class="lead">Your website, the software behind it and the dashboard you run it from, planned as one system. Everything connects, nothing is duplicated, and you have one point of contact.</p>
    <a class="btn btn-light" href="/package">Explore the package</a>
  </div>
</section>

<section class="section" id="how">
  <div class="wrap">
    <div class="section-head"><p class="eyebrow">From first chat to first build</p><h2>How it works</h2></div>
    <?php include __DIR__ . '/includes/steps.php'; ?>
  </div>
</section>

<section class="band band-light">
  <div class="wrap grid-2">
    <div class="stack">
      <h2>Simple, fair tokens</h2>
      <p class="lead">One token is 30 minutes of work. You buy tokens up front, see each one used, and get a summary every evening. No surprise invoices.</p>
      <p class="small">Tokens last 12 months from purchase.</p>
    </div>
    <?php include __DIR__ . '/includes/packs.php'; ?>
  </div>
</section>

<section class="section">
  <div class="wrap narrow center stack">
    <p class="eyebrow">About</p>
    <h2>The architect behind it</h2>
    <?= zigzag() ?>
    <p class="lead">Paul Smith Publications is led by Paul Smith, a systems architect. We see how a service is built and design yours properly before anything is written. Then we build it with Claude, the AI assistant, which means you get quality work quicker.</p>
    <a href="/about">More about us</a>
  </div>
</section>

<?php cta_band(); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
