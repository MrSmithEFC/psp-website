<?php
// Site-wide settings. Change these in one place.
return [
    // ---- Business details: ONE place for name, email and phone. Pages, footer,
    // contact page, search-engine data (schema) and llms.txt all read from here.
    'site_name'      => 'Paul Smith Publications',
    'short_name'     => 'PSP',
    'brand_title'    => 'PSP | Paul Smith Publications', // lead with PSP (Mr Smith 17 Dec): browser tabs, sharing cards, search results
    'founder'        => 'Paul Smith',
    'founder_role'   => 'Business systems architect',
    'site_url'       => 'https://paulsmithpublications.com',   // the real address, used for search engines
    'area_served'    => 'United Kingdom',
    'email'          => 'enquiries@paulsmithpublications.com', // shown on the site, receives enquiries, reply-to on automatic emails
    'from_email'     => 'notifications@paulsmithpublications.com', // sends automatic emails
    'phone_display'  => '07506 287096',
    'phone_link'     => '+447506287096',
    'show_phone'     => false,   // false hides the phone number on every page (shows "Book a free call" instead)
    'phone_in_schema'=> false,   // false keeps the phone out of the search-engine data
    // Only these addresses are shown to search engines. Everywhere else (the preview site)
    // gets "noindex" and a robots.txt that says keep out, so Google never lists the preview.
    'live_hosts'     => ['paulsmithpublications.com', 'www.paulsmithpublications.com'],
    // "Client login" shows a coming-soon page for now (his choice 2026-12-20). Later: clients sign in to their own dashboard.
    'client_login'   => '/client-login',
    // "Start your journey now" buttons (Build your own page, website health check). There is no
    // token-buying page yet, so this goes to the contact form; change it here once one exists.
    'buy_tokens_url' => '/contact',
    'budgets'        => ['Under £500', '£500 to £2,000', '£2,000 to £5,000', 'Over £5,000', 'Not sure yet'],
    'services'       => ['Websites', 'Software', 'Dashboards', 'Not sure yet'],
    // "How did you hear about us?": answer sent to the dashboard (it knows these words: ContactOrigins::HEARD) => words on the button
    'heard_about'    => ['Instagram' => 'Instagram', 'X (Twitter)' => 'X (Twitter)', 'Google' => 'Google', 'Facebook' => 'Facebook',
        'LinkedIn' => 'LinkedIn', 'Recommendation' => 'A friend or someone I know', 'Other' => 'Somewhere else'],
    // ---- Visitor Counter (Mr Smith 25 Dec 2026): counts visits, time on each page and the Build your own steps, on his own
    // dashboard. No cookies, daily totals only. Counts nothing until this website is added there. '' switches it off.
    'visitor_counter' => 'https://studio.paulsmithpublications.com/psp-visits.js',
    // ---- PSP's ONE master price list (2026-12-14): lives in the Price list on Mr Smith's own dashboard.
    // The estimator and the /prices page read it from this address (checked about once an hour) and keep
    // their last copy if it can't be reached. includes/price-list-snapshot.json is the copy of last resort.
    // Empty '' = use only the snapshot and the figures below.
    'price_feed_url' => 'https://studio.paulsmithpublications.com/prices/feed.json',
    // "What do you do?" job list on the forms (Mr Smith 16 Dec 2026): read from his dashboard the same way as the
    // prices (copy kept for an hour; includes/job-types-snapshot.json if it can't be reached). '' = snapshot only.
    'job_types_feed_url' => 'https://studio.paulsmithpublications.com/job-types/feed.json',
    // Token packs: set in the "Token packs" box on his dashboard (Services & prices) and read with the price list.
    // These are only used until the dashboard has sent some.
    'token_packs'    => [
        ['tokens' => 1,  'price' => '£50',    'each' => null],
        ['tokens' => 10, 'price' => '£400',   'each' => '£40 each'],
        ['tokens' => 20, 'price' => '£600',   'each' => '£30 each'],
        ['tokens' => 50, 'price' => '£1,250', 'each' => '£25 each, best value'],
    ],
    // ---- Savings calculator (/savings): typical UK small-business monthly prices, rounded.
    // Visitors can change each amount to match their own bills.
    'savings_tools'  => [
        ['name' => 'Website builder and hosting', 'eg' => 'Wix, Squarespace', 'monthly' => 20],
        ['name' => 'Email marketing', 'eg' => 'Mailchimp, Brevo', 'monthly' => 25],
        ['name' => 'Online booking and appointments', 'eg' => 'Calendly, Fresha, Acuity', 'monthly' => 25],
        ['name' => 'Customer records (CRM)', 'eg' => 'HubSpot, Pipedrive', 'monthly' => 30],
        ['name' => 'Invoices and quotes', 'eg' => 'invoicing apps', 'monthly' => 20],
        ['name' => 'Online forms and surveys', 'eg' => 'Typeform, Jotform', 'monthly' => 25],
        ['name' => 'Social media scheduling', 'eg' => 'Buffer, Hootsuite', 'monthly' => 20],
        ['name' => 'Online shop', 'eg' => 'Shopify, Etsy fees', 'monthly' => 25],
        ['name' => 'Live chat and help desk', 'eg' => 'Tidio, Zendesk', 'monthly' => 20],
        ['name' => 'Tasks and projects', 'eg' => 'Trello, Asana, Monday', 'monthly' => 15],
        ['name' => 'E-signatures', 'eg' => 'DocuSign', 'monthly' => 15],
        ['name' => 'Reviews and reputation', 'eg' => 'review platforms', 'monthly' => 30],
        ['name' => 'Memberships and loyalty', 'eg' => 'loyalty card apps', 'monthly' => 30],
    ],
    // ---- "What we replace" (Software page). Plain-text names only: no logos, nothing negative.
    // When prices are re-checked, change replaces_checked and the figures in replaces_example.
    'replaces_checked' => 'December 2026',
    'replaces'       => [
        'Bookings and clients' => [
            ['addon' => 'Bookings', 'instead' => 'Fresha, Booksy, Square Appointments, Acuity, Setmore, Calendly'],
            ['addon' => 'Appointment reminders', 'instead' => 'the paid text and email reminders in booking apps'],
            ['addon' => 'Clients & contacts', 'instead' => 'HubSpot, Zoho CRM, client record cards'],
            ['addon' => 'Enquiry inbox', 'instead' => 'Zendesk, Freshdesk, a shared email inbox'],
            ['addon' => 'Client portal', 'instead' => 'SuiteDash, Clinked'],
            ['addon' => 'Renewal reminders', 'instead' => 'calendar alerts and reminder spreadsheets'],
        ],
        'Marketing and sales' => [
            ['addon' => 'Email campaigns', 'instead' => 'Mailchimp, Brevo, MailerLite, Kit, Klaviyo'],
            ['addon' => 'Reviews', 'instead' => 'Trustpilot, Feefo, Birdeye'],
            ['addon' => 'Gift cards', 'instead' => 'Giftpro, paper gift vouchers'],
            ['addon' => 'Vouchers & offers', 'instead' => 'discount-code features in booking and shop apps'],
            ['addon' => 'Sales pipeline', 'instead' => 'Pipedrive, HubSpot Sales'],
            ['addon' => 'Online shop', 'instead' => 'Shopify, Wix eCommerce, Etsy'],
        ],
        'Money' => [
            ['addon' => 'Quotes & estimates', 'instead' => 'PandaDoc, Quotient'],
            ['addon' => 'Invoices & payments', 'instead' => 'FreshBooks, Invoice Ninja, Zoho Invoice'],
            ['addon' => 'Cashbook (money in & out)', 'instead' => 'money spreadsheets'],
            ['addon' => 'Expenses & receipts', 'instead' => 'Dext, Expensify, Hubdoc'],
            ['addon' => 'Accountant export pack', 'instead' => 'hours of copying figures out for your accountant'],
            ['addon' => 'Products & stock', 'instead' => 'Sortly, inFlow'],
        ],
        'Team and paperwork' => [
            ['addon' => 'Forms and surveys', 'instead' => 'Jotform, Typeform, SurveyMonkey, Google Forms'],
            ['addon' => 'E-signatures', 'instead' => 'DocuSign, Adobe Acrobat Sign, PandaDoc'],
            ['addon' => 'File sharing', 'instead' => 'WeTransfer, Dropbox'],
            ['addon' => 'Job management', 'instead' => 'Tradify, Jobber, ServiceM8'],
            ['addon' => 'Time tracking', 'instead' => 'Harvest, Toggl Track, Clockify'],
            ['addon' => 'Tasks & task boards', 'instead' => 'Trello, Asana, Monday.com, Todoist'],
            ['addon' => 'Checklists', 'instead' => 'paper checklists and checklist apps'],
            ['addon' => 'Notes & how-to guides', 'instead' => 'Notion, Evernote'],
        ],
    ],
    // Savings example on the Software page: published UK prices, monthly, before VAT.
    'replaces_example' => [
        'title' => 'A salon with three stylists',
        'lines' => [
            ['what' => 'Bookings and reminders', 'service' => 'Fresha Team plan, 3 stylists at £9.95 each', 'monthly' => 29.85],
            ['what' => 'Expenses and receipts', 'service' => 'Dext Prepare, £290 a year', 'monthly' => 24.17],
            ['what' => 'Email campaigns', 'service' => 'Mailchimp Essentials, up to 500 contacts', 'monthly' => 10.07],
            ['what' => 'Consent forms signed online', 'service' => 'DocuSign Personal', 'monthly' => 9.00],
        ],
    ],
    // Home page "What we replace" strip (Mr Smith's yes, 17 Dec 2026): which add-ons from 'replaces' to show.
    'home_swaps'     => ['Bookings', 'Email campaigns', 'Reviews', 'Invoices & payments', 'E-signatures', 'Tasks & task boards'],
    // Home page "Our first client" story. The quote only shows once 'quote' is filled in
    // (Mr Smith is asking Jodi for one in her own words; never make one up).
    'first_client'   => [
        'name'  => 'Amber & Silk Hair Extensions',
        'url'   => 'https://amberandsilkhair.com',
        'quote' => '',
        'quote_by' => 'Jodi Amber, Amber & Silk',
    ],
    // ---- Token estimator (/estimate): rough token ranges [low, high] for each answer.
    // A starting guide for Paul to adjust; the written plan always gives the real figure.
    // Token estimator (/estimate). 'tokens' are the fallback; the row with the same 'key' on the master
    // price list (Mr Smith's dashboard) wins, so change prices THERE, not here.
    // Add-on picks saving: the same rule as Settings > Add-on picks saving on Mr Smith's dashboard
    // ("bag of sweets": take 3 or more add-ons at once and save 10%, rounded up to whole tokens).
    'addon_picks'    => ['percent' => 10, 'min' => 3],
    'estimator'      => [
        'website'   => ['label' => 'How big is the website?', 'options' => [
            ['label' => 'Small: up to 5 pages', 'key' => 'site-small', 'tokens' => [8, 14]],
            ['label' => 'Medium: 6 to 12 pages', 'key' => 'site-medium', 'tokens' => [14, 24]],
            ['label' => 'Large: 13 pages or more', 'key' => 'site-large', 'tokens' => [24, 40]],
        ]],
        'website_extras' => ['label' => 'Does it need any of these?', 'options' => [
            ['label' => 'Online booking', 'key' => 'extra-booking', 'tokens' => [4, 8]],
            ['label' => 'An online shop', 'key' => 'extra-shop', 'tokens' => [10, 20]],
            ['label' => 'Customer log in', 'key' => 'extra-login', 'tokens' => [6, 12]],
            ['label' => 'News or blog', 'key' => 'extra-blog', 'tokens' => [2, 4]],
        ]],
        'software'  => ['label' => 'How much software?', 'options' => [
            ['label' => 'One simple tool', 'key' => 'software-simple', 'tokens' => [12, 24]],
            ['label' => 'A few connected tools', 'key' => 'software-few', 'tokens' => [30, 60]],
            ['label' => 'A complete system', 'key' => 'software-complete', 'tokens' => [60, 120]],
        ]],
        // Dashboard (his decision 16 Dec 2026): the Core dashboard, then each add-on they tick at its own price
        // (add-ons come from the 'Dashboard add-ons' rows of the master price list).
        'dashboard' => ['label' => 'Your dashboard', 'options' => [
            ['label' => 'Core dashboard', 'key' => 'dashboard-core', 'tokens' => [20, 20]],
        ]],
        'content'   => ['label' => 'Are your words and photos ready?', 'options' => [
            ['label' => 'Yes, all ready', 'tokens' => [0, 0]],
            ['label' => 'Some of them', 'key' => 'content-some', 'tokens' => [2, 6]],
            ['label' => 'No, we\'ll need help', 'key' => 'content-all', 'tokens' => [6, 12]],
        ]],
        'move'      => ['label' => 'Is there information to move across?', 'options' => [
            ['label' => 'No, starting fresh', 'tokens' => [0, 0]],
            ['label' => 'Some: a list or a spreadsheet', 'key' => 'move-some', 'tokens' => [2, 6]],
            ['label' => 'Lots, from several systems', 'key' => 'move-lots', 'tokens' => [6, 14]],
        ]],
    ],
];
