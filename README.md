# Paul Smith Publications website

The public website for paulsmithpublications.com: Websites, Software, Dashboards, the Package, How it works, About and Contact.

The Dashboards page opens with the dashboards' own tagline, **You see it your way. We organise it. Your way.** (Mr Smith's words, 24 Dec 2026). It sits beside the main PSP headline and doesn't replace it.

Plain PHP pages, one stylesheet, no database and no build step.

## What's where

| Path | What it is |
| --- | --- |
| `includes/config.php` | Email, phone, client login link, token prices, budget options. Change details here. |
| `includes/header.php`, `includes/footer.php` | Menu and footer shared by every page |
| `*.php` in the root | One file per page (`websites.php` is served at `/websites`) |
| `contact.php` | Enquiry form. Sends to hello@, with an automatic thank-you from notifications@ |
| `assets/css/kit-theme.css` | PSP layout kit theme: every colour, font and spacing as `--kit-…` variables (slate navy `#24344F`, cream `#F3EEDC`) |
| `assets/css/kit.css`, `assets/js/kit.js` | PSP layout kit layouts and small script. Leave unchanged so a newer kit can be dropped in |
| `assets/css/site.css` | PSP's own small additions on top of the kit (loaded last) |
| `assets/img/` | Photos and favicon |
| `.htaccess` | Clean addresses, https, blocks the `includes` folder |

## Putting it on the preview site (cPanel)

1. In cPanel, open **Git Version Control** and choose **Create**.
2. Turn on **Clone a Repository** and paste the repository's clone address.
3. Set **Repository Path** to the preview site's folder (the document root of `preview.paulsmithpublications.com`, shown under **Domains**).
4. Choose the branch to show and press **Create**. To update later, open the repository there and press **Update from Remote**.

The site needs PHP 8.1 or newer and the PHP `mail()` function, which cPanel provides. The `notifications@` and `hello@` mailboxes must exist.

## Try it on a computer

```
php -S localhost:8000 router.php
```

Then open http://localhost:8000. Emails are not sent from a local computer unless it has mail set up.

## Build your own page: instant previews (optional)

`/build-your-own` lets a visitor pick an example (step 1), see the dashboard in its colours (step 2)
and send their current website (step 3). Every request is emailed to hello@ as a lead.

For the instant preview, create this file in the hosting HOME folder, one level ABOVE the website
folder (so it is never public and never in Git or an upload zip):

    psp-website-secrets.php
    <?php return ['anthropic_api_key' => 'PASTE KEY HERE', 'preview_daily_limit' => 40, 'preview_per_visitor' => 3];

Without it the page still works; visitors are told their preview will be made by hand.
Daily counts are kept in `psp-website-data/` beside it (created automatically, no IP addresses stored).

## Visitor Counter (25 Dec 2026)

Visits, time on each page and the Build your own steps are counted on Mr Smith's own dashboard (Visitor Counter add-on):
no cookies, daily totals only. The line of code is in `includes/header.php`, the address in `config.php` (`visitor_counter`,
empty = off). Nothing is counted until `preview.paulsmithpublications.com` is added there under Websites counted. At launch,
change that address there to `paulsmithpublications.com`: the figures carry on. Steps are sent by `step()` in `assets/js/build.js`. The words and the "Don't count my visits" button
are on `/privacy`. Since 28 Dec 2026 the
counter also adds up how many visitors from each place send an enquiry (steps named "Sent ...": the contact page's thank-you, and Build
your own). The website itself keeps and sends nothing about where somebody came from, only their own answer to "How did you hear about
us?" (`includes/lead-source.php`). Don't add referrer, UTM or advert details to an enquiry: that needs the visitor's permission first.
The 250 example websites have their own files and aren't counted.

## Professions first

Visitors find examples by profession. Every profession has a page: `/websites-for/plumber` (`websites-for.php`).
Example numbers, folders and addresses are unchanged. Before building an upload, refresh the list and check it:

    python3 scripts/update-professions.py
    php scripts/check-professions.php
