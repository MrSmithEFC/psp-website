<?php
// Every profession, for the search boxes (includes/professions.php): name, other words, category, page address and
// the line shown under it. JSON, not a page.
require_once __DIR__ . '/includes/professions.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=3600');
header('X-Robots-Tag: noindex');
$list = [];
foreach (psp_professions() as $p) $list[] = ['n' => $p['n'], 'w' => $p['w'], 'c' => $p['c'], 's' => $p['s'], 'l' => psp_profession_line($p)];
echo json_encode(['kind' => 'job-types', 'list' => $list], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
