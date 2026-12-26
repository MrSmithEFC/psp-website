<?php
$config = require __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/price-list.php';
$config['token_packs'] = psp_token_packs($config['token_packs']);
$faq = require __DIR__ . '/includes/faq-data.php';
$qa = [];
foreach ($faq as $items) foreach ($items as [$q, $a]) {
    $qa[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => html_entity_decode(strip_tags($a), ENT_QUOTES, 'UTF-8')]];
}
$page = [
    'title' => 'Questions and answers',
    'description' => 'Answers about tokens, prices, who owns what we build, hosting, support and working with Paul Smith Publications.',
    'nav' => 'faq',
    'schema_type' => 'FAQPage',
    'main_entity' => $qa,
];
require __DIR__ . '/includes/header.php';
page_hero('Questions and answers', 'Good questions, straight answers', 'Tokens, prices, ownership, hosting and support. If yours isn\'t here, just ask.', 'hero.jpg');
?>
<section class="kit-section">
<div class="kit-container kit-container--narrow">
    <div class="kit-faq psp-faq" data-kit-faq-single>
        <?php foreach ($faq as $group => $items): ?>
        <div class="kit-faq__group">
            <h2 class="kit-h3 kit-faq__group-title"><?= e($group) ?></h2>
            <?php foreach ($items as [$q, $a]): ?>
            <details class="kit-faq__item">
                <summary class="kit-faq__q"><?= e($q) ?></summary>
                <div class="kit-faq__a"><p><?= $a ?></p></div>
            </details>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</section>
<?php cta_band(); require __DIR__ . '/includes/footer.php'; ?>
