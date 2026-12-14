# PSP Website: wrap-up log

A short record written each time Mr Smith says "wrap up". Newest first.
The live preview site is built from branch claude/project-thread-fymgae (PR 3), packaged with scripts/make-uploads.sh.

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
