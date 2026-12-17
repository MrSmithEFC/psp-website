<?php
// Small reusable pieces built from the PSP layout kit.

if (!function_exists('e')) {
    function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
}

function wave(string $extra = ''): string {
    return '<svg class="kit-wave' . ($extra ? ' ' . $extra : '') . '" viewBox="0 0 120 14" aria-hidden="true" focusable="false"><path d="M1 7 Q 8.5 1 16 7 T 31 7 T 46 7 T 61 7 T 76 7 T 91 7 T 106 7 T 119 7"/></svg>';
}

/** Inner-page banner. With $image it's the photo banner (dark wash over the photo); without, the plain one. */
function page_hero(string $label, string $title, string $text, ?string $image = null): void {
    $cls = $image ? 'kit-hero kit-hero--photo kit-hero--page' : 'kit-hero kit-hero--plain kit-hero--page'; ?>
<section class="<?= $cls ?>" aria-labelledby="hero-title">
    <?php if ($image): ?><div class="kit-hero__media"><img src="/assets/img/<?= e($image) ?>" alt="" width="1920" height="1280"></div><?php endif; ?>
    <div class="kit-container kit-hero__inner">
        <div class="kit-hero__content">
            <span class="kit-label"><?= e($label) ?></span>
            <h1 class="kit-h1" id="hero-title"><?= e($title) ?></h1>
            <?= wave() ?>
            <p class="kit-hero__text"><?= e($text) ?></p>
        </div>
    </div>
</section>
<?php }

function cta_band(bool $light = true): void { ?>
<section class="kit-cta<?= $light ? ' kit-cta--light' : '' ?>" aria-label="Call to action">
    <div class="kit-container">
        <span class="kit-label<?= $light ? '' : ' kit-label--on-dark' ?>">Free consultation</span>
        <h2 class="kit-h2">Tell us what you need</h2>
        <p class="kit-cta__text">A free consultation by phone or video call. You'll leave with a clearer picture of what's possible.</p>
        <div class="kit-btn-row">
            <a class="kit-btn<?= $light ? '' : ' kit-btn--on-dark' ?>" href="/contact">Book a free consultation</a>
            <a class="kit-btn<?= $light ? ' kit-btn--outline' : ' kit-btn--outline-on-dark' ?>" href="/how-it-works">How it works</a>
            <a class="kit-btn<?= $light ? ' kit-btn--outline' : ' kit-btn--outline-on-dark' ?>" href="/build-your-own">Build your own</a>
        </div>
    </div>
</section>
<?php }

function steps(): void { ?>
<ol class="kit-steps">
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">1</span><div><h3 class="kit-h3 kit-step__title">Get in touch</h3><p class="kit-step__text">Tell us about your business and what you need.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">2</span><div><h3 class="kit-h3 kit-step__title">Free consultation</h3><p class="kit-step__text">A phone or video call. We talk it through and map out how it should work.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">3</span><div><h3 class="kit-h3 kit-step__title">Your plan and costing</h3><p class="kit-step__text">A written plan of what we'll build, estimated in tokens.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">4</span><div><h3 class="kit-h3 kit-step__title">Buy tokens</h3><p class="kit-step__text">Choose a pack in your client account.</p></div></li>
    <li class="kit-step"><span class="kit-step__number" aria-hidden="true">5</span><div><h3 class="kit-h3 kit-step__title">Work begins</h3><p class="kit-step__text">See every token used, with a summary each evening.</p></div></li>
</ol>
<?php }

/** Token packs as the kit's price list. */
function token_prices(array $config): void { ?>
<div class="kit-prices psp-counter">
    <div class="kit-prices__group">
        <div class="psp-prices-head">
            <h3 class="kit-h3 kit-prices__title">Token packs</h3>
            <div class="psp-dial" aria-hidden="true">
                <svg viewBox="0 0 64 64" focusable="false"><circle class="psp-dial__face" cx="32" cy="32" r="27"/><circle class="psp-dial__sweep" cx="32" cy="32" r="27" pathLength="100"/><line class="psp-dial__hand" x1="32" y1="32" x2="32" y2="11"/><circle class="psp-dial__hub" cx="32" cy="32" r="2.6"/></svg>
                <span class="psp-dial__label">30 min</span>
            </div>
        </div>
        <ul class="kit-prices__list">
            <?php foreach ($config['token_packs'] as $p): ?>
            <li class="kit-price"><span class="kit-price__name"><?= (int)$p['tokens'] ?> token<?= $p['tokens'] > 1 ? 's' : '' ?></span><?php if ($p['each']): ?><span class="kit-price__time"><?= e($p['each']) ?></span><?php endif; ?><span class="kit-price__leader" aria-hidden="true"></span><span class="kit-price__amount" data-count="<?= (int)preg_replace('/\D/', '', $p['price']) ?>"><?= e($p['price']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <p class="kit-prices__notes">One token is 30 minutes of work. Tokens last 12 months from purchase, and the oldest are used first.</p>
</div>
<?php }

/** Service card with a photo, for the three-across grid. */
function service_card(string $title, string $text, string $href, string $image, string $slogan = ''): void { ?>
<article class="kit-card kit-corners">
    <span class="kit-corners__marks" aria-hidden="true"></span>
    <?php if ($slogan): ?><div class="psp-slogan-photo">
        <img class="kit-photo kit-card__photo kit-photo--3x2" src="/assets/img/<?= e($image) ?>" alt="" width="1200" height="800" loading="lazy">
        <p class="psp-slogan-photo__text"><?= e($slogan) ?></p>
    </div><?php else: ?>
    <img class="kit-photo kit-card__photo kit-photo--3x2" src="/assets/img/<?= e($image) ?>" alt="" width="1200" height="800" loading="lazy">
    <?php endif; ?>
    <h3 class="kit-h3 kit-card__title"><?= e($title) ?></h3>
    <p class="kit-card__text"><?= e($text) ?></p>
    <div class="kit-card__meta"><a class="kit-text-link" href="<?= e($href) ?>">Find out more</a></div>
</article>
<?php }

/** Tick list. */
function psp_list(array $items): void { ?>
<ul class="psp-list">
    <?php foreach ($items as $i): ?><li><?= e($i) ?></li><?php endforeach; ?>
</ul>
<?php }

/** Centred section heading with the small spaced label. */
function section_head(string $label, string $title, string $intro = ''): void { ?>
<div class="kit-section-head">
    <?php if ($label): ?><span class="kit-label"><?= e($label) ?></span><?php endif; ?>
    <h2 class="kit-h2"><?= e($title) ?></h2>
    <?php if ($intro): ?><p class="kit-section-head__intro"><?= e($intro) ?></p><?php endif; ?>
</div>
<?php }

/** Legal page body: $sections is [heading => paragraph text (may hold safe HTML)]. */
function legal_page(string $intro, array $sections): void { $n = 0; ?>
<div class="kit-legal">
    <div class="kit-container">
        <div class="kit-legal__body">
            <p class="kit-legal__updated">Draft, to be reviewed before launch. Last updated <?= date('j F Y') ?>.</p>
            <p class="kit-legal__intro"><?= e($intro) ?></p>
            <nav class="kit-legal__toc" aria-label="On this page">
                <p class="kit-legal__toc-title">On this page</p>
                <ol><?php $i = 0; foreach ($sections as $h => $_): $i++; ?><li><a href="#section-<?= $i ?>"><?= e($h) ?></a></li><?php endforeach; ?></ol>
            </nav>
            <?php foreach ($sections as $h => $html): $n++; ?>
            <section class="kit-legal__section" id="section-<?= $n ?>" aria-labelledby="section-<?= $n ?>-title">
                <h2 class="kit-h3 kit-legal__title" id="section-<?= $n ?>-title"><?= $n ?>. <?= e($h) ?></h2>
                <p><?= $html ?></p>
            </section>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php }

/* ---------------------------------------------------------------------------
   Visual effects (approved by Mr Smith, 5 Dec 2026). Animated by site.js and
   site.css; all of them show their finished state without JavaScript or when
   the visitor's device asks for less motion.
   --------------------------------------------------------------------------- */

/** 1. Blueprint: thin cream lines draw a web page wireframe, then the photo fills in. */
function blueprint(string $image): void { ?>
<div class="psp-blueprint psp-fx">
    <img class="kit-photo kit-photo--4x3" src="/assets/img/<?= e($image) ?>" alt="" width="1200" height="900" loading="lazy">
    <svg class="psp-blueprint__lines" viewBox="0 0 400 300" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <rect x="16" y="14" width="368" height="272" rx="4" pathLength="100"/>
        <path d="M16 40 H384" pathLength="100"/>
        <path d="M30 27 H90 M290 27 H370" pathLength="100"/>
        <rect x="30" y="54" width="340" height="92" pathLength="100"/>
        <path d="M120 86 H280 M150 104 H250" pathLength="100"/>
        <rect x="170" y="120" width="60" height="14" pathLength="100"/>
        <rect x="30" y="160" width="104" height="70" pathLength="100"/>
        <rect x="148" y="160" width="104" height="70" pathLength="100"/>
        <rect x="266" y="160" width="104" height="70" pathLength="100"/>
        <path d="M30 248 H200 M30 262 H150 M260 255 H370" pathLength="100"/>
    </svg>
    <span class="psp-blueprint__tag" aria-hidden="true">Design first</span>
</div>
<?php }

/** 4. Mini example site with the "show photos" switch, like the real examples. */
function photo_teaser(): void { ?>
<div class="psp-teaser psp-fx">
    <div class="psp-browser" role="group" aria-label="Example website preview: Amber &amp; Silk Hair, with photos of Jodi at work in her salon and two of her happy clients">
        <div class="psp-browser__bar"><span></span><span></span><span></span><em>amberandsilkhair.com</em></div>
        <div class="psp-mini psp-as">
            <div class="psp-as__announce"><span>Curl, Colour &amp; Extension Specialist</span><i>|</i><span>Extensions by Consultation Only</span></div>
            <div class="psp-as__header">
                <span class="psp-as__logo"><b>Amber &amp; Silk</b><small>Hair Extensions</small><em>by Jodi Amber</em></span>
                <span class="psp-as__nav"><i class="is-on">Home</i><i>Services <b aria-hidden="true">&#8964;</b></i><i>Extensions</i><i>About</i><i>Contact</i></span>
                <u class="psp-as__btn psp-as__btn--small">Book Now</u>
            </div>
            <div class="psp-as__hero">
                <div class="psp-mini__slot psp-as__heropic"><img src="/assets/img/teaser/jodi-styling.jpg" alt="Jodi styling a client's hair" loading="lazy"></div>
                <div class="psp-as__herotext">
                    <span class="psp-as__logo psp-as__logo--lg"><b>Amber &amp; Silk</b><small>Hair Extensions</small><em>by Jodi Amber</em></span>
                    <span class="psp-as__rule" aria-hidden="true"></span>
                    <span class="psp-as__tagline">Luxury Colour &amp;<br>Custom Extensions</span>
                    <u class="psp-as__btn">Explore Extensions</u>
                </div>
            </div>
            <div class="psp-as__work">
                <strong>My work</strong><span class="psp-as__underline" aria-hidden="true"></span>
                <!-- "The Curl Edit" magazine, after Mr Smith's own one on amberandsilkhair.com:
                     site.js turns the pages (forwards for ever, back with the button). Without
                     JavaScript the first two pages simply show. -->
                <div class="psp-as__book" data-psp-book>
                    <div class="psp-as__slot psp-as__slot--left"><div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/client-copper-waves.jpg" alt="A client with long copper waves" loading="lazy"><span>Photo</span></div><p><i>1</i><q>Long copper wavy hair extensions by Jodi Amber</q></p></div></div>
                    <div class="psp-as__slot psp-as__slot--right"><div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/client-blonde-waves.jpg" alt="A client with soft blonde waves" loading="lazy"><span>Photo</span></div><p><i>2</i><q>Soft blonde waves by Jodi Amber</q></p></div></div>
                    <div class="psp-as__pages" hidden>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/client-copper-waves.jpg" alt="A client with long copper waves" loading="lazy"><span>Photo</span></div><p><i>1</i><q>Long copper wavy hair extensions by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/client-blonde-waves.jpg" alt="A client with soft blonde waves" loading="lazy"><span>Photo</span></div><p><i>2</i><q>Soft blonde waves by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/jodi-in-the-salon.jpg" alt="Jodi in the Amber &amp; Silk salon" loading="lazy"><span>Photo</span></div><p><i>3</i><q>Jodi Amber in the salon</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/jodi-styling-page.jpg" alt="Jodi styling a client's hair" loading="lazy"><span>Photo</span></div><p><i>4</i><q>Curls, colour and care, by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-copper-curls.jpg" alt="A smiling client with natural copper curls" loading="lazy"><span>Photo</span></div><p><i>5</i><q>Natural copper curls by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-beach-blonde.jpg" alt="A client with long, textured blonde waves" loading="lazy"><span>Photo</span></div><p><i>6</i><q>Beach blonde waves by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-blonde-balayage.jpg" alt="Long blonde balayage waves, seen from behind" loading="lazy"><span>Photo</span></div><p><i>7</i><q>Blonde balayage lengths by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-golden-curls.jpg" alt="Soft curls caught in the evening light in the salon mirror" loading="lazy"><span>Photo</span></div><p><i>8</i><q>Golden hour curls in the salon</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-brunette-waves.jpg" alt="A client with rich brunette waves" loading="lazy"><span>Photo</span></div><p><i>9</i><q>Rich brunette waves by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-copper-balayage.jpg" alt="A client with warm copper balayage waves" loading="lazy"><span>Photo</span></div><p><i>10</i><q>Warm copper balayage by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-brunette-layers.jpg" alt="A smiling client with long brunette layers" loading="lazy"><span>Photo</span></div><p><i>11</i><q>Long brunette layers by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-brunette-gloss.jpg" alt="Long glossy brunette hair, seen from the side" loading="lazy"><span>Photo</span></div><p><i>12</i><q>Glossy brunette lengths by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-platinum-pink.jpg" alt="Long platinum hair with pastel pink tips" loading="lazy"><span>Photo</span></div><p><i>13</i><q>Platinum with pastel pink tips by Jodi Amber</q></p></div>
                        <div class="psp-as__page"><small>The Curl Edit</small><div class="psp-mini__slot"><img src="/assets/img/teaser/work-dark-curls.jpg" alt="Long, defined dark curls, seen from behind" loading="lazy"><span>Photo</span></div><p><i>14</i><q>Defined dark curls by Jodi Amber</q></p></div>
                    </div>
                </div>
                <span class="psp-as__ctrl">
                    <button type="button" data-book="prev" aria-label="Turn back a page">&#8249;</button>
                    <button type="button" data-book="pause" aria-label="Pause the page turning" aria-pressed="false"><span class="psp-as__pause">II</span><span class="psp-as__play">&#9654;</span></button>
                    <button type="button" data-book="next" aria-label="Turn to the next page">&#8250;</button>
                </span>
                <span class="psp-as__all">View all photos</span>
            </div>
        </div>
    </div>
    <div class="psp-teaser__control">
        <p class="psp-teaser__hint"><span class="psp-teaser__arrow" aria-hidden="true">&#10140;</span> Go on, flick the switch to see it with photos</p>
        <button type="button" class="psp-switch" role="switch" aria-checked="false" data-psp-photos>
            <span class="psp-switch__track"><span class="psp-switch__knob"></span></span>
            <span class="psp-switch__text">Show photos</span>
        </button>
        <p class="psp-teaser__real">See the real site: <a class="kit-text-link" href="https://amberandsilkhair.com" target="_blank" rel="noopener">Amber &amp; Silk<span class="kit-sr-only"> (opens in a new tab)</span></a></p>
    </div>
</div>
<?php }

/** 5. Before and after: drag the handle across an old site to reveal the new one. */
function before_after(): void { ?>
<div class="psp-ba psp-fx" data-psp-ba>
    <div class="psp-ba__frame">
        <div class="psp-ba__old" aria-hidden="true">
            <div class="psp-old__marquee">*** WELCOME TO OUR WEBSITE *** BEST PRICES IN TOWN *** CALL NOW ***</div>
            <div class="psp-old__title">Smith &amp; Sons Building</div>
            <div class="psp-old__cols">
                <div class="psp-old__side">Home<br>About Us<br>Services<br>Gallery<br>Links<br>Guestbook<br>Contact</div>
                <div class="psp-old__main">
                    <p>Click here to read about our company history which started in 1987 when our founder...</p>
                    <p class="psp-old__flash">!! NEW !! Under construction</p>
                    <p>Please phone for a quote. Website best viewed at 800x600.</p>
                    <div class="psp-old__counter">Visitors: 004213</div>
                </div>
            </div>
        </div>
        <div class="psp-ba__new" aria-hidden="true">
            <div class="psp-new__nav"><b>SMITH &amp; SONS</b><i>Projects</i><i>Services</i><i>Contact</i><em>Get a quote</em></div>
            <div class="psp-new__hero"><span>Builders you can trust</span><strong>QUALITY BUILDS, ON TIME</strong><u>Get a free quote</u></div>
            <div class="psp-new__cards"><i>Extensions</i><i>Renovations</i><i>New builds</i></div>
        </div>
        <span class="psp-ba__label psp-ba__label--old">Before</span>
        <span class="psp-ba__label psp-ba__label--new">After</span>
        <span class="psp-ba__handle" aria-hidden="true"><span>&#9664; &#9654;</span></span>
    </div>
    <label class="kit-sr-only" for="psp-ba-range">Slide to compare the old and new website</label>
    <input class="psp-ba__range" id="psp-ba-range" type="range" min="0" max="100" value="50">
</div>
<?php }

/** 3. Dashboard that comes alive: cards slide in, bars grow, a notification pops up. */
function dashboard_demo(): void { ?>
<div class="psp-dash psp-fx" role="img" aria-label="Example dashboard showing bookings, takings, reminders and reviews in one place">
    <div class="psp-dash__top"><b>Your dashboard</b><span>Today</span></div>
    <div class="psp-dash__grid">
        <div class="psp-dash__card"><small>Bookings today</small><strong data-count="14">14</strong></div>
        <div class="psp-dash__card"><small>Takings this week</small><strong data-count="2480" data-prefix="£">£2480</strong></div>
        <div class="psp-dash__card"><small>Reminders sent</small><strong data-count="36">36</strong></div>
        <div class="psp-dash__card"><small>Average review</small><strong>4.9 &#9733;</strong></div>
        <div class="psp-dash__chart">
            <small>Bookings this week</small>
            <div class="psp-dash__bars"><i class="b1"></i><i class="b2"></i><i class="b3"></i><i class="b4"></i><i class="b5"></i><i class="b6"></i><i class="b7"></i></div>
            <div class="psp-dash__days"><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span><span>S</span></div>
        </div>
        <div class="psp-dash__list">
            <small>Next appointments</small>
            <p><b>10:00</b> Sarah J. <em>Cut and colour</em></p>
            <p><b>11:30</b> Tom R. <em>Beard trim</em></p>
            <p><b>13:00</b> Amira K. <em>Blow dry</em></p>
        </div>
    </div>
    <div class="psp-dash__toast"><span>&#10003;</span> New booking: Lucy, Saturday 2pm</div>
</div>
<?php }

/** Gallery of real dashboard screens, click to enlarge (data in includes/dash-gallery.php). */
function dash_gallery(): void {
    $items = require __DIR__ . '/dash-gallery.php';
    $cols = count($items) % 3 === 0 || count($items) > 4 ? 3 : 2; ?>
<div class="kit-grid psp-gallery psp-gallery--<?= $cols ?>">
<?php foreach ($items as $it): $full = '/assets/img/dash/' . $it['img'] . '.jpg'; ?>
    <figure class="kit-card psp-shot">
        <a class="psp-shot__link" href="<?= e($full) ?>" data-psp-zoom data-caption="<?= e($it['title']) ?>" aria-label="Enlarge: <?= e($it['title']) ?>">
            <img src="/assets/img/dash/<?= e($it['img']) ?>-thumb.jpg" alt="Dashboard screen: <?= e($it['title']) ?>" width="960" height="600" loading="lazy">
            <span class="psp-shot__zoom" aria-hidden="true">Click to enlarge</span>
        </a>
        <figcaption>
            <h3 class="kit-h3 kit-card__title"><?= e($it['title']) ?></h3>
            <p><?= e($it['text']) ?></p>
        </figcaption>
    </figure>
<?php endforeach; ?>
</div>
<?php }

/** Little "opens in a new tab" arrow for links to the example websites (they open in a new tab so this site stays open). */
function new_tab_mark(): string
{
    return '<svg class="psp-newtab" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg><span class="kit-sr-only"> (opens in a new tab)</span>';
}
