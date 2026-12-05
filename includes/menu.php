<?php
/**
 * The drop-down panels under the main menu ("mega menu", design A, chosen by
 * Mr Smith 5 Dec 2026): a cream side with icon, name and one line for each
 * page, and a navy side with the free tools and a "Book a consultation" button.
 * Each item: [icon, name, link, one line]. Icons are drawn below.
 */
function psp_menu_icon(string $k): string
{
    // Drawn on a 24 x 24 grid with 2px lines on whole-pixel positions, and shown
    // at exactly 24 x 24, so every line lands on the screen's pixels (crisp).
    $paths = [
        'web'   => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M3 9h18M8 21h8M12 17v4"/>',
        'code'  => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/>',
        'dash'  => '<rect x="3" y="3" width="7" height="8" rx="1"/><rect x="14" y="3" width="7" height="4" rx="1"/><rect x="14" y="11" width="7" height="10" rx="1"/><rect x="3" y="15" width="7" height="6" rx="1"/>',
        'pack'  => '<path d="M12 2l9 5v10l-9 5-9-5V7z"/><path d="M3 7l9 5 9-5M12 12v10"/>',
        'calc'  => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M8 6h8v4H8zM9 14h.01M12 14h.01M15 14h.01M9 18h.01M12 18h.01M15 18h.01"/>',
        'coin'  => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/>',
        'steps' => '<path d="M3 20h5v-5h5v-5h5V5h3"/>',
        'faq'   => '<circle cx="12" cy="12" r="9"/><path d="M9 9a3 3 0 0 1 6 1c0 2-3 2-3 4M12 18h.01"/>',
    ];
    return '<span class="psp-mega__ic"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false" shape-rendering="geometricPrecision"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'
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
