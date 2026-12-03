<?php
$page = ['title' => 'The Package', 'description' => 'Your website, software and dashboard planned and built as one system.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('The Package', 'One plan. One system. One point of contact.', 'Your website, the software behind it and the dashboard you run it from, planned and built together.', 'package.jpg');
?>
<section class="band band-dark">
  <div class="wrap stack">
    <h2 class="center">How the three fit together</h2>
    <div class="trio">
      <div><h3>Website</h3><p>Brings customers in.</p></div>
      <div><h3>Software</h3><p>Does the work.</p></div>
      <div><h3>Dashboard</h3><p>Lets you run it all.</p></div>
    </div>
  </div>
</section>
<section class="section">
  <div class="wrap narrow stack">
    <h2>Why together works better</h2>
    <ul class="list">
      <li>Everything connects: a booking on your website appears in your dashboard straight away.</li>
      <li>Nothing is entered twice, and nothing is paid for twice.</li>
      <li>One combined plan and costing, so you see the whole picture up front.</li>
      <li>One point of contact who understands how all of it fits.</li>
    </ul>
    <p>You can still start with one part and add the others later. We'll plan it so they join up when you do.</p>
    <p><a class="btn btn-dark" href="/contact">Talk to us about the package</a></p>
  </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
