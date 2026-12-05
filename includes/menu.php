<?php
/**
 * The drop-down panels under the main menu ("mega menu", design A, chosen by
 * Mr Smith 5 Dec 2026): a cream side with icon, name and one line for each
 * page, and a navy side with the free tools and a "Book a consultation" button.
 * Each item: [icon, name, link, one line]. Icons are drawn below.
 */
function psp_menu_icon(string $k): string
{
    $paths = [
        'web'   => '<rect x="3" y="4" width="18" height="14" rx="1.5"/><path d="M3 8h18M8 21h8M12 18v3"/>',
        'code'  => '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>',
        'dash'  => '<rect x="3" y="3" width="8" height="10" rx="1"/><rect x="13" y="3" width="8" height="6" rx="1"/><rect x="13" y="11" width="8" height="10" rx="1"/><rect x="3" y="15" width="8" height="6" rx="1"/>',
        'pack'  => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
        'calc'  => '<rect x="5" y="3" width="14" height="18" rx="1.5"/><path d="M8 7h8M8.5 12h1M11.5 12h1M14.5 12h1M8.5 15.5h1M11.5 15.5h1M14.5 15.5h1M8.5 18h1M11.5 18h4"/>',
        'coin'  => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="5.5"/><path d="M12 9.5v5M10.5 11h3"/>',
        'steps' => '<path d="M4 20h4v-4h4v-4h4V8h4"/><circle cx="20" cy="5" r="1.5"/>',
        'faq'   => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.3-1 .9-1 1.7M12 17h.01"/>',
    ];
    return '<span class="psp-mega__ic"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">'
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
