<?php
$page = ['title' => 'About', 'description' => 'Paul Smith Publications is led by Paul Smith, a systems architect who builds with Claude.', 'nav' => 'about'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('About', 'The architect behind it', 'We design it properly first, then we build it.', 'about.jpg');
?>
<section class="section">
  <div class="wrap grid-2">
    <div class="stack">
      <h2>Design first</h2>
      <p>Paul Smith Publications is led by Paul Smith, a systems architect. Show us a service your business relies on and we can see how it's built: what information it holds, how the parts talk to each other, and where it falls short for you.</p>
      <p>That means your website, software and dashboard are planned as one system before anything is written, so they fit together and grow with you.</p>
    </div>
    <img class="photo" src="/assets/img/about.jpg" alt="" loading="lazy">
  </div>
</section>
<section class="band band-light">
  <div class="wrap narrow stack">
    <h2>Built with Claude</h2>
    <p>We build with Claude, the AI assistant. Paul designs and directs the work and checks every result; Claude speeds up the building. You get quality work quicker, and you only pay for the time used, in tokens.</p>
  </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
