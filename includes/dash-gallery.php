<?php
/**
 * Dashboard examples gallery (Dashboards page).
 * As the dashboard grows, add a new screen here: put {name}.jpg (1920x1200) and
 * {name}-thumb.jpg (960x600) in assets/img/dash/. Keep rows of 3 (or 2).
 * Screens show sample data only. Refreshed 7 Dec 2026 with the new home page.
 * The three charcoal ones (30 Dec 2026) use the charcoal dark mode of the dashboard's Red & white look: page #1F2023, cards #2A2B2F.
 * Order: light, dark, light, dark... so no two dark screens touch (Mr Smith's wish, 30 Dec 2026). On tablets (rows of 2)
 * site.css swaps every other pair to keep it so. Keep that pattern when adding a screen.
 * The phone screen always stays last (Mr Smith's wish).
 * Captions name the colours in words (never colour alone).
 */
return [
    ['img' => 'day',           'title' => 'Your day at a glance', 'text' => 'The six things you check every day come first: appointments, money in, enquiries, things to do, money owed and your review score.'],
    ['img' => 'garage-charcoal',  'title' => 'A garage\'s jobs',      'text' => 'Every job on its own card: whose it is, when, where and how it\'s going. In a charcoal grey and red look.'],
    ['img' => 'diary',         'title' => 'Today in the diary',   'text' => 'Everyone\'s appointments on one line each, with a Now marker, so you can see the whole day in a second.'],
    ['img' => 'money-dark',    'title' => 'Money and enquiries',  'text' => 'Money in and out for the last 12 months, and where your new enquiries come from. Shown here in Dark mode.'],
    ['img' => 'busiest-plum',  'title' => 'Your busiest times',   'text' => 'Which days and hours are busiest, with the number written in every square, plus your top services. In a plum and dusty rose look.'],
    ['img' => 'kitchen-charcoal', 'title' => 'A restaurant\'s month', 'text' => 'Money in, money out and bookings, each compared with the month before. In a charcoal grey and warm gold look.'],
    ['img' => 'builder',       'title' => 'A builder\'s dashboard', 'text' => 'No appointments? You see jobs on the go and what\'s ready to invoice instead. In a forest green and copper look.'],
    ['img' => 'dark',          'title' => 'Light or Dark',        'text' => 'One press switches between Light and Dark: navy with cream text and brass gold edges, easy on the eyes at night.'],
    ['img' => 'builder-money', 'title' => 'Charts that match you', 'text' => 'Your dashboard takes the colours of the website example you pick, so everything matches.'],
    ['img' => 'gym-charcoal',     'title' => 'A gym\'s team roster',  'text' => 'Who\'s working, when, and how many hours, with a gentle warning if someone has too many. In a charcoal grey and sky blue look.'],
    ['img' => 'reviews-team',  'title' => 'Reviews and your team', 'text' => 'What customers say, star by star, and how each person in your team is doing this month.'],
    ['img' => 'phone',         'title' => 'On your phone',        'text' => 'The same dashboard, made for your phone, in Light or Dark, so you can run things on the go.'],
];
