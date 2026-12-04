<?php
$page = ['title' => 'About', 'description' => 'Paul Smith Publications is led by Paul Smith, a systems architect who builds with Claude.', 'nav' => 'about'];
require __DIR__ . '/includes/header.php';
page_hero('About', 'The architect behind it', 'We design it properly first, then we build it.', 'about.jpg');
?>
<section class="kit-section">
<div class="kit-container">
    <div class="kit-split">
        <div class="kit-split__media"><img class="kit-photo kit-photo--4x5" src="/assets/img/about.jpg" alt="" width="800" height="1000" loading="lazy"></div>
        <div class="kit-split__body">
            <span class="kit-label">About</span>
            <h2 class="kit-h2">Design first</h2>
            <?= wave('kit-wave--left') ?>
            <p>Paul Smith Publications is led by Paul Smith, a systems architect. Show us a service your business relies on and we can see how it's built: what information it holds, how the parts talk to each other, and where it falls short for you.</p>
            <p>That means your website, software and dashboard are planned as one system before anything is written, so they fit together and grow with you.</p>
        </div>
    </div>
</div>
</section>

<section class="kit-intro kit-section--alt">
    <div class="kit-container kit-intro__inner">
        <span class="kit-label">How we work</span>
        <h2 class="kit-h2">Built with Claude</h2>
        <?= wave() ?>
        <p class="kit-intro__text">We build with Claude, the AI assistant. Paul designs and directs the work and checks every result; Claude speeds up the building. You get quality work quicker, and you only pay for the time used, in tokens.</p>
    </div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
