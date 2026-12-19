<?php
// Served as /robots.txt. The real site welcomes search engines and AI tools;
// the preview site asks every robot to stay out.
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/parts.php';
require_once __DIR__ . '/includes/seo.php';
header('Content-Type: text/plain; charset=utf-8');
if (!psp_is_live($config)) {
    echo "# Preview site: not for search engines.\nUser-agent: *\nDisallow: /\n";
    exit;
}
$url = rtrim($config['site_url'], '/');
echo "User-agent: *\nAllow: /\nDisallow: /includes/\n\n";
// AI search and answer tools are welcome to read the site (GEO)
foreach (['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Google-Extended', 'Applebot-Extended', 'Bingbot'] as $bot) {
    echo "User-agent: $bot\nAllow: /\n\n";
}
echo "Sitemap: $url/sitemap.xml\n";
