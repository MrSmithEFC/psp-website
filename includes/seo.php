<?php
// Search engines and AI tools (SEO and GEO). Everything here is built from config.php,
// so changing the business details there changes them here too.

/** True only on the real address. The preview site is kept out of search results. */
function psp_is_live(array $config): bool {
    $host = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    return in_array($host, $config['live_hosts'], true);
}

/** This page's clean address, e.g. "/about" (home is "/"). */
function psp_path(): string {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = preg_replace('#\.php$#', '', $path);
    $path = rtrim($path, '/');
    return ($path === '' || $path === '/index') ? '/' : $path;
}

/** The pages listed in sitemap.xml and llms.txt: [path => [name, what it is]]. */
function psp_pages(): array {
    return [
        '/'               => ['Home', 'What we do, in short'],
        '/websites'       => ['Websites', 'Websites built around your business, with example websites for hundreds of jobs, trades and professions'],
        '/software'       => ['Software', 'Software shaped around the way you work'],
        '/dashboards'     => ['Dashboards', 'One dashboard for everything you run, replacing separate subscriptions'],
        '/package'        => ['The Package', 'Website, software and dashboard planned and built as one system'],
        '/savings'        => ['Savings calculator', 'See what your separate subscriptions cost you each year'],
        '/estimate'       => ['Token estimator', 'A rough guide to how many tokens a project might need'],
        '/prices'         => ['Prices', 'What websites, software, dashboards, add-ons and hosting cost in tokens'],
        '/how-it-works'   => ['How it works', 'Five steps from a free consultation to work beginning, and how tokens work'],
        '/faq'            => ['Questions and answers', 'Tokens, prices, ownership, hosting and support'],
        '/about'          => ['About', 'Paul Smith, business systems architect, and how we work'],
        '/build-your-own' => ['Build your own', 'Pick an example website and see your business in it'],
        '/contact'        => ['Contact', 'Book a free consultation by phone or video call'],
        '/privacy'        => ['Privacy notice', 'How we use your information'],
        '/terms'          => ['Terms', 'Consultations, plans, tokens and ownership'],
    ];
}

/** The business, as search engines and AI tools read it (schema.org). */
function psp_org_schema(array $config): array {
    $url = rtrim($config['site_url'], '/');
    $offers = array_map(fn($p) => [
        '@type' => 'Offer',
        'name' => $p['tokens'] . ' token' . ($p['tokens'] > 1 ? 's' : '') . ' (' . ($p['tokens'] * 30 >= 60 ? ($p['tokens'] / 2) . ' hours' : '30 minutes') . ' of work)',
        'price' => (string)(float)preg_replace('/[^\d.]/', '', $p['price']),
        'priceCurrency' => 'GBP',
    ], $config['token_packs']);
    $org = [
        '@type' => ['Organization', 'ProfessionalService'],
        '@id' => $url . '/#business',
        'name' => $config['site_name'],
        'alternateName' => $config['short_name'],
        'url' => $url . '/',
        'logo' => $url . '/assets/img/logo.png',
        'image' => $url . '/assets/img/og.jpg',
        'description' => 'You know your business. We build the website, software and dashboard around it, as one joined-up system. Work is paid for in simple time tokens.',
        'slogan' => 'Websites, software and dashboards, built around your business',
        'email' => $config['email'],
        'founder' => ['@type' => 'Person', 'name' => $config['founder'], 'jobTitle' => $config['founder_role']],
        'areaServed' => ['@type' => 'Country', 'name' => $config['area_served']],
        'knowsAbout' => ['Website design', 'Custom business software', 'Business dashboards', 'Business systems design', 'Replacing software subscriptions', 'Small business marketing'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Websites, software and dashboards',
            'itemListElement' => [
                ['@type' => 'OfferCatalog', 'name' => 'Services', 'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Websites', 'url' => $url . '/websites']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Software', 'url' => $url . '/software']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Dashboards', 'url' => $url . '/dashboards']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Free consultation by phone or video call', 'url' => $url . '/contact'], 'price' => '0', 'priceCurrency' => 'GBP'],
                ]],
                ['@type' => 'OfferCatalog', 'name' => 'Token packs (1 token = 30 minutes of work)', 'itemListElement' => $offers],
            ],
        ],
    ];
    if (!empty($config['phone_in_schema'])) $org['telephone'] = $config['phone_link'];
    return $org;
}

/** The browser-tab / search-result title: leads with PSP, keeps the full name (Mr Smith 17 Dec 2026).
 *  Home: "PSP | Paul Smith Publications: Websites, software and dashboards"; other pages: "Prices | PSP | Paul Smith Publications". */
function psp_page_title(array $page, array $config): string {
    $brand = $config['brand_title'] ?? $config['site_name'];
    return psp_path() === '/' ? $brand . ': ' . $page['title'] : $page['title'] . ' | ' . $brand;
}

/** Everything that goes in <head> for search engines, social sharing and AI tools. */
function seo_head(array $page, array $config): void {
    $url = rtrim($config['site_url'], '/');
    $path = psp_path();
    $canonical = $url . ($path === '/' ? '/' : $path);
    $title = psp_page_title($page, $config);
    $image = $url . '/assets/img/' . ($page['og_image'] ?? 'og.jpg');
    $live = psp_is_live($config) && empty($page['noindex']);
    if (!$live && !headers_sent()) header('X-Robots-Tag: noindex, nofollow');

    $graph = [
        psp_org_schema($config),
        ['@type' => 'WebSite', '@id' => $url . '/#website', 'url' => $url . '/', 'name' => $config['short_name'], 'alternateName' => [$config['brand_title'] ?? $config['site_name'], $config['site_name']], 'inLanguage' => 'en-GB', 'publisher' => ['@id' => $url . '/#business']],
        ['@type' => $page['schema_type'] ?? 'WebPage', '@id' => $canonical . '#page', 'url' => $canonical, 'name' => $title, 'description' => $page['description'], 'inLanguage' => 'en-GB', 'isPartOf' => ['@id' => $url . '/#website'], 'about' => ['@id' => $url . '/#business']],
    ];
    if (!empty($page['main_entity'])) $graph[2]['mainEntity'] = $page['main_entity'];
    if ($path !== '/') {
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $url . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $page['title'], 'item' => $canonical],
        ]];
    }
    foreach ($page['schema'] ?? [] as $extra) $graph[] = $extra;
    $json = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    ?>
    <meta name="robots" content="<?= $live ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($config['brand_title'] ?? $config['site_name']) ?>">
    <meta property="og:locale" content="en_GB">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($page['description']) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($image) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#24344F">
    <link rel="alternate" type="text/plain" title="About this business, for AI tools" href="/llms.txt">
    <script type="application/ld+json"><?= $json ?></script>
<?php }
