# trackd.one Analytics for TYPO3

Adds the [trackd.one](https://trackd.one) tracking script to your TYPO3 site via TypoScript — no Fluid
template editing. Cookieless: no cookies, no local storage, no fingerprinting; hosted in the EU.

Compatible with **TYPO3 11.5, 12.4, 13.4 and 14.3** (tested on 12.4, 13.4 and 14.3; 11.5 is ELTS-only and untested). License: GPL-2.0-or-later.

## Requirements

A trackd.one account — every new account starts with a free 30-day trial of all Business features, no credit
card: https://trackd.one/app/register. Add your site as a **website** in the dashboard and copy its
**Website ID** from Website → Settings → Install.

## Install

In the TER as [`trackd_analytics`](https://extensions.typo3.org/extension/trackd_analytics) and on
[Packagist](https://packagist.org/packages/mignuti/typo3-trackd-analytics).

- **Composer (recommended):** `composer require mignuti/typo3-trackd-analytics` in your project folder
  (TYPO3 11.5/12 in Composer mode: then `vendor/bin/typo3 extension:setup`).
- **Without Composer:** Admin Tools → Extensions → *Get Extensions* → search for `trackd_analytics` → install
  (the first time, *Update now* loads the extension list, which takes a few minutes).
- **ZIP upload:** download https://trackd.one/downloads/trackd_analytics.zip and upload it under Admin Tools →
  Extensions → *Upload Extension*, then activate it. Keep the file name — TYPO3 derives the extension key from
  it. TYPO3 13.4 answers every upload with "Extension … is not available" while *Install extensions
  automatically after download from TER or file upload* (Extension Configuration → extensionmanager) is on:
  turn it off, upload again and activate the extension in the list — or use *Get Extensions*.

## Set up

1. **Site with site sets and no TypoScript record** (default for new sites in TYPO3 13.4/14): Site Management →
   Sites → your site → **Sets** → add **trackd.one Analytics**, then Site Management → **Settings** → category
   **trackd.one**. **Site with a TypoScript record** (TYPO3 11/12, most upgraded sites): **Template module** of
   your root page → edit the template record → **Includes** → add **trackd.one Analytics** under *Include static
   (from extensions)*, then the **Constant Editor** → category **trackd.one**. (With a TypoScript record on the
   root page TYPO3 does not load the TypoScript of site sets.)
2. Settings / constants:

| Constant | Default | Meaning |
|---|---|---|
| Website ID | — | required; without it nothing is added |
| Web Vitals | off | load times of real visits (`data-vitals="true"`) |
| Heatmaps | off | aggregated click positions (`data-heatmap="true"`) |
| Outbound links | off | clicks on links to other websites (event `outbound_click`, `data-auto="outbound"`) |
| File downloads | off | clicks on links to files such as PDF or ZIP (event `file_download`, `data-auto="downloads"`) |
| 404 pages | off | pages that were not found (event `not_found`, `data-auto="404"`); recognised in Chrome, Edge and Firefox |
| Scroll depth | off | how far visitors scroll: 25, 50, 75 and 100 % (event `scroll_depth`, `data-auto="scroll"`); up to four events per pageview count towards your event quota |
| Do not count logged-in backend users | on | editors / admins previewing the site are not counted |
| Do not count logged-in frontend users | off | |

3. **Flush all caches.** Open the site in a private window — the visit shows up in trackd.one's real-time
   view within seconds.

## How it works

`setup.typoscript` appends `<script defer src="https://trackd.one/t.js" data-website="…">` to
`page.footerData` once a website ID is set. Visitors with Do Not Track or Global Privacy Control are not
counted. The automatic events (since 1.2.0) are combined into one attribute, e.g. `data-auto="outbound,404"`.
Revenue (e.g. from a cart extension) can be sent with `trackd.revenue(amount, currency, orderId)` —
see https://trackd.one/docs/revenue/.

**Content Security Policy (TYPO3 12.3+):** with the frontend CSP enabled (feature
`security.frontend.enforceContentSecurityPolicy` or a site `csp.yaml`), the extension adds `https://trackd.one` to
`script-src` and `connect-src` of the frontend via `Configuration/ContentSecurityPolicies.php` (since 1.1.3).
If you send your own CSP header from the web server, add `https://trackd.one` to both directives yourself.

## Privacy

Mention trackd.one in your site's privacy policy; the data processing agreement is part of the trackd.one
terms (https://trackd.one/legal/avv/). Whether you need consent is your assessment as the operator — see
https://trackd.one/docs/privacy-gdpr/.

## Changelog

- **1.2.0:** new optional automatic events (outbound links, file downloads, 404 pages, scroll depth), off by
  default.

Docs: https://trackd.one/docs/typo3/ · trackdone@mignuti.com
