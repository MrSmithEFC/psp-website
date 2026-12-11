<?php
/**
 * "Find your business" search on the Websites page.
 * The same matching runs in the browser (assets/js/site.js, as you type) and here
 * (when JavaScript is off and the form is sent), so both give the same answers.
 */

/** Lower case, accents off, "&" -> "and", only letters/numbers, simple plurals off. */
function biz_norm(string $s): string
{
    $s = mb_strtolower($s, 'UTF-8');
    $s = strtr($s, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'á' => 'a', 'à' => 'a', 'ç' => 'c', 'ö' => 'o', 'ü' => 'u', '&' => ' and ', '\'' => '']);
    $s = trim(preg_replace('/[^a-z0-9]+/', ' ', $s));
    $words = array_map(fn($w) => (strlen($w) > 3 && substr($w, -1) === 's' && substr($w, -2) !== 'ss') ? substr($w, 0, -1) : $w, explode(' ', $s));
    return implode(' ', $words);
}

/** How close two short strings are, 0..1 (1 = the same). */
function biz_sim(string $a, string $b): float
{
    $max = max(strlen($a), strlen($b));
    return $max ? 1 - levenshtein($a, $b) / $max : 0;
}

/** Score one typed phrase against one keyword: 100 exact ... ~40 near spelling, 0 no match. */
function biz_score(string $q, string $kw): float
{
    if ($q === $kw) return 100;
    $kwWords = explode(' ', $kw);
    if (in_array($q, $kwWords, true)) return 92;
    if (str_starts_with($kw, $q) && strlen($q) >= 2) return 85;
    foreach ($kwWords as $w) { if (strlen($q) >= 3 && str_starts_with($w, $q)) return 80; }
    if (preg_match('/(^| )' . preg_quote($kw, '/') . '( |$)/', $q)) return 60 + 30 * strlen($kw) / strlen($q);
    $best = biz_sim($q, $kw);
    foreach ($kwWords as $w) { $best = max($best, biz_sim($q, $w)); }
    foreach (explode(' ', $q) as $qw) { if (strlen($qw) >= 3) { foreach ($kwWords as $w) { $best = max($best, biz_sim($qw, $w) - .05); } } }
    return $best >= .7 ? 30 + $best * 30 : 0;
}

/**
 * Best categories for what someone typed: [['index' => 0-24, 'score' => n], ...] best first, at most $limit.
 * A score of 70 or more is a real match; lower scores are "nearest matches".
 */
function business_matches(string $typed, int $limit = 3): array
{
    $q = biz_norm($typed);
    if (strlen($q) < 2) return [];
    $titles = require __DIR__ . '/examples.php';
    $out = [];
    foreach (require __DIR__ . '/business-keywords.php' as $i => $words) {
        $words[] = $titles[$i][0];
        $best = 0;
        foreach ($words as $kw) { $best = max($best, biz_score($q, biz_norm($kw))); if ($best >= 100) break; }
        if ($best > 0) $out[] = ['index' => $i, 'score' => $best];
    }
    usort($out, fn($a, $b) => $b['score'] <=> $a['score'] ?: $a['index'] <=> $b['index']);
    return array_slice($out, 0, $limit);
}
