<?php
$page = ['title' => 'Websites', 'description' => 'Fast, clear websites that win you enquiries and are easy to keep up to date.', 'nav' => 'websites'];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('Websites', 'A website that works as hard as you do', 'Fast, clear websites that win you enquiries and are easy to keep up to date.', 'websites.jpg');
?>
<section class="section">
  <div class="wrap grid-2">
    <div class="stack">
      <h2>Who it's for</h2>
      <p>Businesses that need a proper home online: somewhere customers can understand what you do, trust you, and get in touch or book in a couple of taps.</p>
      <p>Whether you're starting from nothing or replacing a site that's tired and hard to change, we plan it around what your customers need to do, then build it.</p>
    </div>
    <img class="photo" src="/assets/img/websites.jpg" alt="" loading="lazy">
  </div>
</section>
<section class="band band-light">
  <div class="wrap narrow stack">
    <h2>What's included</h2>
    <ul class="list">
      <li>Design in your own brand colours and style</li>
      <li>Pages that work properly on phones, tablets and computers</li>
      <li>Contact and booking forms that send straight to you</li>
      <li>Search-engine basics, so people can find you</li>
      <li>Hosting and secure (SSL) set-up</li>
      <li>Simple ways to keep it up to date</li>
    </ul>
  </div>
</section>
<section class="section">
  <div class="wrap narrow center stack">
    <h2>Want it to do more?</h2>
    <p class="lead">Add the software behind it and a dashboard to run it all from. That's <a href="/package">the package</a>.</p>
    <a class="btn btn-dark" href="/contact">Get in touch</a>
  </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
