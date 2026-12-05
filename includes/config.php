<?php
// Site-wide settings. Change these in one place.
return [
    'site_name'      => 'Paul Smith Publications',
    'short_name'     => 'PSP',
    'email'          => 'hello@paulsmithpublications.com',   // shown on the site, receives enquiries
    'from_email'     => 'notifications@paulsmithpublications.com', // sends automatic emails
    'phone_display'  => '07506 287096',
    'phone_link'     => '+447506287096',
    'client_login'   => 'https://tokens.paulsmithpublications.com',
    // "Start your journey now" buttons (Build your own page, website health check). There is no
    // token-buying page yet, so this goes to the contact form; change it here once one exists.
    'buy_tokens_url' => '/contact',
    'budgets'        => ['Under £500', '£500 to £2,000', '£2,000 to £5,000', 'Over £5,000', 'Not sure yet'],
    'services'       => ['Websites', 'Software', 'Dashboards', 'Not sure yet'],
    'heard_about'    => ['LinkedIn', 'Instagram', 'Facebook', 'Google', 'Recommendation', 'Other'],
    'token_packs'    => [
        ['tokens' => 1,  'price' => '£50',    'each' => null],
        ['tokens' => 10, 'price' => '£400',   'each' => '£40 each'],
        ['tokens' => 20, 'price' => '£600',   'each' => '£30 each'],
        ['tokens' => 50, 'price' => '£1,250', 'each' => '£25 each, best value'],
    ],
];
