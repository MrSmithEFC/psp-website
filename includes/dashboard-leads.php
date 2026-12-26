<?php
/**
 * Sends each website lead (contact form and "Build your own") to Mr Smith's PSP dashboard, so it lands
 * in Leads by itself. The enquiry email to enquiries@ still goes exactly as before; this is extra.
 *
 * Private settings (in HOME/psp-website-secrets.php, never in Git, never uploaded):
 *   'dashboard_leads_url' => 'https://<his dashboard address>/api/leads',
 *   'dashboard_leads_key' => '<the same long key as leads_api_key in the dashboard's app/config/secrets.php>',
 * Without them nothing is sent and nothing breaks (the lead still arrives by email).
 *
 * How it's sent: JSON, signed. Headers X-PSP-Time (unix seconds) and X-PSP-Signature = hex
 * HMAC-SHA256 of "<time>.<body>" with the shared key. The dashboard refuses anything unsigned,
 * older than 5 minutes or sent twice, and never saves the same lead "id" twice.
 *
 * Never lost: every lead is first written to a private queue folder (HOME/psp-website-data/lead-queue),
 * then sent. If the dashboard can't be reached, it stays there and is tried again on the next lead
 * and at most every 10 minutes when someone visits the site (after their page has been sent), with
 * longer gaps after each failed try. After 30 days of failing it moves to lead-queue/failed.
 */

require_once __DIR__ . '/build-preview.php';   // build_secrets(), build_data_dir(), build_log()

function dashboard_leads_settings(): ?array
{
    $s = build_secrets();
    $url = trim((string)($s['dashboard_leads_url'] ?? ''));
    $key = trim((string)($s['dashboard_leads_key'] ?? ''));
    if ($url === '' || strlen($key) < 24 || !preg_match('#^https://#i', $url) && !preg_match('#^http://(localhost|127\.0\.0\.1)(:\d+)?/#i', $url)) {
        return null;
    }
    return ['url' => $url, 'key' => $key];
}

function dashboard_leads_dir(): ?string
{
    $base = build_data_dir();
    if (!$base) return null;
    $d = $base . '/lead-queue';
    if (!@is_dir($d)) @mkdir($d, 0700, true);
    return @is_dir($d) && @is_writable($d) ? $d : null;
}

/** A new id for a lead, sent with it so a resend is never saved twice. */
function dashboard_lead_id(): string
{
    return 'psp-' . date('Ymd-His') . '-' . bin2hex(random_bytes(6));
}

/**
 * Queue a lead and try to send it (and anything older still waiting). Never throws: a problem here
 * must never stop the visitor's form from working. Returns the lead's id.
 */
function dashboard_lead_queue(array $lead): string
{
    $lead['id'] = $lead['id'] ?? dashboard_lead_id();
    $lead['sent_at'] = $lead['sent_at'] ?? gmdate('c');
    try {
        if (!dashboard_leads_settings()) return $lead['id'];   // not connected yet: nothing to do
        $dir = dashboard_leads_dir();
        if (!$dir) {
            dashboard_lead_send($lead);   // no folder to keep it in: one straight try
            return $lead['id'];
        }
        $file = $dir . '/' . gmdate('Ymd-His') . '-' . preg_replace('/[^A-Za-z0-9-]/', '', $lead['id']) . '.json';
        @file_put_contents($file, json_encode(['tries' => 0, 'next' => 0, 'lead' => $lead], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        @chmod($file, 0600);
        dashboard_leads_flush(5);
    } catch (Throwable $t) {
        build_log('Dashboard lead not sent: ' . $t->getMessage());
    }
    return $lead['id'];
}

/**
 * Send one message. Returns 'sent' (done, or the dashboard already has it), 'retry' (try again later)
 * or 'give_up' (the dashboard said the lead itself is wrong, so trying again won't help).
 */
function dashboard_lead_send(array $payload): string
{
    $cfg = dashboard_leads_settings();
    if (!$cfg || !function_exists('curl_init')) return 'retry';
    $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $time = (string)time();
    $sig = hash_hmac('sha256', $time . '.' . $body, $cfg['key']);
    $ch = curl_init($cfg['url']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => $body, CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 10, CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json', 'X-PSP-Time: ' . $time, 'X-PSP-Signature: ' . $sig],
        CURLOPT_USERAGENT => 'PSP-website-leads/1',
    ]);
    $res = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($code === 200) return 'sent';
    if ($code === 422 || $code === 400) {
        build_log('Dashboard refused a lead (' . $code . '): ' . mb_substr((string)$res, 0, 200));
        return 'give_up';
    }
    build_log('Dashboard lead inbox not reached (' . ($code ?: 'no answer') . ($err !== '' ? ', ' . $err : '') . '): will try again');
    return 'retry';
}

/**
 * Send what's waiting, oldest first, at most $max at a time. One sender at a time (a lock file).
 * Gaps after failures: 2 min, 10 min, 30 min, 1 h, then every 3 h, for up to 30 days ($now = try them all now).
 */
function dashboard_leads_flush(int $max = 5, bool $now = false): int
{
    $dir = dashboard_leads_dir();
    if (!$dir || !dashboard_leads_settings()) return 0;
    $lock = @fopen($dir . '/.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) return 0;
    @touch($dir . '/.last-try');
    $sent = 0;
    $files = glob($dir . '/*.json') ?: [];
    sort($files);
    $gaps = [120, 600, 1800, 3600];
    foreach ($files as $f) {
        if ($max-- <= 0) break;
        $item = json_decode((string)@file_get_contents($f), true);
        if (!is_array($item) || !isset($item['lead'])) { @unlink($f); continue; }
        if (!$now && (int)($item['next'] ?? 0) > time()) continue;
        $r = dashboard_lead_send($item['lead']);
        if ($r === 'sent') {
            @unlink($f);
            $sent++;
            continue;
        }
        $tries = (int)($item['tries'] ?? 0) + 1;
        $age = time() - (int)(strtotime((string)($item['lead']['sent_at'] ?? '')) ?: time());
        if ($r === 'give_up' || $age > 30 * 86400) {
            if (!@is_dir($dir . '/failed')) @mkdir($dir . '/failed', 0700);
            @rename($f, $dir . '/failed/' . basename($f));
            build_log('Lead ' . ($item['lead']['id'] ?? '') . ' moved to lead-queue/failed (it is still in the enquiries@ email)');
            continue;
        }
        $item['tries'] = $tries;
        $item['next'] = time() + ($gaps[$tries - 1] ?? 3 * 3600);
        @file_put_contents($f, json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        break;   // the dashboard is not answering: leave the rest for later
    }
    flock($lock, LOCK_UN);
    fclose($lock);
    return $sent;
}

/** How many leads are waiting to be sent (for the check page). */
function dashboard_leads_waiting(): int
{
    $dir = dashboard_leads_dir();
    return $dir ? count(glob($dir . '/*.json') ?: []) : 0;
}

/**
 * Called on ordinary page views: if leads are waiting and nobody tried in the last 10 minutes,
 * try again AFTER the visitor's page has been sent, so they never wait for it.
 */
function dashboard_leads_retry_later(): void
{
    try {
        $base = build_data_dir();
        if (!$base) return;
        $dir = $base . '/lead-queue';
        if (!@is_dir($dir) || !(glob($dir . '/*.json') ?: [])) return;
        if (@filemtime($dir . '/.last-try') > time() - 600) return;
        register_shutdown_function(function () {
            if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
            dashboard_leads_flush(5);
        });
    } catch (Throwable $t) {
        // never let this touch the page
    }
}

/** Every permission tick box of the Build your own form, given or not, with the exact words shown. */
function dashboard_lead_consents(string $wording, bool $given, string $when, string $ip, string $version): array
{
    $out = [];
    foreach (['read_site', 'seo_review', 'use_images'] as $k) {
        $out[] = ['key' => $k, 'given' => $given, 'wording' => $wording, 'given_at' => $given ? $when : null, 'form_version' => $version, 'evidence' => $ip];
    }
    return $out;
}
