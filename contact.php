<?php
session_start();
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/parts.php';   // e() is needed by the thank-you email, before the page header loads
require_once __DIR__ . '/includes/example-lookup.php';
require_once __DIR__ . '/includes/lead-source.php';
require_once __DIR__ . '/includes/job-types.php';   // "What do you do?" box (16 Dec)

// Which example website sent them here (from ?example=NN-TT, then kept in a hidden field)
$liked = example_lookup((string)($_POST['example'] ?? $_GET['example'] ?? ''));
$shownAs = $liked ? example_shown_as((string)($_POST['as'] ?? $_GET['as'] ?? '')) : null;   // the business they saw it as
if ($shownAs && $shownAs['code'] === substr($liked['code'], 0, 2)) $shownAs = null;

// Arriving from the 404 page: /contact?from=404&missing=/the-address. Marked as a "404 enquiry".
$from404 = (($_POST['from'] ?? $_GET['from'] ?? '') === '404');
$missing = $from404 ? substr(preg_replace('/[^\x21-\x7E]/', '', (string)($_POST['missing'] ?? $_GET['missing'] ?? '')), 0, 200) : '';
if ($missing !== '' && $missing[0] !== '/') $missing = '';
$enquiryType = $from404 ? '404 enquiry' : ($liked ? 'Liked an example website' : 'General enquiry');

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$errors = [];
$old = ['name' => '', 'business' => '', 'business_job' => '', 'email' => '', 'phone' => '', 'services' => $liked ? ['Websites'] : [], 'budget' => '', 'heard_about' => '', 'message' => ''];

// Arriving from an example website's "Like this website?" button: /contact?example=01-01
if ($liked) {
    $named = $liked['name'] !== 'Example ' . $liked['code'] ? " ({$liked['name']})" : '';
    if ($shownAs) $old['business_job'] = $shownAs['job'];
    $old['message'] = "I like example website {$liked['code']}$named and would like something like it for my business.\n\n";
}
if ($from404) {
    $old['message'] = "I was looking for " . ($missing !== '' ? $missing : 'a page') . " on your website but couldn't find it. I was hoping to find:\n\n";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name'     => trim((string)($_POST['name'] ?? '')),
        'business' => trim((string)($_POST['business'] ?? '')),
        'business_job' => psp_job_clean((string)($_POST['business_job'] ?? '')),   // "What do you do?" (16 Dec), optional
        'email'    => trim((string)($_POST['email'] ?? '')),
        'phone'    => trim((string)($_POST['phone'] ?? '')),
        'services' => array_values(array_intersect((array)($_POST['services'] ?? []), $config['services'])),
        'budget'   => (string)($_POST['budget'] ?? ''),
        'heard_about' => (string)($_POST['heard_about'] ?? ''),
        'message'  => trim((string)($_POST['message'] ?? '')),
    ];

    $spam = ($_POST['website'] ?? '') !== ''                                   // hidden honeypot field filled in
        || (time() - (int)($_POST['t'] ?? 0)) < 3;                               // sent faster than a person could
    $tooMany = ($_SESSION['sent_at'] ?? 0) > time() - 60;

    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        $errors[] = 'Your session expired. Please send the form again.';
    }
    if ($tooMany) {
        $errors[] = 'Thanks, we already have your message. Please wait a minute before sending another.';
    }
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) $errors[] = 'Please enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (mb_strlen($old['phone']) > 30) $errors[] = 'Please check your phone number.';
    if (mb_strlen($old['business']) > 150) $errors[] = 'Please shorten your business name.';
    if ($old['budget'] !== '' && !in_array($old['budget'], $config['budgets'], true)) $errors[] = 'Please choose a budget from the list.';
    if ($old['message'] === '' || mb_strlen($old['message']) > 5000) $errors[] = 'Please tell us a little about what you need (up to 5,000 characters).';

    if (!$errors) {
        if (!$spam) {
            require_once __DIR__ . '/includes/mailer.php';
            $clean = fn(string $s) => str_replace(["\r", "\n"], ' ', $s);
            $h = fn(string $s) => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
            $rows = [
                'Enquiry type'  => $enquiryType,      // also the lead "type" for the dashboard's Things to do
                'Name'          => $old['name'],
                'Business'      => $old['business'] ?: '-',
                'What they do'  => $old['business_job'] ?: '-',
                'Email'         => $old['email'],
                'Phone'         => $old['phone'] ?: '-',
                'Interested in' => $old['services'] ? implode(', ', $old['services']) : '-',
                'Rough budget'  => $old['budget'] ?: '-',
            ];
            if ($liked) $rows['Example liked'] = example_label_as($liked, $shownAs);
            if ($from404) $rows['Page not found'] = $missing !== '' ? $missing : '-';
            $source = lead_source_from_post($config['heard_about']);   // where they first came from
            $rows += lead_source_rows($source);
            $text = "New enquiry from the website\n\n";
            foreach ($rows as $k => $v) $text .= "$k: $v\n";
            $text .= "\nMessage:\n{$old['message']}\n";
            $html = email_html(
                'New enquiry',
                '<p style="margin:0 0 16px;">Someone has filled in the form on the website. Press Reply to answer them directly.</p>',
                $rows + ['Message' => $old['message']],
                '',
                $config
            );
            $subject = ($from404 ? '404 enquiry: ' : 'Website enquiry: ') . $clean($old['name']) . ($liked ? ' (liked example ' . $liked['code'] . ')' : '');
            $sent = send_email($config, $config['email'], $subject, $html, $text,
                $clean($old['name']) . ' <' . $old['email'] . '>');

            // Also into Leads on Mr Smith's dashboard (kept safe and sent again later if it can't be reached).
            require_once __DIR__ . '/includes/dashboard-leads.php';
            dashboard_lead_queue([
                'kind' => 'enquiry', 'enquiry_type' => $enquiryType,
                'name' => $old['name'], 'email' => $old['email'], 'phone' => $old['phone'], 'business' => $old['business'], 'business_job' => $old['business_job'],
                'services' => $old['services'], 'budget' => $old['budget'], 'message' => $old['message'],
                'page' => $from404 ? '/contact (from a missing page: ' . $missing . ')' : '/contact',
                'example' => $liked['code'] ?? '', 'example_label' => $liked ? example_label_as($liked, $shownAs) : '', 'example_url' => $liked && $liked['url'] ? $liked['url'] . ($shownAs ? '?as=' . $shownAs['code'] : '') : '',
            ] + $source);

            if ($sent) {
                $first = $clean(explode(' ', $old['name'])[0]);
                $replyText = "Hi $first,\n\n"
                    . "Thanks for getting in touch with Paul Smith Publications. We've got your message and will reply within 1 business day to arrange your free consultation, by phone or video call, whichever suits you.\n\n"
                    . "Best wishes,\n{$config['site_name']}\n{$config['email']}" . (!empty($config['show_phone']) ? " · {$config['phone_display']}" : '') . "\n";
                $replyHtml = email_html(
                    'Thanks for getting in touch',
                    '<p style="margin:0 0 16px;">Hi ' . $h($first) . ',</p>'
                    . '<p style="margin:0 0 16px;">Thanks for getting in touch with Paul Smith Publications. We\'ve got your message and will reply within 1 business day to arrange your free consultation, by phone or video call, whichever suits you.</p>'
                    . '<p style="margin:0 0 8px;">Here\'s a copy of what you sent us:</p>',
                    ['Interested in' => $old['services'] ? implode(', ', $old['services']) : '-', 'Message' => $old['message']],
                    '<p style="margin:0;">Best wishes,<br><strong>' . e($config['site_name']) . '</strong></p>',
                    $config
                );
                send_email($config, $old['email'], 'Thanks for your enquiry', $replyHtml, $replyText,
                    $config['site_name'] . ' <' . $config['email'] . '>');
            } else {
                $errors[] = 'Sorry, your message could not be sent just now. Please email us at ' . $config['email'] . (!empty($config['show_phone']) ? ' or call ' . $config['phone_display'] : '') . '.';
            }
        }
        if (!$errors) {
            $_SESSION['sent_at'] = time();
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            header('Location: /contact?sent=1', true, 303);
            exit;
        }
    }
}

$page = ['title' => 'Contact', 'description' => 'Book a free consultation by phone or video call with Paul Smith Publications. Tell us about your business and we will show you what is possible.', 'nav' => 'contact'];
require __DIR__ . '/includes/header.php';
page_hero('Get in touch', 'Tell us what you need', 'Book a free consultation by phone or video call. We\'ll reply within 1 business day.', 'hero.jpg');
?>
<section class="kit-section psp-navy">
<div class="kit-container">
    <div class="kit-contact">
        <div class="kit-panel">
            <h2 class="kit-h3 kit-panel__title">Send us a message</h2>
            <?php if (isset($_GET['sent'])): ?>
            <div class="kit-info" role="status"><p class="kit-info__title">Thank you</p><p>Your message has been sent. We'll be in touch within 1 business day. A copy of the confirmation is on its way to your inbox.</p></div>
            <?php endif; ?>
            <?php if ($errors): ?>
            <div class="kit-info kit-info--error" role="alert"><p class="kit-info__title">Please check the form</p><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <?php if ($liked && !isset($_GET['sent'])): ?>
            <div class="psp-liked" role="note">
                <p class="psp-liked__label">You liked</p>
                <p class="psp-liked__name"><?= e($liked['name']) ?></p>
                <p class="psp-liked__cat"><?= e($liked['category']) ?><?= $shownAs ? '<br>Shown as: ' . e($shownAs['name']) : '' ?></p>
                <p class="psp-liked__text">Great choice. Tell us a little about your business and we'll show you how it can be yours.<?php if ($liked['url']): ?> <a class="kit-text-link" href="<?= e($liked['url'] . ($shownAs ? '?as=' . $shownAs['code'] : '')) ?>" target="_blank" rel="noopener">Have another look<?= new_tab_mark() ?></a><?php endif; ?></p>
            </div>
            <?php endif; ?>
            <?php if ($from404 && !isset($_GET['sent'])): ?>
            <div class="psp-liked" role="note">
                <p class="psp-liked__label">Looking for something?</p>
                <p class="psp-liked__name">We couldn't find that page</p>
                <?php if ($missing !== ''): ?><p class="psp-liked__cat psp-liked__cat--path"><?= e($missing) ?></p><?php endif; ?>
                <p class="psp-liked__text">Tell us what you hoped to find and we'll point you to it, or put it right.</p>
            </div>
            <?php endif; ?>
            <form class="kit-form" method="post" action="/contact" novalidate>
                <?php lead_source_fields(); ?>
                <?php if ($from404): ?><input type="hidden" name="from" value="404"><input type="hidden" name="missing" value="<?= e($missing) ?>"><?php endif; ?>
                <?php if ($liked): ?><input type="hidden" name="example" value="<?= e($liked['code']) ?>"><?php endif; ?>
                <?php if ($shownAs): ?><input type="hidden" name="as" value="<?= e($shownAs['code']) ?>"><?php endif; ?>
                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                <input type="hidden" name="t" value="<?= time() ?>">
                <div class="psp-hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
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
                <fieldset class="kit-field psp-checks">
                    <legend class="kit-field__label">What are you interested in?</legend>
                    <div class="psp-checks__grid">
                        <?php foreach ($config['services'] as $s): ?>
                        <label class="kit-check"><input type="checkbox" name="services[]" value="<?= e($s) ?>"<?= in_array($s, $old['services'], true) ? ' checked' : '' ?>> <span><?= e($s) ?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <div class="kit-field">
                    <label class="kit-field__label" for="budget">Rough budget</label>
                    <select class="kit-select" id="budget" name="budget">
                        <option value="">Choose one (optional)</option>
                        <?php foreach ($config['budgets'] as $b): ?>
                        <option<?= $old['budget'] === $b ? ' selected' : '' ?>><?= e($b) ?></option>
                        <?php endforeach; ?>
                    </select>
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
                    <label class="kit-field__label" for="message">Tell us a little about what you need <span class="kit-req" aria-hidden="true">*</span></label>
                    <textarea class="kit-textarea" id="message" name="message" required maxlength="5000"><?= e($old['message']) ?></textarea>
                    <span class="kit-field__hint">We only use these details to reply to you. See our <a class="kit-text-link" href="/privacy">privacy notice</a>.</span>
                </div>
                <div><button class="kit-btn" type="submit">Send enquiry</button></div>
            </form>
        </div>
        <div class="kit-panel">
            <h2 class="kit-h3 kit-panel__title">Prefer to talk?</h2>
            <ul class="kit-details">
                <li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg><div><span class="kit-details__label">Email</span><a class="kit-text-link" href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></div></li>
                <?php if (!empty($config['show_phone'])): ?><li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><div><span class="kit-details__label">Phone</span><a class="kit-text-link" href="tel:<?= e($config['phone_link']) ?>"><?= e($config['phone_display']) ?></a></div></li><?php else: ?><li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><div><span class="kit-details__label">Call back</span>Leave your number in the form and ask for a call. We'll ring you back at a time that suits you.</div></li><?php endif; ?>
                <li><svg class="kit-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="1"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><div><span class="kit-details__label">Consultation</span>Your first consultation is free, by phone or video call, whichever suits you.</div></li>
            </ul>
        </div>
    </div>
</div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
