<?php
$page = ['title' => 'Privacy notice', 'description' => 'How Paul Smith Publications uses your information.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
page_hero('Legal', 'Privacy notice', 'How we use the information you give us.');
legal_page('This notice explains what information we collect through this website, how we use it, and your rights.', [
    'Who we are' => 'Paul Smith Publications ("we") runs this website. You can contact us at <a class="kit-text-link" href="mailto:' . e($config['email']) . '">' . e($config['email']) . '</a> or ' . e($config['phone_display']) . '.',
    'What we collect' => 'When you use our enquiry form we collect your name, email address, and anything else you choose to give us: phone number, business name, the services you\'re interested in, a rough budget and your message.',
    'Build your own' => 'If you use our Build your own page, we also collect your current website address and a record of the permission you gave (the wording, the date and time, and your internet (IP) address), so we can show that we were allowed to read your website and use its words and images. Claude, an AI assistant made by Anthropic, reads the public pages of your website to help make your preview and review. Your choice of example website is also remembered in your browser so it is still there when you come back.',
    'How we use it' => 'Only to reply to your enquiry and arrange your consultation. If you become a client, we use your details to deliver the work and run your client account. We do not sell your information or use it for unrelated marketing.',
    'How long we keep it' => 'Enquiries that don\'t lead to work are deleted within 12 months. Client records are kept for as long as the law requires for business records.',
    'Your rights' => 'You can ask to see, correct or delete the information we hold about you by emailing us. You can also complain to the Information Commissioner\'s Office (ico.org.uk).',
    'Cookies' => 'This website uses one essential cookie to keep the enquiry form secure. It does not use tracking or advertising cookies.',
]);
require __DIR__ . '/includes/footer.php';
