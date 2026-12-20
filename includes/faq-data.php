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
        ['How is my time counted?', 'The minimum charge for any piece of work is 1 token. Time is added up for each project every day and rounded up to the next 30 minutes, so several small jobs on the same project in one day share that minimum. You get a summary email every evening showing what was done and the tokens used.'],
        ['Do tokens run out?', 'Tokens last 12 months from the day you buy them, and the oldest are always used first. We will remind you before any are due to run out.'],
        ['What happens if I run low?', 'We email you when your balance is getting low, so you can top up before work needs to pause.'],
        ['Can I get a refund?', 'Tokens are not refunded through your client account. If something has gone wrong, please contact us and we will put it right.'],
    ],
    'Ownership' => [
        ['Who owns what you build?', 'You do. Once paid for, your website content and the software built specifically for you belong to you. Our own products, such as our token system, are licensed to you rather than sold outright.'],
        ['What if I want to move on?', 'Because the work belongs to you, you can take it with you. We will help you move it to its new home.'],
        ['Will I be locked into monthly subscriptions?', 'No. The point of a system built for you is that you stop renting your business back each month. You will still have modest running costs such as hosting, and we will set those out clearly in your plan.'],
    ],
    'Working together' => [
        ['Is the first consultation really free?', 'Yes. It is a phone or video call, whichever suits you, and there is no obligation. You will come away with a clearer picture of what is possible.'],
        ['Who will I be working with?', 'Every system is designed by Paul Smith and built by our team, with Paul overseeing every stage. You have one point of contact throughout.'],
        ['Do you use AI tools?', 'We may use AI tools to help cut down the token time you pay for. Every change is still checked and approved by us before it goes live.'],
        ['How long does a project take?', 'It depends on what you need. Your written plan sets out the work in stages, so you know what comes first and can see progress every day.'],
        ['Can I start with just one part?', 'Yes. You can start with a website, software or a dashboard and add the others later. We plan it so they join up when you do.'],
        ['Do you work with businesses outside your area?', 'Yes. We are based in the UK and work with businesses across the country by phone and video call.'],
    ],
    'Hosting, support and privacy' => [
        ['Where will my website live?', 'Our websites are hosted on UK servers. If you already have hosting you are happy with, we can talk about using that instead.'],
        ['Do you look after it afterwards?', 'Yes. We stay with you, improving what we have built and adding features as your business grows, using tokens in the same clear way.'],
        ['Is my information safe with you?', 'This website is hosted in the UK and uses no tracking cookies. We only use the details you send us for the reason you sent them. Read more in our <a class="kit-text-link" href="/privacy">privacy notice</a>.'],
    ],
];
