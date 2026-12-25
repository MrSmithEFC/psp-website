<?php
/**
 * PSP's ONE MASTER PRICE LIST (Mr Smith 2026-12-14).
 *
 * The prices live in the Price list on Mr Smith's own dashboard (in PSP tokens). This website reads them
 * from config 'price_feed_url' (the dashboard's /prices/feed.json), so a price is never different here and
 * in his quotes. How it stays safe and quick:
 *   - A copy is kept in HOME/psp-website-data/price-list.json and refreshed about once an hour.
 *   - If the dashboard can't be reached, the last copy is used; if there is none, the snapshot shipped
 *     with the website (includes/price-list-snapshot.json) is used. Pages never wait more than 4 seconds.
 *   - When 'dashboard_leads_key' is in psp-website-secrets.php (the same key as the dashboard's
 *     leads_api_key), the feed's signature must match, so nobody else can change the website's prices.
 */

require_once __DIR__ . '/build-preview.php';   // build_secrets(), build_data_dir(), build_log()

const PSP_PRICE_FRESH = 3600;   // seconds a copy is used before asking the dashboard again
const PSP_PRICE_RETRY = 600;    // after a failed ask, wait this long before trying again
// Dashboard sizes replaced by the Core dashboard (20 tokens) plus add-ons, 16 Dec 2026
const PSP_PRICE_RETIRED = ['dashboard-essentials', 'dashboard-growing', 'dashboard-everything', 'addon-journey'];   // Hair Journey = Jodi's own tool, not sold (his decision 19 Dec 2026)

/** Checks a feed is the right shape; returns the items or null. */
function psp_price_items_ok($d): ?array {
    if (!is_array($d) || ($d['unit'] ?? '') !== 'tokens' || !is_array($d['items'] ?? null)) return null;
    $out = [];
    foreach ($d['items'] as $it) {
        if (in_array($it['key'] ?? null, PSP_PRICE_RETIRED, true)) continue;   // old rows the website no longer shows
        if (!is_array($it) || !is_string($it['key'] ?? null) || !is_string($it['name'] ?? null) || !is_int($it['tokens_from'] ?? null)) continue;
        $to = $it['tokens_to'] ?? null;
        $out[] = [
            'key' => substr($it['key'], 0, 40), 'name' => mb_substr($it['name'], 0, 150),
            'category' => mb_substr((string)($it['category'] ?? 'Other'), 0, 60),
            'description' => mb_substr((string)($it['description'] ?? ''), 0, 500),
            'tokens_from' => max(0, $it['tokens_from']), 'tokens_to' => is_int($to) && $to > $it['tokens_from'] ? $to : null,
            'from' => !empty($it['from']),
        ];
    }
    return $out ?: null;
}

/** Asks the dashboard for the list. Returns the raw JSON body, or null (reason logged). */
function psp_price_fetch(string $url): ?string {
    if (!function_exists('curl_init') || !preg_match('#^https?://#', $url)) return null;
    $headers = [];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 4,
        CURLOPT_HTTPHEADER => ['Accept: application/json'], CURLOPT_USERAGENT => 'PSP website price list',
        CURLOPT_HEADERFUNCTION => function ($c, $line) use (&$headers) {
            $p = strpos($line, ':');
            if ($p) $headers[strtolower(trim(substr($line, 0, $p)))] = trim(substr($line, $p + 1));
            return strlen($line);
        },
    ]);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if (!is_string($body) || $code !== 200) {
        build_log('Price list: dashboard did not answer (' . ($err ?: 'HTTP ' . $code) . '); using the last copy.');
        return null;
    }
    $key = trim((string)(build_secrets()['dashboard_leads_key'] ?? ''));
    if ($key !== '') {
        $t = (string)($headers['x-psp-time'] ?? '');
        $sig = strtolower(preg_replace('/^sha256=/i', '', (string)($headers['x-psp-signature'] ?? '')));
        if (!ctype_digit($t) || !hash_equals(hash_hmac('sha256', $t . '.' . $body, $key), $sig)) {
            build_log('Price list: the signature did not match, so it was not used. Check dashboard_leads_key matches the dashboard\'s leads_api_key.');
            return null;
        }
    }
    return $body;
}

/** The master price list items (cached for the request). */
function psp_price_items(): array {
    static $items = null;
    if ($items !== null) return $items;
    $config = $GLOBALS['config'] ?? require __DIR__ . '/config.php';
    $url = trim((string)($config['price_feed_url'] ?? ''));
    $dir = build_data_dir();
    $file = $dir ? $dir . '/price-list.json' : null;
    $tried = $dir ? $dir . '/price-list-tried.txt' : null;
    $copy = $file && is_file($file) ? psp_price_items_ok(json_decode((string)@file_get_contents($file), true)) : null;
    $age = $copy ? time() - (int)@filemtime($file) : PHP_INT_MAX;
    $lastTry = $tried && is_file($tried) ? (int)@file_get_contents($tried) : 0;
    if ($url !== '' && $age > PSP_PRICE_FRESH && time() - $lastTry > PSP_PRICE_RETRY) {
        if ($tried) @file_put_contents($tried, (string)time(), LOCK_EX);
        $body = psp_price_fetch($url);
        $new = $body !== null ? psp_price_items_ok(json_decode($body, true)) : null;
        if ($new) {
            $copy = $new;
            if ($file) @file_put_contents($file, $body, LOCK_EX);
        } elseif ($body !== null) {
            build_log('Price list: the dashboard\'s answer was not a price list; using the last copy.');
        }
    }
    if (!$copy) {
        $copy = psp_price_items_ok(json_decode((string)@file_get_contents(__DIR__ . '/price-list-snapshot.json'), true)) ?? [];
    }
    return $items = $copy;
}

/**
 * The token packs in pounds, as set in the "Token packs" box on Mr Smith's own dashboard (his yes, 25 Dec 2026).
 * They travel in the same feed as the prices. $own = the packs in config.php, used until the feed carries some.
 * This only reads the kept copy, so no page waits for it; /prices and /estimate refresh that copy first.
 */
function psp_token_packs(array $own): array {
    $dir = build_data_dir();
    $d = $dir && is_file($dir . '/price-list.json') ? json_decode((string)@file_get_contents($dir . '/price-list.json'), true) : null;
    $rows = [];
    foreach (is_array($d['packs'] ?? null) ? $d['packs'] : [] as $p) {
        $n = $p['tokens'] ?? null; $price = $p['price'] ?? null;
        if (is_int($n) && $n > 0 && $n <= 10000 && is_numeric($price) && $price > 0 && $price <= 100000) $rows[$n] = (float)$price;
    }
    if (!$rows) return $own;
    ksort($rows);
    $gbp = fn(float $v): string => '£' . number_format($v, floor($v) == $v ? 0 : 2);
    $best = min(array_map(fn($n) => $rows[$n] / $n, array_keys($rows)));
    $out = [];
    foreach ($rows as $n => $price) {
        $each = $price / $n;
        $out[] = ['tokens' => $n, 'price' => $gbp($price),
            'each' => $n === 1 ? null : $gbp(round($each, 2)) . ' each' . (count($rows) > 1 && $each <= $best ? ', best value' : '')];
    }
    return $out;
}

/** One item by its key, or null. */
function psp_price(string $key): ?array {
    foreach (psp_price_items() as $it) {
        if ($it['key'] === $key) return $it;
    }
    return null;
}

/** "8 to 14 tokens", "from 8 tokens", "4 tokens", "1 token". $fromOnly: "from 8 tokens" for a range. */
function psp_price_label(array $it, bool $fromOnly = false): string {
    $n = $it['tokens_from'];
    if ($it['tokens_to'] !== null) {
        return $fromOnly ? 'from ' . $n . ' tokens' : $n . ' to ' . $it['tokens_to'] . ' tokens';
    }
    return ($it['from'] ? 'from ' : '') . $n . ($n === 1 ? ' token' : ' tokens');
}

/** Rough pounds for a token count, from the cheapest and dearest token in config 'token_packs'
 *  (e.g. 8 tokens = "about £200 to £400"). Mr Smith's yes, 17 Dec 2026. */
function psp_pounds(int $tokens, array $packs): string {
    $each = [];
    foreach ($packs as $p) {
        $price = (float)preg_replace('/[^\d.]/', '', $p['price']);
        if ($p['tokens'] > 0 && $price > 0) $each[] = $price / $p['tokens'];
    }
    if (!$each || $tokens < 1) return '';
    $lo = (int)round($tokens * min($each)); $hi = (int)round($tokens * max($each));
    return $lo === $hi ? 'about £' . number_format($lo) : 'about £' . number_format($lo) . ' to £' . number_format($hi);
}

/** Puts the master list's numbers into the estimator (matched by 'key'); unknown keys keep config's figures. */
function psp_price_estimator(array $est): array {
    foreach ($est as $q => $block) {
        foreach ($block['options'] ?? [] as $i => $o) {
            if (!empty($o['key']) && ($it = psp_price($o['key']))) {
                $est[$q]['options'][$i]['tokens'] = [$it['tokens_from'], $it['tokens_to'] ?? $it['tokens_from']];
            }
        }
    }
    return $est;
}

/** Items grouped by category, keeping the dashboard's order. */
function psp_price_groups(): array {
    $out = [];
    foreach (psp_price_items() as $it) {
        $out[$it['category']][] = $it;
    }
    return $out;
}
