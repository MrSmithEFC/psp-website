<?php
/**
 * /websites-for/plumber: example websites for ONE profession (Mr Smith 28 Dec 2026, professions before categories).
 * 1) the website(s) made just for that job, 2) the designs of its own category shown in that job's words and photos
 * (?as=02-plumber on the example), 3) any other design shown the same way.
 */
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/parts.php';
require_once __DIR__ . '/includes/business-finder.php';
$slug = is_string($_GET['job'] ?? null) ? $_GET['job'] : '';
$job = psp_professions()[$slug] ?? null;
if (!$job) {
    if ($slug === '') { header('Location: /websites#examples', true, 302); exit; }
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$name = $job['n'];
$made = psp_profession_made($job);
$here = psp_examples_here();
$madeCodes = array_column($made, 'code');
$usual = array_values(array_filter($here, fn($x) => substr($x['code'], 0, 2) === $job['c'] && (int)substr($x['code'], 3) <= 10));
// The other trades' designs, mixed so that neighbours come from different trades; a different start for each profession.
$others = array_values(array_filter($here, fn($x) => substr($x['code'], 0, 2) !== $job['c'] && (int)substr($x['code'], 3) <= 10));
$seed = crc32($slug) % 97;
usort($others, fn($a, $b) => crc32($seed . $a['code']) <=> crc32($seed . $b['code']));
$as = $job['as'];                              // in this job's own words
$cards = psp_profession_cards($as);           // the pictures taken as this job: only these are shown first
$pictured = [];
foreach ($cards as $code => $pic) if (isset($here[$code])) $pictured[] = ['thumb' => $pic, 'code' => $code] + $here[$code];
if ($pictured) $usual = array_values(array_filter($usual, fn($x) => !isset($cards[$x['code']])));
$rest = $pictured ? array_merge($usual, array_values(array_filter($others, fn($x) => !isset($cards[$x['code']])))) : $others;
// The type-of-work list names one trade's extras (Gas Safe, MOTs), so a job with words of its own gets the general one.
$features = $pictured || $made ? ['Your services and prices, set out clearly', 'Bookings, orders or enquiries, whichever suits you', 'Your own photos and customer reviews']
    : (require __DIR__ . '/includes/examples.php')[(int)$job['c'] - 1][2];
$palettes = array_column(require __DIR__ . '/includes/templates.php', null, 'c');

$page = ['title' => $name . ' websites', 'nav' => 'websites', 'scripts' => ['/assets/js/professions.js'],
    'description' => $name . ' websites to choose from: ' . ($made ? 'one made just for this job, and ' : '') . 'designs you can see with the right words and photos, then have built around your own business.',
    // Search engines only get the professions that have a website of their own; the rest would look too alike to them.
    'noindex' => !$made];
$card = function (array $x, string $as, string $line) use ($name, $palettes): void {
    $url = $x['url'] . ($as !== '' ? '?as=' . $as : '');
    $t = $palettes[$x['code']] ?? ['bg' => '#F3EEDC', 'tx' => '#172338', 'pr' => '#24344F', 'ac' => '#B8935A']; ?>
        <li class="psp-design">
            <a class="psp-design__link" href="<?= e($url) ?>" target="_blank" rel="noopener">
                <span class="psp-design__pic"><?php if ($x['thumb']): ?><img src="<?= e($x['thumb']) ?>" alt="" width="683" height="430" loading="lazy"><?php else: ?><span class="psp-design__plain" style="background:<?= e($t['bg']) ?>;color:<?= e($t['tx']) ?>"><i style="background:<?= e($t['pr']) ?>"></i><?= e($x['name']) ?></span><?php endif; ?></span>
                <span class="psp-design__name"><?= e($x['name']) ?><?= new_tab_mark() ?></span>
                <span class="psp-design__line"><?= e($line) ?></span>
            </a>
            <a class="psp-design__add" href="/build-your-own?example=<?= e($x['code']) ?><?= $as !== '' ? '&amp;as=' . e($as) : '' ?>">Build mine from this<span class="kit-sr-only">: <?= e($x['name']) ?></span></a>
        </li>
<?php };
require __DIR__ . '/includes/header.php';
page_hero('Websites', $name . ' websites', 'Pick the look you like best. We\'ll build yours around your own business, in your own words.', 'package.jpg');
?>
<section class="kit-section psp-navy psp-examples-band psp-for" id="examples">
<div class="kit-container">
    <p class="psp-for__back"><a href="/websites#examples"><span aria-hidden="true">←</span> All professions</a></p>
<?php if ($made): ?>
    <?php section_head('Start here', count($made) > 1 ? 'Made for this job' : 'Made just for this job'); ?>
    <?php foreach ($made as $i => $x): $t = $palettes[$x['code']] ?? null; ?>
    <article class="psp-made">
        <a class="psp-made__pic" href="<?= e($x['url']) ?>" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><?php if ($x['thumb']): ?><img src="<?= e($x['thumb']) ?>" alt="" width="683" height="430"><?php else: ?><span class="psp-design__plain"><?= e($x['name']) ?></span><?php endif; ?></a>
        <div class="psp-made__body">
            <h3 class="kit-h3"><?= e($x['name']) ?></h3>
            <p>A complete example website, planned for this kind of work from the first page to the last.</p>
            <div class="kit-btn-row kit-btn-row--left">
                <a class="kit-btn" href="<?= e($x['url']) ?>" target="_blank" rel="noopener">Open this website<?= new_tab_mark() ?></a>
                <a class="kit-btn kit-btn--outline" href="/build-your-own?example=<?= e($x['code']) ?>">Build mine from this</a>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
<?php endif; ?>
<?php if ($pictured || $usual): ?>
    <?php section_head($made ? 'More to choose from' : 'Start here', $as !== '' ? 'See each design as: ' . $name : 'Designs that suit this job',
        $pictured ? 'Each picture shows a design filled in for this job. Open one, then press its switch to see the photos.'
        : ($as !== '' ? 'The pictures show the design. Open one and it fills with words for this job. Then press its switch to see the photos.' : 'These were made for businesses close to yours. Open one to have a look around, and we\'ll write yours for you.')); ?>
    <ul class="psp-designs"><?php foreach ($pictured ?: $usual as $x) $card($x, $as, $as !== '' ? 'Opens as: ' . $name : 'Example ' . $x['code']); ?>
        <li class="psp-design psp-design--own<?= $pictured && count($pictured) % 3 === 0 ? ' psp-design--wide' : '' ?>"><b>Have your own colours or logo?</b><span>Pick any design you like the shape of. We'll put it in your colours, with your own photos.</span><a class="kit-btn" href="/contact?job=<?= rawurlencode($name) ?>">Tell us about yours</a></li>
    </ul>
<?php elseif (!$made): ?>
    <?php section_head('Start here', 'Let\'s talk about yours', 'Tell us about your business and we\'ll show you designs to suit it.'); ?>
    <div class="kit-btn-row"><a class="kit-btn" href="/contact?job=<?= rawurlencode($name) ?>">Tell us about your business</a></div>
<?php endif; ?>
<?php if ($rest): ?>
    <div class="psp-for__any">
    <?php // Pictured in their own trades, so they only appear when somebody asks for them.
    section_head('Any look you like', 'You\'re not limited to those', $as !== '' ? 'Every one of our designs can be shown for your kind of work. The others are pictured in their own trades, and change to yours when you open them.' : 'We can build yours from any of our designs. The others are pictured in their own trades.'); ?>
    <ul class="psp-designs" id="psp-any"></ul>
    <template id="psp-any-more"><?php foreach ($rest as $x) $card($x, $as, $as !== '' ? 'Opens as: ' . $name : 'Example ' . $x['code']); ?></template>
    <div class="kit-btn-row"><a class="kit-btn kit-btn--outline" id="psp-any-button" href="/examples/">Show more designs</a></div>
    </div>
<?php endif; ?>
</div>
</section>

<section class="kit-section">
<div class="kit-container kit-container--narrow">
    <?php section_head('What it could do', 'More than a pretty page'); ?>
    <?php psp_list(array_merge($features, ['Easy to use on phones, tablets and computers', 'Set up to be found on Google and AI search'])); ?>
    <div class="kit-btn-row psp-for__cta"><a class="kit-btn" href="/contact?job=<?= rawurlencode($name) ?>">Book a free consultation</a><a class="kit-btn kit-btn--outline" href="/package">Add software and a dashboard</a></div>
</div>
</section>

<section class="kit-section psp-navy" aria-label="Look for another profession">
<div class="kit-container"><?php profession_finder('Do something else too?', false); ?></div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
