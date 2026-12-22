<?php
// "Build your own": 1) pick an example website, 2) see your dashboard in its colours,
// 3) send us your current website so we can show your own business in the new look.
session_start();
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/example-lookup.php';
require_once __DIR__ . '/includes/build-preview.php';

$categories = require __DIR__ . '/includes/examples.php';

// Quick health check for the instant taster: /build-your-own?check=taster (yes/no answers only, never the key)
if (($_GET['check'] ?? '') === 'taster') {
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: noindex');
    foreach (build_check() as $k => $v) echo "$k: $v\n";
    exit;
}
// Same for the link to the dashboard's Leads: /build-your-own?check=leads (yes/no answers only, never the key).
// Add &send=1 to try sending any waiting leads now.
if (($_GET['check'] ?? '') === 'leads') {
    require_once __DIR__ . '/includes/dashboard-leads.php';
    header('Content-Type: text/plain; charset=UTF-8');
    header('X-Robots-Tag: noindex');
    $s = build_secrets();
    $sentNow = ($_GET['send'] ?? '') === '1' ? dashboard_leads_flush(20, true) : null;
    echo 'Dashboard address in settings file: ' . (trim((string)($s['dashboard_leads_url'] ?? '')) === '' ? 'NO' : 'yes') . "\n";
    echo 'Dashboard key in settings file: ' . (strlen(trim((string)($s['dashboard_leads_key'] ?? ''))) >= 24 ? 'yes' : (empty($s['dashboard_leads_key']) ? 'NO' : 'too short (use at least 32 letters and numbers)')) . "\n";
    echo 'Ready to send leads: ' . (dashboard_leads_settings() ? 'yes' : 'NO') . "\n";
    echo 'PHP can call the internet (curl): ' . (function_exists('curl_init') ? 'yes' : 'NO') . "\n";
    echo 'Leads waiting to be sent: ' . dashboard_leads_waiting() . "\n";
    if ($sentNow !== null) echo "Sent just now: $sentNow\n";
    exit;
}

// Safety net for the page's background requests: whatever happens (a PHP warning printed on the
// page, a fatal error), the browser always gets a clean JSON answer instead of a broken one, and
// the reason is written to HOME/psp-website-data/build-preview-log.txt for us to read.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
    ob_start();
    register_shutdown_function(function () {
        $e = error_get_last();
        if (!$e || !in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) return;
        build_log('PHP error: ' . $e['message'] . ' in ' . basename($e['file']) . ' line ' . $e['line']);
        while (ob_get_level()) ob_end_clean();
        if (!headers_sent()) { http_response_code(200); header('Content-Type: application/json'); }
        echo json_encode(!empty($_POST['preview_token'])
            ? ['ok' => true, 'preview' => null]
            : ['ok' => false, 'errors' => ['Sorry, something went wrong on our side. Please try again, or email us at enquiries@paulsmithpublications.com.']]);
    });
}

// Step 2 of sending: the page asks for the instant taster AFTER the request has been emailed to us.
// If this is slow or fails, the visitor just sees "We're preparing your full preview", never an error.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['preview_token'])) {
    $job = $_SESSION['build_preview_job'] ?? null;
    $preview = null;
    if ($job && hash_equals((string)$job['token'], (string)$_POST['preview_token']) && $job['at'] > time() - 600) {
        unset($_SESSION['build_preview_job']);
        session_write_close();            // don't hold the visitor's session while we wait
        @set_time_limit(90);
        try {
            $r = build_preview($job['site'], $job['category']);
        } catch (Throwable $t) {
            $r = ['ok' => false, 'reason' => 'PHP: ' . $t->getMessage()];
        }
        if ($r['ok']) {
            $preview = $r['data'];
            build_log('Taster made for ' . $job['site'] . ' in ' . ($r['seconds'] ?? '?') . 's (' . ($r['how'] ?? '') . ')');
            try {
                require_once __DIR__ . '/includes/mailer.php';
                $rows = [
                    'Name' => $job['name'], 'Email' => $job['email'], 'Example chosen' => $job['label'], 'Current website' => $job['site'],
                    'Their business name' => $preview['business_name'], 'Headline used' => $preview['headline'], 'Intro used' => $preview['intro'],
                    'Services used' => implode("\n", array_map(fn($sv) => $sv['title'] . ': ' . $sv['text'], $preview['services'])),
                ];
                $catName = $preview['business_category'] !== '' ? $preview['business_category'] . ' ' . ($categories[(int)$preview['business_category'] - 1][0] ?? '') : '-';
                $rows['Their business'] = ($preview['business_type'] ?: '-') . "\nCategory: $catName\n" . ($preview['business_summary'] ?: '');
                $text = "Build your own taster shown on the website\n\n";
                foreach ($rows as $k => $v) $text .= "$k: $v\n";
                $html = email_html('Build your own taster', '<p style="margin:0 0 16px;">The instant taster below was shown to this visitor. Their request email arrived just before this one.</p>', $rows, '', $config);
                send_email($config, $config['email'], 'Build your own taster: ' . str_replace(["\r", "\n"], ' ', $job['name']) . ' (example ' . $job['code'] . ')', $html, $text, $job['email']);
                if (!empty($job['lead_id'])) {   // "Their business" and the taster onto the same lead in the dashboard
                    require_once __DIR__ . '/includes/dashboard-leads.php';
                    dashboard_lead_queue(['event' => 'taster', 'id' => $job['lead_id'], 'business_type' => $preview['business_type'] ?? '',
                        'business_category' => $preview['business_category'] ?? '', 'business_summary' => $preview['business_summary'] ?? '',
                        'taster' => ['business_name' => $preview['business_name'] ?? '', 'headline' => $preview['headline'] ?? '', 'intro' => $preview['intro'] ?? '',
                            'services' => array_values(array_map(fn($sv) => ['title' => (string)($sv['title'] ?? ''), 'text' => (string)($sv['text'] ?? '')], (array)($preview['services'] ?? [])))]]);
                }
            } catch (Throwable $t) {
                build_log('Taster email not sent: ' . $t->getMessage());
            }
        } else {
            build_log('Taster not shown for ' . $job['site'] . ': ' . $r['reason'] . (isset($r['how']) ? ' (' . $r['how'] . ')' : ''));
        }
    }
    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'preview' => $preview]);
    exit;
}
$slugs = require __DIR__ . '/includes/example-links.php';
$templates = require __DIR__ . '/includes/templates.php';

// Where each example lives on this server (only examples that have been uploaded get a link)
$found = [];
foreach ($slugs as $i => $slug) {
    $dir = __DIR__ . '/examples/' . $slug;
    if (!is_dir($dir)) continue;
    foreach (glob($dir . '/[0-9][0-9]-[0-9][0-9]-*', GLOB_ONLYDIR) ?: [] as $d) {
        $found[substr(basename($d), 0, 5)] = '/examples/' . $slug . '/' . rawurlencode(basename($d)) . '/';
    }
}
$data = ['cats' => [], 'tpl' => []];
foreach ($categories as $i => $c) {
    $data['cats'][] = ['n' => sprintf('%02d', $i + 1), 'name' => $c[0], 'url' => is_dir(__DIR__ . '/examples/' . $slugs[$i]) ? '/examples/' . $slugs[$i] . '/' : null];
}
foreach ($templates as $t) {
    $t['url'] = $found[$t['c']] ?? null;
    $data['tpl'][] = $t;
}

// The exact permission wording. It is shown by the tick box and copied word for word into the lead email.
$consentText = "I own this website, or have the owner's permission, and I'm happy for Paul Smith Publications to read all of its public pages, with help from Claude (an AI assistant), to put my content into the example I chose and to prepare a free health check of how well it shows up on Google and in AI search tools. "
    . "I also own, or have the right to use, the photos and images on it, and I'm happy for them to be used in my preview and my new website. "
    . "The preview and health check are for me only and aren't published.";
$consentVersion = '2026-12-05';   // change this date whenever the wording above changes (it travels with each lead)

$chosen = example_lookup((string)($_POST['example'] ?? $_GET['example'] ?? ''));
$shownAs = example_shown_as((string)($_POST['as'] ?? $_GET['as'] ?? ''));   // their type of business, when it isn't the design's own (21 Dec)
require_once __DIR__ . '/includes/lead-source.php';
require_once __DIR__ . '/includes/job-types.php';   // "What do you do?" box (16 Dec)

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
$errors = [];
$old = ['name' => '', 'business' => '', 'business_job' => '', 'email' => '', 'phone' => '', 'site' => '', 'notes' => '', 'heard_about' => '', 'consent' => false];
if ($shownAs) $old['business_job'] = $shownAs['job'];   // they already told us on the example website

// The page's script sends the form in the background and shows the preview on the page.
$wantsJson = str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name'     => trim((string)($_POST['name'] ?? '')),
        'business' => trim((string)($_POST['business'] ?? '')),
        'business_job' => psp_job_clean((string)($_POST['business_job'] ?? '')),   // "What do you do?" (16 Dec), optional
        'email'    => trim((string)($_POST['email'] ?? '')),
        'phone'    => trim((string)($_POST['phone'] ?? '')),
        'site'     => trim((string)($_POST['site'] ?? '')),
        'notes'    => trim((string)($_POST['notes'] ?? '')),
        'heard_about' => (string)($_POST['heard_about'] ?? ''),
        'consent'  => ($_POST['consent'] ?? '') === 'yes',
    ];
    // Be forgiving with the address: "www.mybusiness,co.uk " (comma for a dot, spaces) and no https:// are all fine
    $old['site'] = preg_replace('/\s+/u', '', str_replace([',', '。', '．'], '.', $old['site']));
    $old['site'] = preg_replace('#^(https?)(?:[:;]/{0,2}|/{1,2})#i', '$1://', $old['site']);   // "http//", "https:/" and similar
    $old['site'] = rtrim($old['site'], '.');
    if ($old['site'] !== '' && !preg_match('#^https?://#i', $old['site'])) $old['site'] = 'https://' . $old['site'];

    $spam = ($_POST['website'] ?? '') !== '' || (time() - (int)($_POST['t'] ?? 0)) < 3;
    $tooMany = ($_SESSION['build_sent_at'] ?? 0) > time() - 60;

    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) $errors[] = 'Your session expired. Please send the form again.';
    if ($tooMany) $errors[] = 'Thanks, we already have your request. Please wait a minute before sending another.';
    if (!$chosen) $errors[] = 'Please pick an example website in step 1 first.';
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($old['phone']) > 30) $errors[] = 'Please check your phone number.';
    if (mb_strlen($old['business']) > 150) $errors[] = 'Please shorten your business name.';
    $host = parse_url($old['site'], PHP_URL_HOST);
    if ($old['site'] === '' || mb_strlen($old['site']) > 300 || !filter_var($old['site'], FILTER_VALIDATE_URL) || !$host || !str_contains($host, '.')) {
        $errors[] = 'Please enter your current website address, for example www.mybusiness.co.uk.';
    }
    if (!$old['consent']) $errors[] = 'Please tick the box to say we may look at your website.';
    if (mb_strlen($old['notes']) > 3000) $errors[] = 'Please shorten your notes (up to 3,000 characters).';

    if (!$errors) {
        // The taster is made in a SECOND request (see the top of this file), so the lead email
        // always goes first and a slow website or a busy preview service can never lose a request.
        $previewToken = null;
        if (!$spam && $wantsJson && !build_preview_enabled()) {
            build_log('Taster not made: no API key found (or PHP curl missing). Open /build-your-own?check=taster');
        }
        if (!$spam && $wantsJson && build_preview_enabled()) {
            if (build_preview_allowed((string)($_SERVER['REMOTE_ADDR'] ?? ''))) {
                $previewToken = bin2hex(random_bytes(12));
                $_SESSION['build_preview_job'] = [
                    'token' => $previewToken, 'at' => time(), 'site' => $old['site'],
                    'category' => $shownAs['name'] ?? $chosen['category'], 'label' => example_label_as($chosen, $shownAs), 'code' => $chosen['code'],
                    'name' => $old['name'], 'email' => $old['email'],
                ];
            } else {
                build_log('Taster skipped: daily limit reached, or the counts folder could not be written');
            }
        }
        if (!$spam) {
            require_once __DIR__ . '/includes/mailer.php';
            $clean = fn(string $s) => str_replace(["\r", "\n"], ' ', $s);
            $h = fn(string $s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            $when = date('j F Y, H:i');
            $rows = [
                'Name'            => $old['name'],
                'Business'        => $old['business'] ?: '-',
                'What they do'    => $old['business_job'] ?: '-',
                'Email'           => $old['email'],
                'Phone'           => $old['phone'] ?: '-',
                'Example chosen'  => example_label_as($chosen, $shownAs),
                'Current website' => $old['site'],
                'Permission'      => "Yes: website, images and review. Ticked on $when from IP address " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . ".\nWording agreed: \"$consentText\"",
                'Notes'           => $old['notes'] ?: '-',
                'Instant taster' => $previewToken ? 'Being made now. If it works, a second email "Build your own taster" follows within a minute with the details.' : 'Not made (no API key yet, daily limit reached, or JavaScript off)',
            ];
            $source = lead_source_from_post($config['heard_about']);   // where they first came from
            $rows += lead_source_rows($source);
            $text = "New \"Build your own\" request from the website\n\n";
            foreach ($rows as $k => $v) $text .= "$k: $v\n";
            $html = email_html(
                'Build your own request',
                '<p style="margin:0 0 16px;">Someone has built their project on the website and would like to see their own business in the new look. Press Reply to answer them directly.</p>',
                $rows,
                '',
                $config
            );
            $subject = 'Build your own: ' . $clean($old['name']) . ' (example ' . $chosen['code'] . ')';
            $sent = send_email($config, $config['email'], $subject, $html, $text, $clean($old['name']) . ' <' . $old['email'] . '>');

            // Also into Leads on Mr Smith's dashboard, with the permission wording word for word (kept safe and sent again later if needed).
            require_once __DIR__ . '/includes/dashboard-leads.php';
            $leadId = dashboard_lead_queue([
                'kind' => 'build_your_own', 'enquiry_type' => 'Build your own',
                'name' => $old['name'], 'email' => $old['email'], 'phone' => $old['phone'], 'business' => $old['business'], 'business_job' => $old['business_job'],
                'website' => $old['site'], 'message' => $old['notes'], 'page' => '/build-your-own',
                'example' => $chosen['code'], 'example_label' => example_label_as($chosen, $shownAs),
                'example_url' => ($chosen['url'] ?? '') !== '' ? $chosen['url'] . ($shownAs ? '?as=' . $shownAs['code'] : '') : '',
                'consents' => dashboard_lead_consents($consentText, $old['consent'], gmdate('c'), (string)($_SERVER['REMOTE_ADDR'] ?? ''), $consentVersion),
            ] + $source);
            if ($previewToken) $_SESSION['build_preview_job']['lead_id'] = $leadId;

            if ($sent) {
                $first = $clean(explode(' ', $old['name'])[0]);
                // "Under review" email. The update email with the full preview and health check is sent later, from the dashboard, after Mr Smith approves it.
                $msg = "Thanks for building your project with Paul Smith Publications. Your project is now under review: we're looking at your current website and putting your own business into the example you chose, with your dashboard to match. You'll hear from us within 1 business day with your full preview and your free website health check.";
                $replyText = "Hi $first,\n\n$msg\n\nYour choices:\nExample: " . example_label_as($chosen, $shownAs) . "\nYour website: {$old['site']}\n\nBest wishes,\n{$config['site_name']}\n{$config['email']}" . (!empty($config['show_phone']) ? " · {$config['phone_display']}" : '') . "\n";
                $replyHtml = email_html(
                    'Your project is under review',
                    '<p style="margin:0 0 16px;">Hi ' . $h($first) . ',</p><p style="margin:0 0 16px;">' . $h($msg) . '</p><p style="margin:0 0 8px;">Your choices:</p>',
                    ['Example' => example_label_as($chosen, $shownAs), 'Your website' => $old['site']],
                    '<p style="margin:0;">Best wishes,<br><strong>' . $h($config['site_name']) . '</strong></p>',
                    $config
                );
                send_email($config, $old['email'], 'Your project is under review', $replyHtml, $replyText, $config['site_name'] . ' <' . $config['email'] . '>');
            } else {
                unset($_SESSION['build_preview_job']);
                build_log('Lead email could not be sent (mail() said no)');
                $errors[] = 'Sorry, your request could not be sent just now. Please email us at ' . $config['email'] . (!empty($config['show_phone']) ? ' or call ' . $config['phone_display'] : '') . '.';
            }
        }
        if (!$errors) {
            $_SESSION['build_sent_at'] = time();
            if ($wantsJson) {
                while (ob_get_level()) ob_end_clean();   // drop any stray warning text
                header('Content-Type: application/json');
                echo json_encode(['ok' => true, 'preview_token' => $previewToken]);
                exit;
            }
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            header('Location: /build-your-own?sent=1&example=' . rawurlencode($chosen['code']) . ($shownAs ? '&as=' . $shownAs['code'] : '') . '#stage-3', true, 303);
            exit;
        }
    }
}

if ($wantsJson && $_SERVER['REQUEST_METHOD'] === 'POST') {
    while (ob_get_level()) ob_end_clean();   // drop any stray warning text
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

$page = ['title' => 'Build your own', 'description' => 'Pick an example website, see your dashboard in the same colours, then see your own business in the new look.', 'nav' => 'build', 'scripts' => ['/assets/js/build.js']];
require __DIR__ . '/includes/header.php';
page_hero('Build your own', 'See your project come together', 'Three simple steps: pick a website, see your dashboard to match, then see your own business in it.', 'real/websites.jpg');
?>
<script type="application/json" id="psp-build-data"><?= json_encode($data, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

<section class="kit-section psp-build-steps-wrap">
<div class="kit-container">
    <ol class="psp-build-steps" aria-label="The three steps">
        <li><a href="#stage-1"><span class="psp-build-steps__n">1</span><span><b>Pick your website</b><small>Choose from 250 examples</small></span></a></li>
        <li><a href="#stage-2"><span class="psp-build-steps__n">2</span><span><b>See your dashboard</b><small>In the same colours</small></span></a></li>
        <li><a href="#stage-3"><span class="psp-build-steps__n">3</span><span><b>Add your business</b><small>We put your own content in</small></span></a></li>
    </ol>
</div>
</section>

<section class="kit-section psp-navy" id="stage-1">
<div class="kit-container">
    <?php section_head('Step 1', 'Pick your website', 'Tell us what you do, then pick the example you like best. Prefer a design from another type of business? Choose it in the last box and we\'ll show it with yours. You can also press "Add to build my project" on any example website.'); ?>
    <div class="psp-build-pick">
        <?php $mine = $shownAs['cat'] ?? ($chosen ? substr($chosen['code'], 0, 2) : ''); ?>
        <label class="kit-field__label" for="psp-build-job">What do you do?</label>
        <input class="kit-input" id="psp-build-job" maxlength="120" autocomplete="off" data-jobpick="/job-list" placeholder="Start typing, e.g. roofer, dog groomer" value="<?= e($shownAs['job'] ?? '') ?>">
        <label class="kit-field__label psp-build-pick__second" for="psp-build-cat">Your type of business</label>
        <select class="kit-select" id="psp-build-cat">
            <option value="">Choose one</option>
            <?php foreach ($categories as $i => $c): ?>
            <option value="<?= sprintf('%02d', $i + 1) ?>"<?= $mine === sprintf('%02d', $i + 1) ? ' selected' : '' ?>><?= e($c[0]) ?></option>
            <?php endforeach; ?>
        </select>
        <label class="kit-field__label psp-build-pick__second" for="psp-build-from">Show me designs made for</label>
        <select class="kit-select" id="psp-build-from">
            <option value="">Choose one</option>
            <?php foreach ($categories as $i => $c): ?>
            <option value="<?= sprintf('%02d', $i + 1) ?>"<?= $chosen && (int)substr($chosen['code'], 0, 2) === $i + 1 ? ' selected' : '' ?>><?= e($c[0]) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="psp-build-grid" id="psp-build-grid" aria-live="polite"></div>
    <noscript><p class="psp-build-note">This step needs JavaScript switched on. You can still <a class="kit-text-link" href="/contact">get in touch</a> and tell us which example you like.</p></noscript>
</div>
</section>

<section class="kit-section" id="stage-2">
<div class="kit-container">
    <?php section_head('Step 2', 'See your dashboard', 'Your dashboard takes the same colours and fonts as the website you picked, so everything matches.'); ?>
    <div class="psp-build-empty" id="psp-build-empty"><p>Pick an example in step 1 and your dashboard will appear here.</p><a class="kit-btn" href="#stage-1">Go to step 1</a></div>
    <div class="psp-build-show" id="psp-build-show" hidden>
        <div class="psp-build-chosen">
            <div>
                <p class="psp-build-chosen__label">Your chosen website</p>
                <p class="psp-build-chosen__name" id="psp-build-name"></p>
                <p class="psp-build-chosen__links"><a class="kit-text-link" id="psp-build-view" href="#" target="_blank" rel="noopener">Look at the example website<?= new_tab_mark() ?></a> <a class="kit-text-link" href="#stage-1">Pick a different one</a></p>
            </div>
        </div>

        <div class="psp-tdash" id="psp-tdash" role="img" aria-label="Preview of your dashboard in your chosen website's colours">
            <aside class="psp-tdash__side">
                <div class="psp-tdash__brand"><span class="psp-tdash__logo" id="psp-tdash-logo">Your Business</span><small>Websites, bookings and more</small></div>
                <ul class="psp-tdash__menu">
                    <li class="is-on"><svg viewBox="0 0 24 24"><path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>Dashboard</li>
                    <li><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.6 3.4-5.5 6.5-5.5s5.7 1.9 6.5 5.5M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.8c1.8.7 3 2.4 3.5 5.2"/></svg>Contacts</li>
                    <li><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>Bookings</li>
                    <li><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>Email campaigns</li>
                    <li><svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>Reports</li>
                    <li><svg viewBox="0 0 24 24"><path d="M12 3v18M3 12h18"/><rect x="3" y="3" width="18" height="18" rx="3"/></svg>Add-ons</li>
                    <li><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .8-1 1.5V14M12 17.5v.01"/></svg>Help</li>
                </ul>
            </aside>
            <div class="psp-tdash__main">
                <div class="psp-tdash__head"><b>Dashboard</b><span class="psp-tdash__help">?</span></div>
                <div class="psp-tdash__body">
                    <p class="psp-tdash__hello">Good morning.</p>
                    <p class="psp-tdash__date" id="psp-tdash-date">Today</p>
                    <div class="psp-tdash__grid">
                        <div class="psp-tdash__panel psp-tdash__panel--wide">
                            <p class="psp-tdash__title"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.6 3.4-5.5 6.5-5.5s5.7 1.9 6.5 5.5"/></svg>Contacts</p>
                            <div class="psp-tdash__tiles">
                                <div><small>Leads</small><strong>6</strong></div>
                                <div><small>Clients</small><strong>48</strong></div>
                                <div><small>Bookings</small><strong>14</strong></div>
                                <div><small>Reviews</small><strong>4.9</strong></div>
                            </div>
                            <div class="psp-tdash__btns"><span class="psp-tdash__btn">Open contacts</span><span class="psp-tdash__btn psp-tdash__btn--line">Add a contact</span></div>
                        </div>
                        <div class="psp-tdash__panel">
                            <p class="psp-tdash__title"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg>Things to do</p>
                            <p class="psp-tdash__note">2 new enquiries from your website. <u>Open leads</u></p>
                            <p class="psp-tdash__note">Newsletter ready to send. <u>Review it</u></p>
                        </div>
                        <div class="psp-tdash__panel psp-tdash__panel--wide">
                            <p class="psp-tdash__title"><svg viewBox="0 0 24 24"><path d="M3 12h4l3-7 4 14 3-7h4"/></svg>Recent activity</p>
                            <p class="psp-tdash__row"><span>New booking <em>· Sarah J.</em></span><small>10:02</small></p>
                            <p class="psp-tdash__row"><span>Enquiry from your website <em>· Tom R.</em></span><small>09:41</small></p>
                            <p class="psp-tdash__row"><span>Review received, 5 stars <em>· Amira K.</em></span><small>08:15</small></p>
                        </div>
                        <div class="psp-tdash__panel">
                            <p class="psp-tdash__title"><svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>This week</p>
                            <div class="psp-tdash__bars"><i style="height:40%"></i><i style="height:65%"></i><i style="height:52%"></i><i style="height:80%"></i><i style="height:95%"></i><i style="height:70%"></i><i style="height:30%"></i></div>
                        </div>
                        <div class="psp-tdash__panel psp-tdash__panel--full">
                            <p class="psp-tdash__title"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg>Where your leads come from</p>
                            <p class="psp-tdash__sum">This month: <b>52 leads</b>, and <b>21</b> became clients</p>
                            <ul class="psp-tdash__src">
<?php foreach ([['Google search', 18, 7], ['Instagram', 11, 3], ['Recommendation', 9, 6], ['Facebook', 7, 2], ['AI search (ChatGPT and others)', 4, 2], ['LinkedIn', 3, 1]] as [$src, $n, $won]): ?>
                                <li><span class="psp-tdash__src-name"><?= e($src) ?></span><span class="psp-tdash__src-track"><span class="psp-tdash__src-bar" style="width:<?= round($n / 18 * 100) ?>%"><b><?= $n ?></b></span></span><span class="psp-tdash__src-won"><?= $won ?> became client<?= $won === 1 ? '' : 's' ?></span></li>
<?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="psp-build-colours">
            <h3 class="kit-h3">Your colours</h3>
            <p class="psp-build-note">Each colour is named so it's easy to talk about. The contrast notes show how easy text is to read (4.5 or more is good for normal text).</p>
            <ul class="psp-build-swatches" id="psp-build-swatches"></ul>
            <p class="psp-build-note" id="psp-build-fonts"></p>
        </div>
        <div class="kit-btn-row psp-build-next"><a class="kit-btn" href="#stage-3">Next: add your business</a></div>
    </div>
</div>
</section>

<section class="kit-section psp-navy" id="stage-3">
<div class="kit-container">
    <?php section_head('Step 3', 'See your own business in it', 'Tell us your current website. With your permission, we\'ll read it and put your own words and details into the example you picked, with your dashboard to match.'); ?>
    <div class="kit-contact">
        <div class="kit-panel">
            <h3 class="kit-h3 kit-panel__title">Your details</h3>
            <?php if (isset($_GET['sent'])): ?>
            <div class="kit-info" role="status"><p class="kit-info__title">Thank you</p><p>Your project is under review. Within 1 business day we'll email you your full preview and your free website health check. A confirmation is on its way to your inbox.</p></div>
            <?php endif; ?>
            <?php if ($errors): ?>
            <div class="kit-info kit-info--error" role="alert"><p class="kit-info__title">Please check the form</p><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <div class="psp-liked" id="psp-build-formchoice" role="note"<?= $chosen ? '' : ' hidden' ?>>
                <p class="psp-liked__label">Your chosen website</p>
                <p class="psp-liked__name" id="psp-build-formname"><?= $chosen ? e($chosen['name']) : '' ?></p>
                <p class="psp-liked__cat" id="psp-build-formcat"><?= $chosen ? e($chosen['category']) . ($shownAs && $shownAs['code'] !== substr($chosen['code'], 0, 2) ? '<br>Shown as: ' . e($shownAs['name']) : '') : '' ?></p>
            </div>
            <form class="kit-form" id="psp-build-form" method="post" action="/build-your-own#stage-3" novalidate>
                <input type="hidden" name="example" id="psp-build-example" value="<?= e($chosen['code'] ?? '') ?>">
                <input type="hidden" name="as" id="psp-build-as" value="<?= e($shownAs['code'] ?? '') ?>">
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="t" value="<?= time() ?>">
                <?php lead_source_fields(); ?>
                <div class="psp-hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
                <div class="kit-field">
                    <label class="kit-field__label" for="site">Your current website <span class="kit-req" aria-hidden="true">*</span></label>
                    <input class="kit-input" id="site" name="site" type="url" inputmode="url" placeholder="www.mybusiness.co.uk" required maxlength="300" value="<?= e($old['site']) ?>">
                </div>
                <label class="kit-check psp-build-consent"><input type="checkbox" name="consent" value="yes" required<?= $old['consent'] ? ' checked' : '' ?>> <span><?= e($consentText) ?> <span class="kit-req" aria-hidden="true">*</span></span></label>
                <div class="kit-form__row">
                    <div class="kit-field">
                        <label class="kit-field__label" for="name">Your name <span class="kit-req" aria-hidden="true">*</span></label>
                        <input class="kit-input" id="name" name="name" autocomplete="name" required maxlength="100" value="<?= e($old['name']) ?>">
                    </div>
                    <div class="kit-field">
                        <label class="kit-field__label" for="business">Business name</label>
                        <input class="kit-input" id="business" name="business" autocomplete="organization" maxlength="150" value="<?= e($old['business']) ?>">
                    </div>
                </div>
                <?php psp_job_field($old['business_job']); ?>
                <div class="kit-form__row">
                    <div class="kit-field">
                        <label class="kit-field__label" for="email">Email <span class="kit-req" aria-hidden="true">*</span></label>
                        <input class="kit-input" id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email']) ?>">
                    </div>
                    <div class="kit-field">
                        <label class="kit-field__label" for="phone">Phone</label>
                        <input class="kit-input" id="phone" name="phone" type="tel" autocomplete="tel" maxlength="30" value="<?= e($old['phone']) ?>">
                    </div>
                </div>
                <div class="kit-field">
                    <label class="kit-field__label" for="heard_about">How did you hear about us?</label>
                    <select class="kit-select" id="heard_about" name="heard_about">
                        <option value="">Choose one (optional)</option>
                        <?php foreach ($config['heard_about'] as $hv): ?>
                        <option<?= $old['heard_about'] === $hv ? ' selected' : '' ?>><?= e($hv) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="kit-field">
                    <label class="kit-field__label" for="notes">Anything else we should know?</label>
                    <textarea class="kit-textarea" id="notes" name="notes" maxlength="3000"><?= e($old['notes']) ?></textarea>
                    <span class="kit-field__hint">We only use these details for your preview and to reply to you. See our <a class="kit-text-link" href="/privacy">privacy notice</a>.</span>
                </div>
                <div><button class="kit-btn" type="submit">Build my project</button></div>
            </form>
        </div>
        <div class="kit-panel">
            <h3 class="kit-h3 kit-panel__title">What happens next</h3>
            <?php psp_list([
                'Straight away: a quick taster of your home page in your chosen design.',
                'Within 1 business day: we email you your full preview, with your website and dashboard, and a free website health check showing your Google and AI search scores and the top problems we found.',
                'At your free consultation: we go through the full findings with you and plan your project. No obligation.',
                'When you\'re ready: you buy tokens and we start building.',
            ]); ?>
        </div>
    </div>

    <div class="psp-build-result" id="psp-build-result" hidden tabindex="-1">
        <div class="psp-build-working" id="psp-build-working" hidden>
            <span class="psp-build-working__dots" aria-hidden="true"><i></i><i></i><i></i></span>
            <p><b>Building your preview...</b><br>We're reading your website and putting your business into your chosen design. This usually takes under a minute.</p>
        </div>
        <div class="kit-info" id="psp-build-message" role="status" hidden></div>
        <div id="psp-build-preview" hidden>
            <?php section_head('Your preview', 'Your business, in its new look', 'A quick taster of your home page, using a few lines from your current website.'); ?>
            <div class="psp-site" id="psp-site" aria-label="Preview of your home page">
                <span class="psp-site__mark" aria-hidden="true">Preview</span>
                <div class="psp-site__bar"><b id="psp-site-name"></b><span>Home</span><span>About</span><span>Services</span><span>Contact</span></div>
                <div class="psp-site__hero"><h3 id="psp-site-headline"></h3><p id="psp-site-intro"></p><span class="psp-site__btn">Get in touch</span></div>
                <div class="psp-site__services" id="psp-site-services"></div>
                <div class="psp-site__foot" id="psp-site-foot"></div>
            </div>
            <p class="psp-build-note psp-build-centre">Scroll up to step 2: your dashboard now carries your business name too.</p>
        </div>
        <div class="psp-build-full" id="psp-build-full" hidden>
            <div class="psp-build-journey">
                <p><b>We're preparing your full preview.</b> This is just a taster. We're now looking at your website properly. Within 1 business day we'll email you your full preview, with your website and dashboard, and your free website health check.</p>
            </div>
        </div>
    </div>
</div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
