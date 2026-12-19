<?php
// The "What do you do?" job list for the forms' search box (includes/job-types.php). JSON, not a page.
require_once __DIR__ . '/includes/job-types.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=3600');
header('X-Robots-Tag: noindex');
echo json_encode(psp_job_types(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
