<?php
http_response_code(404);
$page = ['title' => 'Page not found', 'description' => 'This page could not be found.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
?>
<section class="section">
  <div class="wrap narrow center stack">
    <h1 style="color: var(--navy);">Page not found</h1>
    <?= zigzag() ?>
    <p class="lead">Sorry, we couldn't find that page.</p>
    <a class="btn btn-dark" href="/">Back to the home page</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
