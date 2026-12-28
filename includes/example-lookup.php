<?php
/**
 * Works out which example website a visitor came from.
 * Example sites link to /contact.php?example=NN-TT (category NN 01-25, template TT 01-10, or an extra
 * one made for a single job, such as 11-11 for golf professionals, once its folder is on this server).
 * The template name is read from the example's folder on this server
 * (examples/<nn-category-slug>/<nn-tt-name-slug>/), so new examples need no changes here.
 * Returns null for anything that is not a known example code.
 */
function example_lookup(string $code): ?array
{
    if (!preg_match('/^(\d{2})-(\d{2})$/', $code, $m)) return null;
    $cat = (int)$m[1]; $tpl = (int)$m[2];
    if ($cat < 1 || $cat > 25 || $tpl < 1) return null;

    $categories = require __DIR__ . '/examples.php';
    $slugs = require __DIR__ . '/example-links.php';
    $catName = $categories[$cat - 1][0] ?? null;
    $catSlug = $slugs[$cat - 1] ?? null;
    if (!$catName || !$catSlug) return null;

    $name = 'Example ' . $code;
    $url = null;
    $root = dirname(__DIR__) . '/examples/' . $catSlug;
    if (is_dir($root)) {
        $url = '/examples/' . $catSlug . '/';
        foreach (glob($root . '/' . $code . '-*', GLOB_ONLYDIR) ?: [] as $dir) {
            $folder = basename($dir);
            $name = ucwords(str_replace('-', ' ', substr($folder, strlen($code) + 1)));
            $url = '/examples/' . $catSlug . '/' . rawurlencode($folder) . '/';
            break;
        }
    }
    if ($tpl > 10 && $name === 'Example ' . $code) return null;   // an extra example that isn't here (yet)
    return ['code' => $code, 'category' => $catName, 'name' => $name, 'url' => $url,
            'label' => $catName . ' - ' . $name . ' (example ' . $code . ')'];
}

/**
 * "Show this design as..." (Mr Smith 2026-12-21): any example can be shown with another trade's words and photos,
 * so a salon owner can like a plumber's design. Links from the examples then carry &as=NN (category 01-25) or, since
 * 22 Dec, &as=NN-job for one job on the "What do you do?" list (02-roofer).
 * Returns ['code' => '02-roofer', 'cat' => '02', 'job' => 'Roofer' or '', 'name' => 'Roofer'] or null.
 */
function example_shown_as(string $code): ?array
{
    if (!preg_match('/^(0[1-9]|1\d|2[0-5])(?:-([a-z0-9-]{2,60}))?$/', $code, $m)) return null;
    $category = (require __DIR__ . '/examples.php')[(int)$m[1] - 1][0] ?? null;
    if (!$category) return null;
    if (($m[2] ?? '') !== '') {
        require_once __DIR__ . '/job-types.php';
        foreach (psp_job_types()['list'] as $j) {
            if ($j['c'] === $m[1] && example_job_slug($j['n']) === $m[2]) return ['code' => $code, 'cat' => $m[1], 'job' => $j['n'], 'name' => $j['n']];
        }
    }
    return ['code' => $m[1], 'cat' => $m[1], 'job' => '', 'name' => $category];
}

/**
 * Extra examples made for one job, shown as a direct link in "Find your business" when its words are typed
 * (28 Dec 2026: golf professionals). Only those already uploaded: [['w' => word, 't' => link text, 'u' => address], ...].
 */
function example_specials(): array
{
    $out = [];
    foreach ([['11-11', 'golf', 'See the golf professional example website']] as [$code, $word, $text]) {
        if ($x = example_lookup($code)) $out[] = ['w' => $word, 't' => $text, 'u' => $x['url']];
    }
    return $out;
}

/** "Electrical testing (EICR)" becomes electrical-testing-eicr. The same rule is in the examples' make_jobs.py. */
function example_job_slug(string $name): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-');
}

/** The example's label, saying which business it was shown as when that isn't its own category. */
function example_label_as(array $example, ?array $as): string
{
    return $example['label'] . ($as && $as['code'] !== substr($example['code'], 0, 2) ? ', shown as ' . $as['name'] : '');
}
