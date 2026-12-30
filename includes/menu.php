<?php
/**
 * The drop-down panels under the main menu ("mega menu", design A, chosen by
 * Mr Smith 5 Dec 2026): a cream side with icon, name and one line for each
 * page, and a navy side with the free tools and a "Book a consultation" button.
 * Each item: [icon, name, link, one line]. Icons are drawn below.
 */
function psp_menu_icon(string $k): string
{
    // Drawn on a 32 x 32 grid with 2px lines on whole-pixel positions, and shown
    // at exactly 32 x 32 in a navy tile, so every line lands on the screen's
    // pixels and looks crisp (Mr Smith, 5 Dec 2026).
    $paths = [
        'web'   => '<rect x="4" y="5" width="24" height="17" rx="2"/><path d="M4 11h24M11 28h10M16 22v6"/>',
        'code'  => '<path d="M11 9l-7 7 7 7M21 9l7 7-7 7M19 5l-6 22"/>',
        'dash'  => '<rect x="4" y="4" width="10" height="11" rx="1"/><rect x="18" y="4" width="10" height="6" rx="1"/><rect x="18" y="14" width="10" height="14" rx="1"/><rect x="4" y="19" width="10" height="9" rx="1"/>',
        'pack'  => '<path d="M16 3l12 7v12l-12 7-12-7V10z"/><path d="M4 10l12 7 12-7M16 17v12"/>',
        'calc'  => '<rect x="7" y="3" width="18" height="26" rx="2"/><path d="M11 8h10v5H11zM11 18h.01M16 18h.01M21 18h.01M11 23h.01M16 23h.01M21 23h.01"/>',
        'tag'   => '<path d="M5 5h10l12 12-10 10L5 15z"/><circle cx="10.5" cy="10.5" r="2"/>',
        'coin'  => '<circle cx="16" cy="16" r="12"/><circle cx="16" cy="16" r="7"/>',
        'steps' => '<path d="M4 27h7v-6h7v-6h7V8h4"/>',
        'faq'   => '<circle cx="16" cy="16" r="12"/><path d="M12 12a4 4 0 0 1 8 1c0 3-4 3-4 6M16 24h.01"/>',
    ];
    return '<span class="psp-mega__ic"><svg width="32" height="32" viewBox="0 0 32 32" aria-hidden="true" focusable="false" shape-rendering="geometricPrecision"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
        . ($paths[$k] ?? '') . '</g></svg></span>';
}

function psp_mega_items(array $items): void
{
    echo '<ul class="psp-mega__list">';
    foreach ($items as [$icon, $name, $href, $line]) {
        echo '<li><a class="psp-mega__item" href="' . e($href) . '">' . psp_menu_icon($icon)
            . '<span class="psp-mega__txt"><span class="psp-mega__name">' . e($name) . '</span>'
            . '<span class="psp-mega__line">' . e($line) . '</span></span></a></li>';
    }
    echo '</ul>';
}

function psp_mega_menu(string $id, string $label, array $items, string $sideLabel = '', array $sideItems = [], string $more = ''): void
{
    $zig = '<svg class="psp-mega__zig" viewBox="0 0 120 8" aria-hidden="true" focusable="false"><path d="M0 4 L6 1 L12 7 L18 1 L24 7 L30 1 L36 7 L42 1 L48 7 L54 1 L60 7 L66 1 L72 7 L78 1 L84 7 L90 1 L96 7 L102 1 L108 7 L114 1 L120 4" fill="none" stroke="currentColor" stroke-width="1"/></svg>';
    $wide = count($items) > 2 ? ' psp-mega--wide' : '';
    echo '<div class="kit-nav__sub psp-mega' . $wide . '" id="' . e($id) . '">';
    echo '<div class="psp-mega__main"><p class="psp-mega__label">' . e($label) . '</p>' . $zig;
    psp_mega_items($items);
    if ($more !== '') echo '<p class="psp-mega__more">' . $more . '</p>';
    echo '</div><div class="psp-mega__side">';
    if ($sideItems) {
        echo '<p class="psp-mega__label">' . e($sideLabel) . '</p>' . $zig;
        psp_mega_items($sideItems);
    }
    echo '<p class="psp-mega__foot">Not sure where to start? We\'ll talk it through with you, free.</p>'
        . '<a class="kit-btn kit-btn--small psp-mega__btn" href="/contact">Book a consultation</a>';
    echo '</div></div>';
}
