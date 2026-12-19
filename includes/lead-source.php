<?php
/**
 * Where an enquiry first came from ("first touch").
 * site.js notes the visitor's first landing page for this visit (ad tags such as
 * ?utm_source=linkedin, the site they came from, and whether an ad click ID was present)
 * in sessionStorage, and copies it into the hidden ft_* fields of any form that calls
 * lead_source_fields(). Nothing is kept once the tab is closed.
 *
 * Field names match the dashboard leads API (source, medium, campaign, term, content,
 * referrer, landing_page, first_seen_at, ad_click, heard_about, channel).
 */

const LEAD_SOURCE_FIELDS = ['source', 'medium', 'campaign', 'term', 'content', 'referrer', 'landing_page', 'first_seen_at', 'ad_click'];

/** Hidden fields for a form; site.js fills them in. */
function lead_source_fields(): void {
    echo '<div class="psp-ft" data-psp-ft hidden>';
    foreach (LEAD_SOURCE_FIELDS as $f) echo '<input type="hidden" name="ft_' . $f . '" value="">';
    echo '</div>';
}

/** Read and tidy the posted fields (plus the "How did you hear about us?" answer). */
function lead_source_from_post(array $heardOptions): array {
    $clean = function ($v, int $max): string {
        $v = trim(str_replace(["\r", "\n", "\t"], ' ', (string)$v));
        return mb_substr($v, 0, $max);
    };
    $out = [];
    foreach (LEAD_SOURCE_FIELDS as $f) {
        $out[$f] = $clean($_POST['ft_' . $f] ?? '', $f === 'referrer' || $f === 'landing_page' ? 300 : 120);
    }
    $out['source'] = strtolower($out['source']);
    $out['medium'] = strtolower($out['medium']);
    if (!preg_match('/^(google|microsoft|meta|linkedin|tiktok)?$/', $out['ad_click'])) $out['ad_click'] = '';
    if ($out['referrer'] !== '' && !preg_match('#^https?://#i', $out['referrer'])) $out['referrer'] = '';
    $heard = (string)($_POST['heard_about'] ?? '');
    $out['heard_about'] = in_array($heard, $heardOptions, true) ? $heard : '';
    $out['channel'] = lead_channel($out);
    return $out;
}

/** One plain label for reports, e.g. "LinkedIn (ad)", "Google (search)", "Direct". */
function lead_channel(array $s): string {
    $names = ['linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'fb' => 'Facebook',
        'meta' => 'Facebook', 'google' => 'Google', 'bing' => 'Bing', 'microsoft' => 'Bing', 'tiktok' => 'TikTok',
        'x' => 'X (Twitter)', 'twitter' => 'X (Twitter)', 'youtube' => 'YouTube', 'pinterest' => 'Pinterest',
        'newsletter' => 'Email', 'email' => 'Email', 'yell' => 'Yell', 'nextdoor' => 'Nextdoor'];
    $paid = preg_match('/^(cpc|ppc|paid|paid[_ -]?social|ad|ads|display|sponsored)$/', $s['medium']) || $s['ad_click'] !== '';

    if ($s['source'] !== '') {
        $name = $names[$s['source']] ?? ucfirst($s['source']);
        if ($s['medium'] === 'email') return $name === 'Email' ? 'Email' : "$name (email)";
        return $name . ($paid ? ' (ad)' : '');
    }
    if ($s['ad_click'] !== '') {
        return ['google' => 'Google', 'microsoft' => 'Bing', 'meta' => 'Facebook', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok'][$s['ad_click']] . ' (ad)';
    }
    if ($s['referrer'] !== '') {
        $host = strtolower((string)parse_url($s['referrer'], PHP_URL_HOST));
        $host = preg_replace('/^(www|m|l|lm|mobile)\./', '', $host);
        $map = ['google.' => 'Google (search)', 'bing.com' => 'Bing (search)', 'duckduckgo.com' => 'DuckDuckGo (search)',
            'yahoo.' => 'Yahoo (search)', 'ecosia.org' => 'Ecosia (search)', 'linkedin.com' => 'LinkedIn', 'lnkd.in' => 'LinkedIn',
            'instagram.com' => 'Instagram', 'facebook.com' => 'Facebook', 'fb.com' => 'Facebook', 't.co' => 'X (Twitter)',
            'x.com' => 'X (Twitter)', 'twitter.com' => 'X (Twitter)', 'youtube.com' => 'YouTube', 'tiktok.com' => 'TikTok',
            'pinterest.' => 'Pinterest', 'chatgpt.com' => 'ChatGPT', 'claude.ai' => 'Claude', 'perplexity.ai' => 'Perplexity'];
        foreach ($map as $needle => $label) {
            if (str_starts_with($host, $needle) || str_contains($host, '.' . $needle) || $host === rtrim($needle, '.')) return $label;
        }
        return 'Website: ' . $host;
    }
    if ($s['first_seen_at'] !== '') return 'Direct (typed in or bookmark)';
    return 'Not known';
}

/** Rows for the enquiry email. */
function lead_source_rows(array $s): array {
    $rows = ['Came from' => $s['channel']];
    if ($s['heard_about'] !== '') $rows['They said they heard via'] = $s['heard_about'];
    if ($s['campaign'] !== '') $rows['Campaign'] = $s['campaign'];
    $tags = array_filter(['source' => $s['source'], 'medium' => $s['medium'], 'term' => $s['term'], 'content' => $s['content']]);
    if ($tags) $rows['Ad tags'] = implode(', ', array_map(fn($k, $v) => "$k=$v", array_keys($tags), $tags));
    if ($s['referrer'] !== '') $rows['Referring page'] = $s['referrer'];
    if ($s['landing_page'] !== '') $rows['First page seen'] = $s['landing_page'];
    if ($s['first_seen_at'] !== '') {
        try {
            $d = (new DateTime($s['first_seen_at']))->setTimezone(new DateTimeZone('Europe/London'));
            $rows['First visit'] = $d->format('j M Y, H:i');
        } catch (Exception $e) { /* leave it out */ }
    }
    return $rows;
}
