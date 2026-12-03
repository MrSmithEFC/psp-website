<?php
/** @var array $page  ['title' => ..., 'description' => ..., 'nav' => ...] */
$config = require __DIR__ . '/config.php';
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$nav = [
    'websites'     => ['Websites', '/websites'],
    'software'     => ['Software', '/software'],
    'dashboards'   => ['Dashboards', '/dashboards'],
    'how-it-works' => ['How it works', '/how-it-works'],
    'about'        => ['About', '/about'],
];
$current = $page['nav'] ?? '';
?><!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?> | <?= e($config['site_name']) ?></title>
<meta name="description" content="<?= e($page['description']) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css?v=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="logo" href="/" aria-label="<?= e($config['site_name']) ?> home">P S P</a>
    <button class="menu-toggle" aria-expanded="false" aria-controls="site-nav">Menu</button>
    <nav id="site-nav" class="site-nav" aria-label="Main">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= $href ?>"<?= $current === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="<?= e($config['client_login']) ?>">Client login</a>
      <a class="btn btn-light" href="/contact">Get in touch</a>
    </nav>
  </div>
</header>
<main id="main">
