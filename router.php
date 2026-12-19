<?php
// Local preview only (php -S localhost:8000 router.php). Mimics the .htaccess rules.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (preg_match('#^/(includes|private-data|\.git)(/|$)#', $path)) { http_response_code(403); exit('Forbidden'); }
$map = ['/robots.txt' => 'robots.php', '/sitemap.xml' => 'sitemap.php', '/llms.txt' => 'llms.php'];
if (isset($map[$path])) { require __DIR__ . '/' . $map[$path]; return true; }
if ($path !== '/' && is_file(__DIR__ . $path)) return false;
$name = trim($path, '/');
if ($name === '') { require __DIR__ . '/index.php'; return true; }
if (preg_match('/^[a-z0-9-]+$/', $name) && is_file(__DIR__ . "/$name.php")) { require __DIR__ . "/$name.php"; return true; }
require __DIR__ . '/404.php';
