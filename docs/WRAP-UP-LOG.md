# PSP Website: wrap-up log

A short record written each time Mr Smith says "wrap up". Newest first.
The live preview site is built from branch claude/project-thread-fymgae (PR 3), packaged with scripts/make-uploads.sh.

## Sunday 27 December 2026

- No code changes today. The preview site is still 57fa6ea, which is the next CHANGES zip base.
- The website's enquiries now sit in a Leads page of their own on his dashboard, just above Contacts. The dashboard also has a Website link that opens the address in its Settings > Leads: change that at launch, along with the places listed under 25 December.
- Still open: PR 3 and PR 16; the ownership wording listed under 24 December; the small examples finishing-touches zip; his read-through of every page.

## Saturday 26 December 2026

- Uploaded 14:35 (57fa6ea), confirmed by Mr Smith: phones no longer bounce while scrolling and the Contact page fits the screen (PR 20), and token pack prices are read from his dashboard's price list (PR 19). Both merged into claude/project-thread-fymgae. Next CHANGES zip base = 57fa6ea.
- Still open: PR 3 and PR 16; the ownership wording listed under 24 December; the small examples finishing-touches zip; his read-through of every page.

## Friday 25 December 2026

- Uploaded 10:01 (9fcad33): the Visitor Counter line, Build your own steps, "Counting visits" on the privacy page (PR 18), and the dashboard tagline on the Dashboards page (PR 17). Both merged into claude/project-thread-fymgae. Next CHANGES zip base = 9fcad33. Counting confirmed 10:06.
- Built, not uploaded: PR 19 (0a83d73, into claude/project-thread-fymgae): token pack prices are read from his dashboard's price list, keeping the last ones read. Goes in the next website zip.
- Settled: enquiries are kept 12 months. His dashboard is now set to 1 year, matching the privacy page.
- At launch, change the preview address in the Visitor Counter (change it, don't add a second), dashboard Settings > Leads, Reviews and Stripe.
- Still open: PR 3, PR 16 and PR 19; the ownership wording listed under 24 December; the small examples finishing-touches zip; his read-through of every page.

## Thursday 24 December 2026

- Built, not uploaded: PR 17 (branch claude/project-thread-ekehhe, 2f53b01, into claude/project-thread-fymgae): the dashboard tagline "You see it your way. We organise it. Your way." and his longer message on the Dashboards page. It goes in the next website zip. Preview site is still 5ed5e22 (next CHANGES zip base).
- His decision: PSP hosts every client dashboard and the code is never handed over. Ownership wording to change before launch: footer "You own what we build", dashboards, index, prices, software, savings and about pages, tools.js, seo.php, llms.php, and faq-data.php ("Who owns", "What if I want to move on?", "Where will my website live?").
- Suggested replacement, waiting for his OK: "Yours to use forever. No monthly software subscriptions." with the hosting cost said close by.
- Still open: PR 3, PR 16 and PR 17; the small examples finishing-touches zip; his read-through of every page.

## Wednesday 23 December 2026

- No code changes today. Live version on the preview site is still 5ed5e22 (next CHANGES zip base).
- Found while drafting the legal paperwork, not fixed yet: the website says enquiries are deleted after 12 months but the dashboard's setting is 2 years; the first-visit note (psp_first_touch) needs asking first; Google Fonts load from Google; FAQ and How it works say the summary email comes "every evening" (it only comes on days tokens are used); "You own what we build" and "built by our team" need matching to the final terms.
- His decision: clients keep using their dashboard and add-ons for good, but can't sell them; design and code stay PSP's. The website wording must match once the solicitor has checked the terms.
- The new business address stays off the website until the solicitor confirms it.
- Still open: PR 3 and PR 16 wait for his go; the small examples finishing-touches zip is on his PC, no rush; his read-through of every page comes after the paperwork.

## Monday 21 to Tuesday 22 December 2026

**On claude/project-thread-fymgae (PR 3, still waits for his go)**
- d203196 "Show this design as..." carried into Build your own and Contact. 5ed5e22 the same by exact job (?as=02-roofer), with a job search in Build your own step 1. Confirmed uploaded 22 Dec 14:39. Next CHANGES zip base = 5ed5e22.

**Example websites (built outside this repo)**
- Any of the 250 examples can show any of 25 types or 490 jobs; 423 jobs have their own words and photos, the other 67 use their type's.
- Trades set uploaded 14:37, all-jobs zip (153,778,803 bytes) uploaded 17:18. On the preview site 400 pages were compared and were correct; 626 are not checked yet because the host's security check stopped the run. Check a few pages at a time, slowly.
- A small finishing-touches zip (6,741,913 bytes) is on his PC, not uploaded, no rush.

**Open pull request**
- PR 16 wow displays (branch claude/project-thread-8x1etu, b437345): 23 displays with a private browsing page. Prices not decided; second round not yet tried on a real iPhone or iPad.

**Still open**
- One-press Deploy for PSP-hosted client sites. Main address target Sun 28 Feb 2027.

## Monday 14 to Sunday 20 December 2026

All on branch claude/project-thread-fymgae (PR 3, still waits for his go to merge into main). Uploaded to preview.paulsmithpublications.com as each change was made.

- 929c4bc Every enquiry and Build your own request goes to Leads on his dashboard (signed, queued, retried). 9c0b296 Prices page and estimator read the one master token price list from his dashboard. e9336ee contact form thank-you crash fixed.
- c901e38 Reply promise "within 1 business day" everywhere. c8b0376 Estimator: Core dashboard 20 tokens plus each add-on, 10% picks saving from 3.
- ae1b0d9 "What do you do?" job search on the Contact and Build your own forms.
- 17 Dec: new homepage top (5b59ea3), lead with PSP as the short brand (8f871b3), Amber & Silk example with real photos and the turning "My work" magazine, 8 review improvements (3813f68).
- 18 Dec: six example cards with real dashboard screenshots, "Bring the AI you already use" and "Support that's quick and easy"; Terms + FAQ AI tools line.
- 19 Dec: Hair Journey removed from prices (Jodi's own tool); "Need something we don't list?" custom software line; "A note from Paul" reworded.
- 20 Dec: e6f645d Client login "coming soon" page; be89e3b Terms + FAQ minimum charge 1 token (small jobs on one project in a day share it).

**Still open**
- PR 3 waits for his go. Agreed this week: one-press Deploy for PSP-hosted client sites (StackCP Git Version Control). Main address paulsmithpublications.com target Sun 28 Feb 2027.

## Saturday 12 to Monday 14 December 2026

- a7b0437 PSP favicon and iPhone home-screen icon (cream PSP on slate navy #24344F). Merged from claude/project-thread-uc0ks0; uploaded by Mr Smith.
- Build your own fixes (branch claude/project-thread-dyc32a, merged into fymgae): 0f6af2c undefined e() in the "under review" email crashed every send; 68528ae private-data fallback and a /build-your-own?check=taster self-check page (.htaccess changed); 560dee7 forgiving website field; 2035706 reads the visitor's site on our own server with curl; 6e2a992 taster card top lines use the example's main colour.
- Anthropic API key set up by Mr Smith in HOME/psp-website-secrets.php (Console org "Paul Smith Publications", Ultra monthly API credits, no card). Never in Git or chat.
- The taster WORKS live (tested on P. Young Electrical). Leads go to enquiries@. Sites with a noindex switch on (Amber & Silk for now) can't be read.
- Sample sites: all 250 built (1,000 pages), photo tidy-up done; full zip (about 710 MB) waits for his upload.
- Still open: PR 3 (the rebuild) waits for his go to merge into main. Next for Build your own: automatic 24-hour full preview + health check, kind fallback for unreadable sites.

## Friday 11 December 2026

- 56966fc "Find your business" search box on the Websites page (keywords and synonyms per category in includes/business-keywords.php, suggestions as you type, works without JavaScript).
- 9687f4a Example websites open in a new tab, with a small arrow (new_tab_mark() in parts.php).
- Upload zips built and copied to his PC (CHANGES zip built from base 3459411 so it holds both changes). Waiting for him to upload.
- Sample sites: template 08 finished (206 sites). Fixing the "This is an example website" strip that hid under some headers, and adding a "Back to Paul Smith Publications" link. Overnight 21:00 to 07:30 up to 6 helpers, daytime 3, one export at a time.
- Still open: PR 3 (the rebuild) waits for his go to merge into main.

## Thursday 10 December 2026

- 3459411 "What we replace" section on the Software page: 4 "Instead of ..." cards and the salon savings example (£73.09 a month). Merged from claude/project-thread-wp0a26 into fymgae.
- Upload zips built (psp-website-CHANGES-latest.zip: site.css, config.php, software.php). The copy to his PC was blocked, so Mr Smith downloaded and uploaded it himself. It is live on preview.paulsmithpublications.com/software, and he loves it.
- Still open: PR 3 (the rebuild) waits for his go to merge into main.
