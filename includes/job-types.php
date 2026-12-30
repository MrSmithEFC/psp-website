<?php
/**
 * "WHAT DO YOU DO?" JOB LIST on the website's forms (Mr Smith 2026-12-16).
 *
 * The visitor starts typing their job ("driv...") and picks it from a list of several hundred (spelling doesn't
 * need to be right). Not on the list? They keep their own words. It's optional, and it's sent to Leads on his
 * dashboard as 'business_job': their own pick beats the taster's guess and the example they liked, and a job
 * that isn't on the list shows on his dashboard as a "new job type" to add with one click.
 *
 * The list lives on his dashboard (Settings > Business categories > Job list). This website reads it from
 * config 'job_types_feed_url' exactly like the price list (includes/price-list.php): a copy is kept for an hour,
 * the last copy is used if the dashboard can't be reached, and includes/job-types-snapshot.json is the copy of
 * last resort. The browser loads the list from /job-list only when someone clicks into the box.
 */

require_once __DIR__ . '/price-list.php';   // psp_price_fetch() (signed, 4 seconds at most), build_data_dir(), build_log()

/** Checks a feed is the right shape; returns ['list' => [...], 'cats' => [...]] or null. */
function psp_job_types_ok($d): ?array {
    if (!is_array($d) || ($d['kind'] ?? '') !== 'job-types' || !is_array($d['list'] ?? null)) return null;
    $list = [];
    foreach ($d['list'] as $j) {
        if (!is_array($j) || !is_string($j['n'] ?? null) || !is_array($j['w'] ?? null) || !preg_match('/^(0[1-9]|1\d|2[0-5])$/', (string)($j['c'] ?? ''))) continue;
        $words = [];
        foreach ($j['w'] as $w) if (is_string($w) && $w !== '') $words[] = substr(preg_replace('/[^a-z0-9]/', '', $w), 0, 80);
        $list[] = ['n' => mb_substr($j['n'], 0, 120), 'w' => array_values(array_filter($words)), 'c' => $j['c']];
    }
    $cats = [];
    foreach ((array)($d['cats'] ?? []) as $k => $v) if (is_string($v)) $cats[sprintf('%02d', (int)$k)] = mb_substr($v, 0, 120);
    return count($list) >= 10 ? ['kind' => 'job-types', 'list' => $list, 'cats' => $cats] : null;
}

/** This website's own copy of the shared profession list (includes/professions.json, see includes/professions.php). */
function psp_profession_map(): array {
    static $map = null;
    if ($map === null) $map = json_decode((string)@file_get_contents(__DIR__ . '/professions.json'), true) ?: [];
    return $map;
}

/**
 * Puts the shared professions together with the dashboard's list, which may not have the newest ones yet. For a profession
 * on both, the shared words come first and the dashboard's own extra words are kept, unless they now belong to another job.
 * Each job gets 'p': its words as people type them ("dog groomer"), for the search (assets/js/jobmatch.js).
 */
function psp_job_extras(array $d): array {
    $key = fn(string $w) => preg_replace('/[^a-z0-9]/', '', mb_strtolower($w));
    $map = psp_profession_map();
    $owner = [];
    foreach ($map as $m) foreach (array_merge([$m['n']], $m['w']) as $w) $owner[$key($w)][mb_strtolower($m['n'])] = true;
    $list = [];
    foreach ($d['list'] as $j) $list[mb_strtolower($j['n'])] = $j;
    foreach ($map as $m) {
        $k = mb_strtolower($m['n']);
        $extra = array_filter($list[$k]['w'] ?? [], fn($w) => !isset($owner[$w]));
        $list[$k] = ['n' => $m['n'], 'c' => $m['c'], 'w' => array_values(array_unique(array_merge([$key($m['n'])], array_map($key, $m['w']), $extra))), 'p' => array_values(array_merge($m['w'], $extra))];
    }
    foreach ($list as &$j) $j['p'] ??= $j['w'];
    unset($j);
    $d['list'] = array_values($list);
    usort($d['list'], fn($a, $b) => strcasecmp($a['n'], $b['n']));
    return $d;
}

/** The job list (cached for the request). */
function psp_job_types(): array {
    static $out = null;
    if ($out !== null) return $out;
    $config = $GLOBALS['config'] ?? require __DIR__ . '/config.php';
    $url = trim((string)($config['job_types_feed_url'] ?? ''));
    $dir = build_data_dir();
    $file = $dir ? $dir . '/job-types.json' : null;
    $tried = $dir ? $dir . '/job-types-tried.txt' : null;
    $copy = $file && is_file($file) ? psp_job_types_ok(json_decode((string)@file_get_contents($file), true)) : null;
    $age = $copy ? time() - (int)@filemtime($file) : PHP_INT_MAX;
    $lastTry = $tried && is_file($tried) ? (int)@file_get_contents($tried) : 0;
    if ($url !== '' && $age > PSP_PRICE_FRESH && time() - $lastTry > PSP_PRICE_RETRY) {
        if ($tried) @file_put_contents($tried, (string)time(), LOCK_EX);
        $body = psp_price_fetch($url);
        $new = $body !== null ? psp_job_types_ok(json_decode($body, true)) : null;
        if ($new) {
            $copy = $new;
            if ($file) @file_put_contents($file, $body, LOCK_EX);
        } elseif ($body !== null) {
            build_log('Job list: the dashboard\'s answer was not a job list; using the last copy.');
        }
    }
    if (!$copy) {
        $copy = psp_job_types_ok(json_decode((string)@file_get_contents(__DIR__ . '/job-types-snapshot.json'), true)) ?? ['kind' => 'job-types', 'list' => [], 'cats' => []];
    }
    return $out = psp_job_extras($copy);
}

/** Their words from the form, tidied (empty when nothing was typed). */
function psp_job_clean(string $s): string {
    return mb_substr(trim(preg_replace('/\s+/', ' ', $s)), 0, 120);
}

/** The optional "What do you do?" box. site.js turns it into a search list. */
function psp_job_field(string $value, string $id = 'business_job'): void { ?>
                    <div class="kit-field psp-jobpick">
                        <label class="kit-field__label" for="<?= e($id) ?>">What do you do?</label>
                        <input class="kit-input" id="<?= e($id) ?>" name="business_job" maxlength="120" autocomplete="off" data-jobpick="/job-list"
                               placeholder="Start typing, e.g. driving instructor, dog groomer, plumber" value="<?= e($value) ?>" aria-describedby="<?= e($id) ?>-help">
                        <p class="kit-field__hint psp-jobpick__help" id="<?= e($id) ?>-help">Pick your job from the list, or just type it in your own words. Spelling doesn't need to be perfect.</p>
                    </div>
<?php }
