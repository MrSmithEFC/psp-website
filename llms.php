<?php
// Served as /llms.txt: a plain summary of the business for AI tools (GEO).
// Built from config.php and the FAQ, so it stays in step with the site.
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/price-list.php';
$config['token_packs'] = psp_token_packs($config['token_packs']);
require_once __DIR__ . '/includes/parts.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/professions.php';
header('Content-Type: text/plain; charset=utf-8');
if (!psp_is_live($config)) header('X-Robots-Tag: noindex, nofollow');
$url = rtrim($config['site_url'], '/');
$faq = require __DIR__ . '/includes/faq-data.php';
$plain = fn(string $s) => html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8');

echo "# {$config['site_name']}\n\n";
echo "> {$config['site_name']} ({$config['short_name']}) is a UK business led by {$config['founder']}, a business systems architect. Working from how a small or growing business already runs, we build its website, software and dashboard around it, as one joined-up system, instead of a pile of separate subscriptions. Work is paid for in time tokens (1 token = 30 minutes of work).\n\n";
echo "## Key facts\n\n";
echo "- Based in the UK; works with businesses across the {$config['area_served']} by phone and video call\n";
echo "- Services: websites, custom software, business dashboards, or all three planned together (The Package)\n";
echo "- Example websites to look at: " . psp_example_count() . ", for hundreds of jobs, trades and professions\n";
echo "- First consultation: free, by phone or video call, no obligation\n";
echo "- How it works: get in touch, free consultation, written plan costed in tokens, buy tokens, work begins\n";
echo "- Token packs: " . implode('; ', array_map(fn($p) => $p['tokens'] . ' for ' . $p['price'], $config['token_packs'])) . " (not VAT registered)\n";
echo "- Clients see every token used and get a summary email on the evening of any day tokens are used\n";
echo "- Clients own their words, photos, logo and customer records, and the pages made only for them\n";
echo "- Dashboards and add-ons are made and hosted by {$config['short_name']}: bought once and the client's to use with no end date and no monthly software subscription, for as long as the hosting is paid for\n";
echo "- Websites and dashboards are hosted on UK servers\n";
echo "- Contact: {$config['email']}" . (!empty($config['phone_in_schema']) ? ", {$config['phone_display']}" : '') . "\n\n";
echo "## Pages\n\n";
foreach (psp_pages() as $path => [$name, $what]) echo "- [$name]($url$path): $what\n";
echo "\n## Questions and answers\n";
foreach ($faq as $group => $items) {
    echo "\n### $group\n\n";
    foreach ($items as [$q, $a]) echo "**$q** " . $plain($a) . "\n\n";
}
