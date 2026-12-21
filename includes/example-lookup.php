<?php
/**
 * Works out which example website a visitor came from.
 * Example sites link to /contact.php?example=NN-TT (category NN 01-25, template TT 01-10).
 * The template name is read from the example's folder on this server
 * (examples/<nn-category-slug>/<nn-tt-name-slug>/), so new examples need no changes here.
 * Returns null for anything that is not a known example code.
 */
function example_lookup(string $code): ?array
{
    if (!preg_match('/^(\d{2})-(\d{2})$/', $code, $m)) return null;
    $cat = (int)$m[1]; $tpl = (int)$m[2];
    if ($cat < 1 || $cat > 25 || $tpl < 1 || $tpl > 10) return null;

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
    return ['code' => $code, 'category' => $catName, 'name' => $name, 'url' => $url,
            'label' => $catName . ' - ' . $name . ' (example ' . $code . ')'];
}

/**
 * "Show this design as..." (Mr Smith 2026-12-21): any example can be shown with another trade's words and photos,
 * so a salon owner can like a plumber's design. Links from the examples then carry &as=NN (category 01-25).
 * Returns ['code' => '04', 'name' => 'Hair and beauty...'] or null for anything that isn't a category.
 */
function example_shown_as(string $code): ?array
{
    if (!preg_match('/^(0[1-9]|1\d|2[0-5])$/', $code)) return null;
    $name = (require __DIR__ . '/examples.php')[(int)$code - 1][0] ?? null;
    return $name ? ['code' => $code, 'name' => $name] : null;
}

/** The example's label, saying which business it was shown as when that isn't its own category. */
function example_label_as(array $example, ?array $as): string
{
    return $example['label'] . ($as && $as['code'] !== substr($example['code'], 0, 2) ? ', shown as ' . $as['name'] : '');
}
