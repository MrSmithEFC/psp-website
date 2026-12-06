<?php
$page = ['title' => 'Privacy notice', 'description' => 'How Paul Smith Publications collects, uses and protects your information, and your rights.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
page_hero('Legal', 'Privacy notice', 'How we use the information you give us.');
legal_page('This notice explains what information we collect through this website, how we use it, and your rights.', [
    'Who we are' => 'Paul Smith Publications ("we") runs this website. You can contact us at <a class="kit-text-link" href="mailto:' . e($config['email']) . '">' . e($config['email']) . '</a>' . (!empty($config['show_phone']) ? ' or ' . e($config['phone_display']) : '') . '.',
    'What we collect' => 'When you use our enquiry form we collect your name, email address, and anything else you choose to give us: phone number, business name, the services you\'re interested in, a rough budget, how you heard about us and your message.',
    'Build your own' => 'If you use our Build your own page, we also collect your current website address and a record of the permission you gave (the wording, the date and time, and your internet (IP) address), so we can show that we were allowed to read your website and use its words and images. Claude, an AI assistant made by Anthropic, reads the public pages of your website to help make your preview and review. Your choice of example website is also remembered in your browser so it is still there when you come back.',
    'How we use it' => 'Only to reply to your enquiry and arrange your consultation. If you become a client, we use your details to deliver the work and run your client account. We do not sell your information or use it for unrelated marketing.',
    'How long we keep it' => 'Enquiries that don\'t lead to work are deleted within 12 months. Client records are kept for as long as the law requires for business records.',
    'Your rights' => 'You can ask to see, correct or delete the information we hold about you by emailing us. You can also complain to the Information Commissioner\'s Office (ico.org.uk).',
    'How you found us' => 'So we know which of our adverts and posts are working, your browser notes the first page you opened on this visit, the website or advert link that brought you here (for example a LinkedIn or Google advert) and when. It is kept only in your browser, in a store that empties when you close the tab, holds nothing that identifies you, and is only sent to us if you send an enquiry, alongside it. It is not used if your browser sends a "do not track" or Global Privacy Control signal. If you would rather we did not know, turn on either signal in your browser, or tell us in your message and we will delete it.',
    'Cookies' => 'This website uses one essential cookie to keep the enquiry form secure. It does not use tracking or advertising cookies.',
]);
require __DIR__ . '/includes/footer.php';
