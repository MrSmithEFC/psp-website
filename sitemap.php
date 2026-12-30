<?php
// Served as /sitemap.xml: every public page, with the date it last changed.
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/parts.php';
require_once __DIR__ . '/includes/seo.php';
header('Content-Type: application/xml; charset=utf-8');
$url = rtrim($config['site_url'], '/');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach (psp_pages() as $path => $info) {
    $file = __DIR__ . ($path === '/' ? '/index.php' : $path . '.php');
    if (!is_file($file)) continue;
    $prio = $path === '/' ? '1.0' : (in_array($path, ['/privacy', '/terms'], true) ? '0.3' : '0.8');
    echo '  <url><loc>' . e($url . $path) . '</loc><lastmod>' . date('Y-m-d', filemtime($file)) . '</lastmod><priority>' . $prio . "</priority></url>\n";
}
// Professions with an example website of their own (includes/professions.php)
require_once __DIR__ . '/includes/professions.php';
foreach (psp_professions() as $p) {
    if (psp_profession_made($p)) echo '  <url><loc>' . e($url . '/websites-for/' . $p['s']) . '</loc><lastmod>' . date('Y-m-d', filemtime(__DIR__ . '/includes/professions.json')) . "</lastmod><priority>0.6</priority></url>\n";
}
echo "</urlset>\n";
