<?php
/** @var array $page  ['title' => ..., 'description' => ..., 'nav' => ...] */
$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/parts.php';
require_once __DIR__ . '/seo.php';
$current = $page['nav'] ?? '';
$cur = fn(string $key) => $current === $key ? ' aria-current="page"' : '';
// Version stamp from each file's last change, so browsers and the host's cache
// fetch a fresh copy automatically whenever the file is updated.
$v = fn(string $file) => (string)@filemtime(dirname(__DIR__) . $file);
?><!doctype html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page['title']) ?> | <?= e($config['site_name']) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">
<?php seo_head($page, $config); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="/assets/css/kit-theme.css?v=<?= $v('/assets/css/kit-theme.css') ?>">
    <link rel="stylesheet" href="/assets/css/kit.css?v=<?= $v('/assets/css/kit.css') ?>">
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= $v('/assets/css/site.css') ?>">
    <link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
    <script src="/assets/js/kit.js?v=<?= $v('/assets/js/kit.js') ?>" defer></script>
    <script src="/assets/js/site.js?v=<?= $v('/assets/js/site.js') ?>" defer></script>
<?php foreach ($page['scripts'] ?? [] as $js): ?>
    <script src="<?= e($js) ?>?v=<?= $v($js) ?>" defer></script>
<?php endforeach; ?>
</head>
<body class="kit-page" data-email="<?= e($config['email']) ?>">
<div id="top"></div>
<a class="kit-skip-link" href="#main">Skip to content</a>
<div class="kit-topbar">
    <div class="kit-container kit-topbar__inner">
        <span>Free consultation by phone or video call</span>
        <span class="kit-topbar__sep psp-topbar-login" aria-hidden="true">|</span>
        <a class="psp-topbar-login" href="<?= e($config['client_login']) ?>">Client login</a>
    </div>
</div>
<header class="kit-header psp-header--flush">
    <div class="kit-container kit-header__inner">
        <button class="kit-menu-toggle" type="button" aria-expanded="false" aria-controls="kit-nav">
            <svg class="kit-icon kit-menu-toggle__open" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 6h18M3 12h18M3 18h18"/></svg><svg class="kit-icon kit-menu-toggle__close" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5L5 19"/></svg><span class="kit-sr-only">Menu</span>
        </button>
        <a class="kit-logo psp-logo-box" href="/" aria-label="<?= e($config['site_name']) ?>: home">
            <span class="kit-logo__name">Paul Smith</span>
            <span class="kit-logo__sub">Publications</span>
            <span class="psp-logo__line">Websites<i aria-hidden="true">·</i>Software<i aria-hidden="true">·</i>Dashboards</span>
        </a>
        <nav id="kit-nav" class="kit-nav" aria-label="Main menu">
            <ul class="kit-nav__list">
                <li class="kit-nav__item"><a href="/"<?= $cur('home') ?>>Home</a></li>
                <li class="kit-nav__item">
                    <a href="/package"<?= in_array($current, ['websites', 'software', 'dashboards', 'package', 'savings', 'estimate'], true) ? ' aria-current="page"' : '' ?>>Services</a>
                    <button type="button" class="kit-nav__sub-toggle" aria-expanded="false" aria-controls="kit-sub-services">
                        <svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg><span class="kit-sr-only">Services menu</span>
                    </button>
                    <ul class="kit-nav__sub" id="kit-sub-services">
                        <li><a href="/websites">Websites</a></li>
                        <li><a href="/software">Software</a></li>
                        <li><a href="/dashboards">Dashboards</a></li>
                        <li><a href="/package">The Package</a></li>
                        <li><a href="/savings">Savings calculator</a></li>
                        <li><a href="/estimate">Token estimator</a></li>
                    </ul>
                </li>
                <li class="kit-nav__item"><a href="/how-it-works"<?= in_array($current, ['how-it-works', 'faq'], true) ? ' aria-current="page"' : '' ?>>How it works</a>
                    <button type="button" class="kit-nav__sub-toggle" aria-expanded="false" aria-controls="kit-sub-how">
                        <svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg><span class="kit-sr-only">How it works menu</span>
                    </button>
                    <ul class="kit-nav__sub" id="kit-sub-how">
                        <li><a href="/how-it-works">The five steps</a></li>
                        <li><a href="/faq">Questions and answers</a></li>
                    </ul>
                </li>
                <li class="kit-nav__item"><a href="/about"<?= $cur('about') ?>>About</a></li>
                <li class="kit-nav__item"><a href="/contact"<?= $cur('contact') ?>>Contact</a></li>
            </ul>
            <a class="kit-btn kit-btn--small kit-nav__cta" href="/build-your-own"<?= $cur('build') ?>>Build your own</a>
        </nav>
        <a class="kit-logo psp-logo-box psp-client-box" href="<?= e($config['client_login']) ?>">
            <span class="kit-logo__name">Client Area</span>
            <span class="kit-logo__sub">Sign in</span>
            <span class="psp-logo__line">Tokens<i aria-hidden="true">·</i>Dashboard</span>
        </a>
    </div>
</header>
<main id="main">
