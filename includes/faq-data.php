<?php
// Questions and answers for /faq. Also used for the search-engine FAQ data and llms.txt,
// so change an answer here and it changes everywhere. Answers may hold simple links.
/** @var array $config */
$packs = implode(', ', array_map(fn($p) => $p['tokens'] . ' token' . ($p['tokens'] > 1 ? 's' : '') . ' for ' . $p['price'], $config['token_packs']));

return [
    'Tokens and prices' => [
        ['What is a token?', 'One token is 30 minutes of work. You buy tokens in advance, and they are used as we work on your project. You can see every token used in your client account.'],
        ['How much do tokens cost?', 'Larger packs cost less per token: ' . $packs . '. We are not VAT registered, so there is no VAT to add.'],
        ['How many tokens will my project need?', 'After your free consultation we send a written plan with every part estimated in tokens, so you know before anything starts. For a rough idea now, try our <a class="kit-text-link" href="/estimate">token estimator</a>.'],
        ['How is my time counted?', 'The minimum charge for any piece of work is 1 token. Time is added up for each project every day and rounded up to the next 30 minutes, so several small jobs on the same project in one day share that minimum. On any day we use your tokens, you get a summary email that evening showing what was done and the tokens used.'],
        ['Do tokens run out?', 'Tokens last 12 months from the day you buy them, and the oldest are always used first. We will remind you before any are due to run out.'],
        ['What happens if I run low?', 'We email you when your balance is getting low, so you can top up before work needs to pause.'],
        ['Can I get a refund?', 'Tokens are not refunded through your client account. If something has gone wrong, please contact us and we will put it right.'],
    ],
    'Ownership' => [
        ['Who owns what you build?', 'Your words, photos, logo and customer records are always yours. Once paid for, so are the words, pictures and pages we make only for you. Our website designs, dashboard and add-ons are made for many businesses, so they stay ours, but they are yours to use forever. No monthly software subscriptions. You just pay for hosting. We host every dashboard ourselves and look after it for you, so there is no software for you to look after and we do not hand over a copy of it. If you would like something kept only for you, tell us before we start and we will agree it in your plan.'],
        ['What if I want to move on?', 'You can take your website and your customer records with you, and we can help you move them to their new home using tokens. Your dashboard and add-ons stay with us, because we host them, but you can carry on using them for as long as you pay for the hosting. If you would rather stop, we will give you a copy of your records.'],
        ['Will I be locked into monthly subscriptions?', 'No. The point of a system built for you is that you stop renting your business back each month. Your dashboard and add-ons are bought once and you just pay for hosting. Your plan sets out that and any other running costs, such as text messages or card fees.'],
    ],
    'Working together' => [
        ['Is the first consultation really free?', 'Yes. It is a phone or video call, whichever suits you, and there is no obligation. You will come away with a clearer picture of what is possible.'],
        ['Who will I be working with?', 'Every system is designed by Paul Smith and built by us, with Paul overseeing every stage. You have one point of contact throughout.'],
        ['Do you use AI tools?', 'We may use AI tools to help cut down the token time you pay for. Every change is still checked and approved by us before it goes live.'],
        ['How long does a project take?', 'It depends on what you need. Your written plan sets out the work in stages, so you know what comes first and can see progress every day.'],
        ['Can I start with just one part?', 'Yes. You can start with a website, software or a dashboard and add the others later. We plan it so they join up when you do.'],
        ['Do you work with businesses outside your area?', 'Yes. We are based in the UK and work with businesses across the country by phone and video call.'],
    ],
    'Hosting, support and privacy' => [
        ['Where will my website live?', 'Our websites are hosted on UK servers. If you already have hosting you are happy with, we can talk about using that for your website instead. Dashboards and add-ons are always hosted by us, so we can look after them properly.'],
        ['Do you look after it afterwards?', 'Yes. We stay with you, improving what we have built and adding features as your business grows, using tokens in the same clear way.'],
        ['Is my information safe with you?', 'This website is hosted in the UK and uses no tracking cookies. We only use the details you send us for the reason you sent them. Read more in our <a class="kit-text-link" href="/privacy">privacy notice</a>.'],
    ],
];
