<?php
/**
 * Home page pieces added after Mr Smith's website review (17 Dec 2026, he said yes to all 8 ideas).
 * Styles: assets/css/improve.css. Script: assets/js/improve.js.
 */

/**
 * "Websites with dashboards to match": three real example websites (screenshots in assets/img/examples/,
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
