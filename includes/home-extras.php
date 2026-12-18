<?php
/**
 * Home page pieces added after Mr Smith's website review (17 Dec 2026, he said yes to all 8 ideas).
 * Styles: assets/css/improve.css. Script: assets/js/improve.js.
 */

/**
 * "Websites with dashboards to match": six real example websites (2 rows of 3 on computers, sideways swipe on phones) (screenshots in assets/img/examples/,
 * taken from the finished examples) each with a small dashboard in front, drawn in that example's own
 * colours from includes/templates.php. To swap one, change 'code' and put {code}.jpg (960x604) in
 * assets/img/examples/. Colours in the alt text are named in words for Mr Smith.
 */
function home_examples(): void {
    $templates = [];
    foreach (require __DIR__ . '/templates.php' as $t) $templates[$t['c']] = $t;
    require_once __DIR__ . '/example-lookup.php';
    $examples = [
        ['code' => '02-06', 'kind' => 'Plumbing, heating and electrics', 'who' => 'Brightwell Heating & Electrical',
         'colours' => 'deep blue with a sunshine yellow accent', 'hello' => 'Good morning, Dan',
         'kpis' => [['Jobs today', '7'], ['Quotes out', '12'], ['Owed to you', '£2,340']], 'list' => 'Boiler service · 10:30'],
        ['code' => '12-08', 'kind' => 'Bed and breakfast', 'who' => 'Hollowmere House',
         'colours' => 'dark chocolate brown with antique gold', 'hello' => 'Good evening, Clare',
         'kpis' => [['Rooms tonight', '5 of 6'], ['Arrivals', '3'], ['This month', '£8,420']], 'list' => 'Garden Room · arriving 16:00'],
        ['code' => '16-04', 'kind' => 'Landscapers and gardeners', 'who' => 'Bramblegate Landscapes',
         'colours' => 'warm copper brown with a rose pink accent', 'hello' => 'Good morning, Tom',
         'kpis' => [['Garden visits', '4'], ['Jobs on the go', '6'], ['To invoice', '£3,150']], 'list' => 'Patio quote · Mrs Hale'],
        ['code' => '03-07', 'kind' => 'Cafés and restaurants', 'who' => 'Juniper & Crumb Kitchen',
         'colours' => 'sea green with a coral accent', 'hello' => 'Good morning, Sam',
         'kpis' => [['Tables today', '18'], ['Click & collect', '9'], ['Takings', '£1,260']], 'list' => 'Table for 6 · 12:30'],
        ['code' => '11-05', 'kind' => 'Gyms and personal trainers', 'who' => 'Ironleaf Fitness Studio',
         'colours' => 'deep indigo with a gold accent', 'hello' => 'Good morning, Jess',
         'kpis' => [['Classes today', '6'], ['Members', '214'], ['Renewals due', '11']], 'list' => 'HIIT class · 18:00'],
        ['code' => '21-04', 'kind' => 'Pet care and grooming', 'who' => 'Fernhollow Pet Care',
         'colours' => 'plum purple with a bright leaf green accent', 'hello' => 'Good morning, Ruth',
         'kpis' => [['Dogs in today', '8'], ['Walks booked', '14'], ['Owed to you', '£640']], 'list' => 'Full groom · Bramble'],
    ];
    $bars = [44, 58, 50, 72, 64, 88, 76];
    ?>
<div class="psp-ex3">
    <?php foreach ($examples as $ex):
        $t = $templates[$ex['code']] ?? null;
        if (!$t) continue;
        $found = example_lookup($ex['code']);
        $cat = (int)substr($ex['code'], 0, 2);
        $url = $found['url'] ?? ('/websites#cat-' . substr($ex['code'], 0, 2));
        $newTab = !empty($found['url']);
        $style = sprintf('--bg:%s;--tx:%s;--pr:%s;--ac:%s;--pa:%s', $t['bg'], $t['tx'], $t['pr'], $t['ac'], $t['pa']);
        ?>
    <article class="psp-ex3__card">
        <figure class="psp-ex3__pic" role="img" aria-label="<?= e('Example website for ' . strtolower($ex['kind']) . ' in ' . $ex['colours'] . ', with its matching business dashboard in front in the same colours') ?>">
            <img src="/assets/img/examples/<?= e($ex['code']) ?>.jpg" alt="" width="960" height="604" loading="lazy">
            <div class="psp-ex3__dash" style="<?= e($style) ?>" aria-hidden="true">
                <div class="side"><i class="on"></i><i></i><i></i><i></i></div>
                <div class="main">
                    <b class="hi"><?= e($ex['hello']) ?></b>
                    <div class="kpis"><?php foreach ($ex['kpis'] as [$label, $value]): ?><div><small><?= e($label) ?></small><b><?= e($value) ?></b></div><?php endforeach; ?></div>
                    <div class="bars"><?php foreach ($bars as $i => $h): ?><i style="height:<?= $h ?>%"<?= $i === 5 ? ' class="hot"' : '' ?>></i><?php endforeach; ?></div>
                    <div class="row"><span><?= e($ex['list']) ?></span><em>Booked</em></div>
                </div>
            </div>
        </figure>
        <div class="psp-ex3__body">
            <span class="psp-ex3__kind"><?= e($ex['kind']) ?></span>
            <h3 class="kit-h3 psp-ex3__title"><?= e($ex['who']) ?></h3>
            <p class="psp-ex3__text">Website and dashboard in <?= e($ex['colours']) ?>. Example <?= e($ex['code']) ?>.</p>
            <a class="kit-text-link" href="<?= e($url) ?>"<?= $newTab ? ' target="_blank" rel="noopener"' : '' ?>>See this example<?= $newTab ? new_tab_mark() : '' ?></a>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php }

/** "What we replace" strip: six popular swaps from config 'home_swaps' plus the salon savings figure. */
function home_replaces(array $config): void {
    $all = [];
    foreach ($config['replaces'] as $rows) foreach ($rows as $r) $all[$r['addon']] = $r['instead'];
    $count = count($all);
    $ex = $config['replaces_example'];
    $monthly = array_sum(array_column($ex['lines'], 'monthly'));
    ?>
<div class="psp-swaps">
    <ul class="psp-swaps__list">
        <?php foreach ($config['home_swaps'] as $name): if (!isset($all[$name])) continue;
            $names = array_slice(array_map('trim', explode(',', $all[$name])), 0, 2); ?>
        <li><span class="psp-swaps__instead">Instead of <?= e(implode(' or ', $names)) ?></span><span class="psp-swaps__ours"><?= e($name) ?></span></li>
        <?php endforeach; ?>
    </ul>
    <div class="psp-swaps__save">
        <p class="psp-swaps__fig">£<?= number_format($monthly) ?> <small>a month</small></p>
        <p><?= e($ex['title']) ?> pays about this for just four of these apps. That's about £<?= number_format($monthly * 12) ?> a year, every year. Our add-ons are bought once.</p>
    </div>
</div>
<p class="psp-swaps__small">App names are shown only so you can see what each add-on does. They belong to their owners, who are not connected with us.</p>
<div class="kit-btn-row">
    <a class="kit-btn kit-btn--outline" href="/software#what-we-replace">See all <?= $count ?> add-ons</a>
    <a class="kit-btn kit-btn--outline" href="/savings">Work out my savings</a>
    <a class="kit-btn kit-btn--outline" href="/estimate">Estimate my project</a>
</div>
<?php }

/** "Our first client": Amber & Silk. Jodi's quote appears only once it is filled in (config 'first_client'). */
function first_client(array $config): void {
    $fc = $config['first_client']; ?>
<div class="kit-split psp-first">
    <div class="kit-split__media"><img class="kit-photo kit-photo--4x5" src="/assets/img/teaser/jodi-in-the-salon.jpg" alt="Jodi Amber in the Amber &amp; Silk salon" width="400" height="500" loading="lazy"></div>
    <div class="kit-split__body">
        <span class="kit-label">Our first client</span>
        <h2 class="kit-h2"><?= e($fc['name']) ?></h2>
        <?= wave() ?>
        <p>Jodi Amber runs a hair colour and custom extensions studio. Like most salons, she was using a separate booking system, with everything else kept somewhere else.</p>
        <p>We built her website and her own dashboard as one system, in her own rust brown and cream colours:</p>
        <?php psp_list(['Online bookings that wait for her OK', 'Deposits taken when clients book', 'Client records with Hair Journey photos', 'Help tips on every page while she learns']); ?>
        <?php if (trim($fc['quote']) !== ''): ?>
        <blockquote class="psp-first__quote"><p>"<?= e($fc['quote']) ?>"</p><cite><?= e($fc['quote_by']) ?></cite></blockquote>
        <?php endif; ?>
        <div class="kit-btn-row kit-btn-row--left"><a class="kit-btn kit-btn--outline" href="<?= e($fc['url']) ?>" target="_blank" rel="noopener">See her website<?= new_tab_mark() ?></a></div>
    </div>
</div>
<?php }

/** Phone-only "Book a free call" bar fixed to the bottom of the screen (not on pages that are already a form). */
function phone_book_bar(string $current): void {
    if (in_array($current, ['contact', 'build', 'savings', 'estimate'], true)) return; ?>
<div class="psp-phonebar" hidden><a class="kit-btn" href="/contact">Book a free call</a></div>
<?php }

/**
 * "Bring the AI you already use" (his request 18 Dec 2026). Kept honest to the dashboard: the AI assistant
 * menu item opens the person's own AI in a new tab (Claude first, then ChatGPT, Gemini, Copilot, Grok,
 * chosen in Settings > AI assistant). Nothing from the dashboard is shared with it unless they copy it in.
 */
function home_ai(): void {
    $ais = [['Claude', 'Recommended'], ['ChatGPT', ''], ['Gemini', ''], ['Copilot', ''], ['Grok', '']]; ?>
<div class="kit-split psp-ai">
    <div class="kit-split__body">
        <span class="kit-label">Your own AI</span>
        <h2 class="kit-h2">Bring the AI you already use</h2>
        <?= wave() ?>
        <p class="psp-lead">Every dashboard has an AI assistant button in its menu. Choose the one you like and it's one click away, signed in to your own account, whenever you need a hand.</p>
        <?php psp_list([
            'Write emails, posts and replies to customers in seconds',
            'Turn what you say into a clear support request for us',
            'Your choice of AI, and you can change it any time in Settings',
            'Private by default: nothing from your dashboard is shared with it unless you copy it in yourself',
        ]); ?>
        <p class="psp-ai__small">AI names are shown so you know which ones work. They belong to their owners, who are not connected with us.</p>
    </div>
    <div class="psp-ai__mock" role="img" aria-label="The AI assistant page of a dashboard: Claude marked as recommended, then ChatGPT, Gemini, Copilot and Grok, each with an Open button">
        <div class="psp-ai__bar"><span></span><span></span><span></span><b>AI assistant</b></div>
        <div class="psp-ai__panel">
            <p class="psp-ai__hint">Open your AI assistant in a new tab to help with writing.</p>
            <ul>
                <?php foreach ($ais as [$name, $tag]): ?>
                <li<?= $tag ? ' class="is-top"' : '' ?>><span class="psp-ai__dot" aria-hidden="true"><?= e($name[0]) ?></span><b><?= e($name) ?></b><?php if ($tag): ?><em><?= e($tag) ?></em><?php endif; ?><i>Open</i></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php }

/**
 * "Support that's quick and easy" (his request 18 Dec 2026). Matches the dashboard's Support tickets:
 * Create a ticket > pick what it's about > say it (Speak button or your own AI) > "Is this what you mean?"
 * written out clearly > Yes, send it > Sent / Received / Being worked on / Done, with an email when done.
 */
function home_support(): void {
    $steps = [
        ['Pick what it\'s about', 'Tap Create a ticket in your dashboard and choose a subject, such as a website change, dashboard help or "show me how".'],
        ['Say it your way', 'Press Speak and just talk, or let your own AI write it for you. No technical words needed.'],
        ['"Is this what you mean?"', 'Your request comes back written out clearly and properly set out, so you can check it\'s right or change something.'],
        ['Press Send', 'That\'s it. It lands straight in our job list, with everything we need to get started.'],
    ];
    $track = ['Sent', 'Received', 'Being worked on', 'Done']; ?>
<ol class="psp-sup">
    <?php foreach ($steps as $i => [$title, $text]): ?>
    <li class="psp-sup__step"><span class="psp-sup__num" aria-hidden="true"><?= $i + 1 ?></span><h3 class="kit-h3"><?= e($title) ?></h3><p><?= e($text) ?></p></li>
    <?php endforeach; ?>
</ol>
<div class="psp-sup__track">
    <p class="psp-sup__track-title">Then watch it move along, right in your dashboard:</p>
    <ul aria-label="Ticket progress">
        <?php foreach ($track as $i => $t): ?><li<?= $i === 3 ? ' class="is-done"' : '' ?>><?= e($t) ?></li><?php endforeach; ?>
    </ul>
    <p class="psp-sup__note">You get an email the moment it's done. About a minute to ask, no forms to wrestle with and no waiting on hold. Any time we spend shows in tokens, so you always know what a fix costs.</p>
</div>
<?php }
