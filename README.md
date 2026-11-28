# trackd.one – Privacy-friendly Analytics for TYPO3

Adds the [trackd.one](https://trackd.one) tracking script to your TYPO3 site via TypoScript — no Fluid
template editing. Cookieless: no cookies, no local storage, no fingerprinting; hosted in the EU.

Compatible with **TYPO3 11.5, 12.4, 13.4 and 14.3** (tested on 12.4, 13.4 and 14.3). License: GPL-2.0-or-later.

## Requirements

A trackd.one account — every new account starts with a free 7-day trial of all Business features, no credit
card: https://trackd.one/app/register. Add your site as a **website** in the dashboard and copy its
**Website ID** from Website → Settings → Install.

## Install

- **Classic installation (Extension Manager):** Admin Tools → Extensions → *Upload Extension* →
  `trackd_analytics.zip`, then activate it. Keep the file name `trackd_analytics.zip` — TYPO3 derives the
  extension key from it. TYPO3 13.4 answers every upload with "Extension … is not available" while
  *Install extensions automatically after download from TER or file upload* (Extension Configuration → extensionmanager) is on: turn it
  off, upload again and activate the extension in the list — or unpack the ZIP to
  `typo3conf/ext/trackd_analytics/`.
- **Composer installation:** unpack the ZIP into a folder of your project (e.g. `packages/trackd_analytics/`),
  add it as a path repository and run `composer require mignuti/typo3-trackd-analytics:@dev`.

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
| Do not count logged-in backend users | on | editors / admins previewing the site are not counted |
| Do not count logged-in frontend users | off | |

3. **Flush all caches.** Open the site in a private window — the visit shows up in trackd.one's real-time
   view within seconds.

## How it works

`setup.typoscript` appends `<script defer src="https://trackd.one/t.js" data-website="…">` to
`page.footerData` once a website ID is set. Visitors with Do Not Track or Global Privacy Control are not
counted. Revenue (e.g. from a cart extension) can be sent with `trackd.revenue(amount, currency, orderId)` —
see https://trackd.one/docs/revenue/.

## Privacy

Mention trackd.one in your site's privacy policy; the data processing agreement is part of the trackd.one
terms (https://trackd.one/legal/avv/). Whether you need consent is your assessment as the operator — see
https://trackd.one/docs/privacy-gdpr/.

Docs: https://trackd.one/docs/typo3/ · trackdone@mignuti.com
