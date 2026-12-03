<?php
// Small reusable pieces.
function zigzag(string $class = ''): string {
    return '<svg class="zigzag ' . $class . '" aria-hidden="true" width="96" height="12" viewBox="0 0 96 12"><polyline points="0,10 8,2 16,10 24,2 32,10 40,2 48,10 56,2 64,10 72,2 80,10 88,2 96,10" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>';
}

function page_hero(string $eyebrow, string $title, string $lead, string $image): void { ?>
<section class="page-hero" style="background-image: linear-gradient(rgba(16,26,44,.80), rgba(16,26,44,.88)), url('/assets/img/<?= e($image) ?>');">
  <div class="wrap narrow center stack">
    <p class="eyebrow"><?= e($eyebrow) ?></p>
    <?= zigzag() ?>
    <h1><?= e($title) ?></h1>
    <p class="lead"><?= e($lead) ?></p>
  </div>
</section>
<?php }

function cta_band(): void { ?>
<section class="band band-dark">
  <div class="wrap narrow center stack">
    <h2>Tell us what you need</h2>
    <p class="lead">A free consultation by phone or video call. You'll leave with a clearer picture of what's possible.</p>
    <a class="btn btn-light" href="/contact">Book a free consultation</a>
  </div>
</section>
<?php }
