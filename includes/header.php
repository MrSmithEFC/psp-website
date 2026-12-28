<?php
/** @var array $page  ['title' => ..., 'description' => ..., 'nav' => ...] */
$config = require __DIR__ . '/config.php';
require_once __DIR__ . '/price-list.php';
$config['token_packs'] = psp_token_packs($config['token_packs']);   // set in the dashboard's "Token packs" box
require_once __DIR__ . '/parts.php';
require_once __DIR__ . '/menu.php';
require_once __DIR__ . '/seo.php';
// Leads that couldn't reach the dashboard earlier are tried again after this page has been sent (at most every 10 minutes).
require_once __DIR__ . '/dashboard-leads.php';
dashboard_leads_retry_later();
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
    <title><?= e(psp_page_title($page, $config)) ?></title>
    <meta name="description" content="<?= e($page['description']) ?>">
<?php seo_head($page, $config); ?>
    <?php /* Lettering is served from our own site (assets/fonts, OFL fonts), so visitors' browsers never contact Google.
             A page can add one extra set with $page['extra_fonts'] = 'home' (file assets/fonts/home.css). */ ?>
    <link rel="stylesheet" href="/assets/fonts/site.css?v=<?= $v('/assets/fonts/site.css') ?>">
<?php $xf = preg_replace('/[^a-z0-9-]/', '', (string)($page['extra_fonts'] ?? '')); if ($xf !== '' && is_file(dirname(__DIR__) . '/assets/fonts/' . $xf . '.css')): ?>
    <link rel="stylesheet" href="/assets/fonts/<?= $xf ?>.css?v=<?= $v('/assets/fonts/' . $xf . '.css') ?>">
<?php endif; ?>
    <link rel="stylesheet" href="/assets/css/kit-theme.css?v=<?= $v('/assets/css/kit-theme.css') ?>">
    <link rel="stylesheet" href="/assets/css/kit.css?v=<?= $v('/assets/css/kit.css') ?>">
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= $v('/assets/css/site.css') ?>">
    <link rel="stylesheet" href="/assets/css/improve.css?v=<?= $v('/assets/css/improve.css') ?>">
    <link rel="icon" href="/favicon.ico?v=<?= $v('/favicon.ico') ?>" sizes="any">
    <link rel="icon" href="/assets/img/favicon.svg?v=<?= $v('/assets/img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=<?= $v('/apple-touch-icon.png') ?>">
    <meta name="apple-mobile-web-app-title" content="PSP">
    <script src="/assets/js/kit.js?v=<?= $v('/assets/js/kit.js') ?>" defer></script>
    <script src="/assets/js/site.js?v=<?= $v('/assets/js/site.js') ?>" defer></script>
<?php foreach ($page['scripts'] ?? [] as $js): ?>
    <script src="<?= e($js) ?>?v=<?= $v($js) ?>" defer></script>
<?php endforeach; if (!empty($config['visitor_counter'])): ?>
    <script src="<?= e($config['visitor_counter']) ?>" data-psp-site="" defer></script>
<?php endif; ?>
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
            <?php /* The width and height keep its space while it loads. Very narrow phones get the version without the name, which would be too small to read there. */ ?>
            <picture>
                <source media="(max-width: 359px)" srcset="/assets/img/logo/psp-logo-cream.svg?v=<?= $v('/assets/img/logo/psp-logo-cream.svg') ?>" width="5814" height="1060">
                <img class="psp-logo__img" src="/assets/img/logo/psp-full-cream.svg?v=<?= $v('/assets/img/logo/psp-full-cream.svg') ?>" width="5814" height="1490" alt="PSP, Paul Smith Publications" fetchpriority="high">
            </picture>
        </a>
        <nav id="kit-nav" class="kit-nav" aria-label="Main menu">
            <ul class="kit-nav__list">
                <li class="kit-nav__item"><a href="/"<?= $cur('home') ?>>Home</a></li>
                <li class="kit-nav__item">
                    <a href="/package"<?= in_array($current, ['websites', 'software', 'dashboards', 'package', 'savings', 'estimate', 'prices'], true) ? ' aria-current="page"' : '' ?>>Services</a>
                    <button type="button" class="kit-nav__sub-toggle" aria-expanded="false" aria-controls="kit-sub-services">
                        <svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg><span class="kit-sr-only">Services menu</span>
                    </button>
                    <?php psp_mega_menu('kit-sub-services', 'Our services', [
                        ['web', 'Websites', '/websites', '250 example sites across 25 kinds of business'],
                        ['code', 'Software', '/software', 'Add-ons built around the way you work'],
                        ['dash', 'Dashboards', '/dashboards', 'One login for everything you run'],
                        ['pack', 'The Package', '/package', 'All three, planned and built as one'],
                    ], 'Free tools', [
                        ['calc', 'Savings calculator', '/savings', 'See what your subscriptions cost each year'],
                        ['coin', 'Token estimator', '/estimate', 'A rough token count for your project'],
                        ['tag', 'Prices', '/prices', 'Every price, in tokens'],
                    ], 'Want to see your own business on one of our designs? <a href="/build-your-own">Try Build your own</a>'); ?>
                </li>
                <li class="kit-nav__item"><a href="/how-it-works"<?= in_array($current, ['how-it-works', 'faq'], true) ? ' aria-current="page"' : '' ?>>How it works</a>
                    <button type="button" class="kit-nav__sub-toggle" aria-expanded="false" aria-controls="kit-sub-how">
                        <svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg><span class="kit-sr-only">How it works menu</span>
                    </button>
                    <?php psp_mega_menu('kit-sub-how', 'How we work', [
                        ['steps', 'The five steps', '/how-it-works', 'From a free consultation to work beginning'],
                        ['faq', 'Questions and answers', '/faq', 'Tokens, prices, ownership, hosting and support'],
                    ]); ?>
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
