<?php
session_start();
$config = require __DIR__ . '/includes/config.php';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$errors = [];
$old = ['name' => '', 'business' => '', 'email' => '', 'phone' => '', 'services' => [], 'budget' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'name'     => trim((string)($_POST['name'] ?? '')),
        'business' => trim((string)($_POST['business'] ?? '')),
        'email'    => trim((string)($_POST['email'] ?? '')),
        'phone'    => trim((string)($_POST['phone'] ?? '')),
        'services' => array_values(array_intersect((array)($_POST['services'] ?? []), $config['services'])),
        'budget'   => (string)($_POST['budget'] ?? ''),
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
                'Name'          => $old['name'],
                'Business'      => $old['business'] ?: '-',
                'Email'         => $old['email'],
                'Phone'         => $old['phone'] ?: '-',
                'Interested in' => $old['services'] ? implode(', ', $old['services']) : '-',
                'Rough budget'  => $old['budget'] ?: '-',
            ];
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
            $sent = send_email($config, $config['email'], 'Website enquiry: ' . $clean($old['name']), $html, $text,
                $clean($old['name']) . ' <' . $old['email'] . '>');

            if ($sent) {
                $first = $clean(explode(' ', $old['name'])[0]);
                $replyText = "Hi $first,\n\n"
                    . "Thanks for getting in touch with Paul Smith Publications. We've got your message and will reply within one working day to arrange your free consultation, by phone or video call, whichever suits you.\n\n"
                    . "Best wishes,\nPaul Smith Publications\n{$config['email']} · {$config['phone_display']}\n";
                $replyHtml = email_html(
                    'Thanks for getting in touch',
                    '<p style="margin:0 0 16px;">Hi ' . $h($first) . ',</p>'
                    . '<p style="margin:0 0 16px;">Thanks for getting in touch with Paul Smith Publications. We\'ve got your message and will reply within one working day to arrange your free consultation, by phone or video call, whichever suits you.</p>'
                    . '<p style="margin:0 0 8px;">Here\'s a copy of what you sent us:</p>',
                    ['Interested in' => $rows['Interested in'], 'Message' => $old['message']],
                    '<p style="margin:0;">Best wishes,<br><strong>Paul Smith Publications</strong></p>',
                    $config
                );
                send_email($config, $old['email'], 'Thanks for your enquiry', $replyHtml, $replyText,
                    $config['site_name'] . ' <' . $config['email'] . '>');
            } else {
                $errors[] = 'Sorry, your message could not be sent just now. Please email us at ' . $config['email'] . ' or call ' . $config['phone_display'] . '.';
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

$page = ['title' => 'Contact', 'description' => 'Book a free consultation by phone or video call.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/parts.php';
page_hero('Get in touch', 'Tell us what you need', 'Book a free consultation by phone or video call. We\'ll reply within one working day.', 'hero.jpg');
?>
<section class="section">
  <div class="wrap grid-2" style="align-items: start;">
    <div class="stack">
      <?php if (isset($_GET['sent'])): ?>
        <div class="notice" role="status"><strong>Thank you, your message has been sent.</strong> We'll be in touch within one working day. A copy of the confirmation is on its way to your inbox.</div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="notice error" role="alert"><strong>Please check the form:</strong><ul class="list"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>
      <form class="form" method="post" action="/contact" novalidate>
        <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
        <input type="hidden" name="t" value="<?= time() ?>">
        <div class="hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
        <div class="two">
          <div class="field"><label for="name">Your name <span class="req">*</span></label><input id="name" name="name" autocomplete="name" required maxlength="100" value="<?= e($old['name']) ?>"></div>
          <div class="field"><label for="business">Business name</label><input id="business" name="business" autocomplete="organization" maxlength="150" value="<?= e($old['business']) ?>"></div>
        </div>
        <div class="two">
          <div class="field"><label for="email">Email <span class="req">*</span></label><input id="email" name="email" type="email" autocomplete="email" required value="<?= e($old['email']) ?>"></div>
          <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" autocomplete="tel" maxlength="30" value="<?= e($old['phone']) ?>"></div>
        </div>
        <div class="field">
          <fieldset>
            <legend>What are you interested in?</legend>
            <div class="checks">
              <?php foreach ($config['services'] as $s): ?>
                <label><input type="checkbox" name="services[]" value="<?= e($s) ?>"<?= in_array($s, $old['services'], true) ? ' checked' : '' ?>> <?= e($s) ?></label>
              <?php endforeach; ?>
            </div>
          </fieldset>
        </div>
        <div class="field">
          <label for="budget">Rough budget</label>
          <select id="budget" name="budget">
            <option value="">Choose one (optional)</option>
            <?php foreach ($config['budgets'] as $b): ?>
              <option<?= $old['budget'] === $b ? ' selected' : '' ?>><?= e($b) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label for="message">Tell us a little about what you need <span class="req">*</span></label><textarea id="message" name="message" required maxlength="5000"><?= e($old['message']) ?></textarea></div>
        <p class="small">We only use these details to reply to you. See our <a href="/privacy">privacy notice</a>.</p>
        <div><button class="btn btn-dark" type="submit">Send enquiry</button></div>
      </form>
    </div>
    <aside class="stack band-light" style="padding: 32px; border: 1px solid var(--rule);">
      <h2 style="font-size: 26px;">Prefer to talk?</h2>
      <p>Email <a href="mailto:<?= e($config['email']) ?>"><?= e($config['email']) ?></a></p>
      <p>Call <a href="tel:<?= e($config['phone_link']) ?>"><?= e($config['phone_display']) ?></a></p>
      <p class="small">Your first consultation is free, by phone or video call, whichever suits you.</p>
    </aside>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
