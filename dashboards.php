<?php
$page = ['title' => 'Dashboards', 'description' => 'One login for everything you run. Replace separate subscriptions with one place that is yours.', 'nav' => 'dashboards'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('Dashboards', 'Everything you run, in one place', 'One login for everything you run. Replace separate subscriptions with one place that\'s yours.', 'dashboards.jpg');
?>
<section class="section">
  <div class="wrap grid-2">
    <div class="stack">
      <h2>The problem</h2>
      <p>Most small businesses end up paying for a different service for every job. A salon might pay one company for bookings, another for payments, another for reminders, another for reviews and another for marketing.</p>
      <p>That's five logins, five monthly bills, and information that never quite matches up.</p>
    </div>
    <img class="photo" src="/assets/img/dashboards.jpg" alt="" loading="lazy">
  </div>
</section>
<section class="band band-light">
  <div class="wrap stack">
    <h2 class="center">Before and after</h2>
    <div class="compare">
      <div>
        <h3>Before</h3>
        <ul class="list">
          <li>A booking service</li>
          <li>A payments service</li>
          <li>A reminders service</li>
          <li>A reviews service</li>
          <li>A marketing service</li>
        </ul>
      </div>
      <div>
        <h3>After</h3>
        <ul class="list">
          <li>One dashboard, one login</li>
          <li>All your information in one place</li>
          <li>Built for your business and owned by you</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<section class="section">
  <div class="wrap narrow center stack">
    <h2>Better with the rest</h2>
    <p class="lead">A dashboard is the control room for your website and software. See <a href="/package">the package</a>.</p>
    <a class="btn btn-dark" href="/contact">Get in touch</a>
  </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
