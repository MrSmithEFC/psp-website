<?php
$page = ['title' => 'Terms', 'description' => 'Terms for working with Paul Smith Publications: consultations, written plans, tokens, estimates, refunds and ownership.', 'nav' => ''];
require __DIR__ . '/includes/header.php';
page_hero('Legal', 'Terms', 'How consultations, plans and tokens work when you work with us.');
legal_page('These terms cover consultations, plans, tokens and ownership of the work we do for you.', [
    'Consultations and plans' => 'Your first consultation is free and you are under no obligation. After it we send a written plan with an estimate in tokens. Work starts only when you have accepted the plan and bought tokens.',
    'Tokens' => 'One token is 30 minutes of work. The minimum charge for any piece of work is 1 token. Time is totalled per project each day and rounded up to the next 30 minutes, so several small jobs on the same project in one day share that minimum. Tokens are bought in advance, last 12 months from purchase, and the oldest tokens are used first. We will email you before your balance runs low.',
    'Estimates' => 'Token estimates are our best judgement at the time of the plan. If the work changes or turns out larger than expected, we will tell you before using more tokens than planned.',
    'Refunds' => 'Tokens are not refunded through your client account. If something has gone wrong, please contact us and we will put it right.',
    'AI tools' => 'We may use AI tools to help cut down the token time you pay for. Every change is still checked and approved by us before it goes live.',
    'Ownership' => 'Your words, photos, logo and customer records always belong to you. Once paid for, so do the words, pictures and pages we make only for you. Our website designs, dashboard and add-ons stay ours, and they are yours to use with no end date. We always host the dashboard and add-ons ourselves, so you can use them for as long as their hosting is paid for, and we do not hand over a copy of the software. If you would like something kept only for you, we will agree it in your written plan before we start. Our other products, such as PSP Tokens, are yours to use while you are our client.',
]);
require __DIR__ . '/includes/footer.php';
