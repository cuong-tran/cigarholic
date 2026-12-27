# Changelog

All notable changes to Cigarholic. Format: [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); entries name their feature IDs from `docs/FEATURES.md`. Releases are Git tags deployed to production after the owner's approval.

## [Unreleased]

### Added

- **Store management guide in English and Vietnamese** (ORD-05). `docs/store-guide.en.md` and `docs/store-guide.vi.md` cover the manager's day-to-day work (products, stock, orders, refunds, customers, payments, shipping, tax, coupons, emails, content, reports, service, maintenance, checklists, troubleshooting, glossary); `docs/manager-guide.md` now only points to it. No screenshots yet, and screens that need a running site are marked "to confirm on staging". Documents only.

### Fixed

- **Scheduled jobs run from the server's clock** (OPS-15). A systemd timer per site runs the due WordPress cron events, Action Scheduler's queue included, every minute; page views no longer start them (`DISABLE_WP_CRON` on staging and production). The `status` report shows each site's last run and past-due actions, and a production deploy refuses to start while the timer is not active. Jobs pause while a deploy updates the database, and after a restore of production into staging they stay paused until resumed by hand. That restore now also removes the PayPal connection and the Stripe Tax live key, and fails if a live payment key is left. **Before the release that carries this: install the timer on production** (`docs/OWNER-ACTIONS.md` A13). The first runs work off whatever has queued up since the site was installed.

## [0.5.0] - 2026-12-25

Tracking numbers and the shipping email, sample photos, WP admin in Vietnamese and the WordPress 7.1.5 **security release**. The commit to tag is `f24c71bc1999a6978789366aa80664f80fcdf5cb` (#99, on staging as release 29; later commits are not part of this release). Production takes it only with the owner's tag and approval (`docs/OWNER-ACTIONS.md` A11).

**The deploy** runs provisioning itself; no manual step before it. From the staging runs, expect step 50 to switch Order Fulfillments on and step 70 to enable its three shipping emails. No database update is expected from the WooCommerce version (unchanged, 11.2.2).

**Checked before the tag** (`docs/CHECKLIST.md` section 2; details in `docs/history/`), on `f24c71b` unless a line says otherwise:

- CI green, including both runtime jobs (run 52135383596); `composer audit` clean.
- `f24c71b` is on staging (run 52135383602, health HTTP 200). A provisioning dry run there would apply 0 changes (run 52136266374); `two-factor` is off there (run 52136200907).
- HPOS: on staging, `wp wc hpos compatibility-info` lists 5 compatible plugins, 0 incompatible, 0 uncertain (run 52136337591). WordPress 7.1.5 core checksums verify (run 52136469401).
- No stray generated file, vendor directory or upload in the file names changed since `v0.4.0` (checked up to `1b6c5f6`; #98 and #99 changed only documents and the two deploy workflows).
- No `x.0` release of WordPress (7.1.5) or WooCommerce (11.2.2) in `composer.lock`.
- Independent security review of `v0.4.0..046e736` (2026-12-25, read-only): no credentials found in the added lines or commit patches, and no finding in the custom code that blocks the tag. Method and limits in `docs/history/test-log.md`. #98 and #99, merged after that range, were each reviewed on their own.

**Not tested or incomplete:**

- The staging smoke test behind the login (home, product, cart, checkout, WP admin) has not been run: it needs the staging credentials, which the agent sessions do not have. Outside and server checks passed.
- The owner checked the Vietnamese admin on staging, logged in, on 2026-12-27 and reports that it looks good.
- Customers receive the shipping email only once transactional mail works (owner item B1).

### Security

- FND-13: **WordPress 7.1.4 → 7.1.5**, a [security release](https://wordpress.org/news/2026/11/wordpress-7-1-5-release/) (2026-11-18). The Vietnamese core pack moves to 7.1.5 with it. Replaces Dependabot #82. Production gets it with this release.
- FND-13: **`composer audit` is clean again.** `composer/installers` 2.3.0 → 2.4.0 (GHSA-cq4x-wmwc-7frq, high: a package could install itself outside its intended directory) and `vlucas/phpdotenv` 5.8.0 → 5.8.1 (GHSA-v37r-475v-c294 and GHSA-3jfq-76j9-qmgg, low: CPU use). Only these two packages moved in `composer.lock`; install paths for plugins, the mu-plugin and `web/app/languages` were compared before and after in a clean `composer install --no-dev` and are identical. Replaces Dependabot #84 and #92.

### Documentation

- **Project revision (2026-11-13).** Every document was read and the custom plugin, theme, provisioning, infrastructure, workflows and tests were audited. No code, setting or server changed.
  - **Verdict:** the architecture and the design stay (`docs/adr/0010-architecture-review-2026-11.md`). The review lists 7 high, 14 medium and a group of low findings in `docs/ARCHITECTURE.md` section 7; none needs a redesign. The most serious: the production approval can be bypassed through the WP-CLI workflow and three workflows that lack it; nothing is backed up off the server and the nightly backup fails every night; nothing drives scheduled jobs; outgoing mail is not wired; the public forms are throttled by a header the visitor controls.
  - **New documents:** `docs/ARCHITECTURE.md` (how the store works and is built), `docs/ROADMAP.md` (milestones and dates; M1b "Safe to keep live" added; January 2027 as the working launch window), `docs/PLAN.md` (30 work packages with acceptance criteria), `docs/CHECKLIST.md` (pull request, production tag, go-live, session), `docs/TESTING.md` (strategy, coverage of the required matrix, ten test-debt items), `docs/DECISIONS.md` (ADR index, owner decisions, DEC-01 to DEC-41), `docs/HANDOVER.md`.
  - **`docs/STATUS.md`** is one page again. Its history moved unchanged to `docs/history/`: merged PRs, server runs and the 2026-11-02 incident, the test log, the environment report.
  - **`docs/FEATURES.md`:** 22 features added (197 → 219; P0 84 → 93), decision D-11, three go-live checklist lines, and a scope change log (section 9). New P0: FND-16 pre-release gate, FND-17 secret scanning, OPS-15 scheduled jobs, OPS-16 server access, CHK-13 out-of-zone message, PAY-11 card-testing protection, SHP-15 transit damage process, CNT-14 photo and copy standard, CMP-12 one source for policy facts.
  - **`docs/OWNER-ACTIONS.md`:** A12 (protect `main`, secret scanning), B14 (launch facts), B15 (email platform), and an order of urgency.
  - `README.md`, `AGENTS.md`, `CLAUDE.md`, the PR template, the ADR index and runbook pointers follow the new structure; `docs/LAUNCH-PLAN.md` and `docs/KICKOFF-BRIEF.md` each got a note on what changed since they were written.

### Changed

- OPS-07: **two-factor is no longer required on production during development** (owner decision, 2026-12-27, DEC-43; to be turned back on before launch). The production deploy sets `CIGARHOLIC_FEATURES=two-factor:off` in the production `.env`. No deadline, no notice, and an account restricted to its profile gets its access back. The Two Factor plugin stays active, so an account that set it up is still asked for its code.
- OPS-07: **two-factor is no longer required on staging** (owner request). The staging deploy sets `CIGARHOLIC_FEATURES=two-factor:off` in the staging `.env`, so `staging.cigarholic.com` shows no two-factor deadline and never restricts an account to its profile. The Two Factor plugin stays active (an enrolled account is still asked for its code).

### Added

- ORD-17: **WP admin in Vietnamese, per user** (owner request). Each staff member can pick Tiếng Việt under Users → Profile → Language; the site language stays English, so the storefront, checkout, structured data and every customer email are unchanged (DEC-42).
  - **Language packs are pinned Composer dependencies**, not downloaded at deploy time: WordPress core 7.1.5 (7.1.4 until FND-13), WooCommerce 11.2.2, FluentSMTP 2.4.5, SEOPress 10.4, Two Factor 0.17.0 (a partial pack) and Modern Image Formats 2.7.1, installed into `web/app/languages` (gitignored) by `koodimonni/composer-dropin-installer`. Redis Object Cache, Complianz, WooCommerce Stripe Gateway, WooCommerce PayPal Payments, Stripe Tax and Google Analytics for WooCommerce have no Vietnamese pack and stay English in the admin (`docs/plugins.md`).
  - **`cigarholic-core` admin strings in Vietnamese** (`languages/cigarholic.pot`, `cigarholic-vi.po`, `.mo` and the JSON files of the block editor scripts; `scripts/i18n.sh` rebuilds them): product data tab, compliance fields, Occasions, settings screens, notices and the block editor labels. Customer-facing strings are deliberately not translated.
  - Provisioning step `02-admin-language` reports whether the pack is installed; it changes nothing and never sets a user's language.
  - Tests: PHPUnit `AdminVietnameseTest` (10 tests, each asserting its premise; includes a check that no theme string is translated: core, WooCommerce and `cigarholic-core` strings resolve in Vietnamese for a Vietnamese user; the customer's processing and shipping emails and the storefront blocks stay English; provisioning leaves languages alone and is idempotent); Playwright `admin-language.spec.js` (switch to Tiếng Việt and back; anonymous pages are English).

- CNT-01 / NAV-04 / FND-02: **sample photos for every image on the homepage and for the seven sample products**, until the owner's photos arrive (OWNER-ACTIONS B9).
  - **Homepage:** the hero (walnut desktop humidor, lid open, on the Forest ground), the six category cards (desktop, cabinet and travel humidors, cigar boxes, accessories, gift sets) and the workshop panel (a walnut humidor box in clamps on the bench) replace the SVG placeholders. WebP, 15 to 60 KB each; each alt text describes what the image shows. No cigars or tobacco appear in any image.
  - **Sample products:** each `SAMPLE-` product gets a 1200 × 1200 JPEG of that product, marked "Sample image", instead of the flat-colour GD square. `wp cigarholic seed` uploads a photo once per file version (attachment meta `_cigarholic_seed_source`), so staging gets the photos with the next seed run and later runs change nothing; the old placeholder stays in the media library.
  - **How they are made:** `scripts/sample-photos/` renders every image from code with three.js in headless Chromium: procedural wood grain (walnut, mahogany, white oak, acacia, cherry, Spanish cedar), lacquer, brass, glass and felt, softbox lighting, soft shadows and depth of field from averaging 48 jittered frames. `node scripts/sample-photos/render.mjs` rebuilds them all (about 25 minutes in the sandbox). three.js 0.187.0 is a dev dependency only; nothing new is loaded by the site.
  - **Tests:** `CatalogSeedTest` checks that every product gets its JPEG and that an earlier placeholder is replaced once; `brand.spec.js` checks that the eight homepage images load, are described and stay under 200 KB.

- SHP-04 / ORD-03: **tracking numbers and the shipping email.** The manager enters the carrier's tracking number on the order. That uses WooCommerce's own Order Fulfillments: the panel opened from the fulfillment badge in the orders list or on the order page. "Find info" recognises USPS, UPS, FedEx, DHL and other carriers and fills in the tracking link (77 carriers in all). No plugin is added; the plugin budget stays at 11 of 15.
  - **Provisioning:** step 50 switches the feature on (`woocommerce_feature_fulfillments_enabled`; WooCommerce 11.2 has no settings screen for it). Step 70 enables its three customer emails: shipped, shipment updated, shipment removed.
  - **`Shipping\Tracking`** (toggle `tracking`, on) makes the customer's "Fulfillment created" email the store's shipping email.
    - **Subject:** "Your Cigarholic order 1234 has shipped", or "Part of your …" while items are still to ship and "The rest of your …" for the last package.
    - **Content:** the carrier's name (WooCommerce printed its key, "usps"), the tracking number and a **Track your package** button. The button appears only when there is an http(s) link. For customers with an account, a link to the order in it.
    - **WooCommerce's wording replaced:** "Woo! Some items you purchased are being fulfilled", an empty "Tracking Number" line and an empty link when no tracking was entered, and "My Account > Orders" links for guests that pointed to `/wp/my-account/orders/`, a 404 on Bedrock.
    - **Templates:** the four templates (HTML and plain text of the email and of the shipment block) are served from `cigarholic-core/templates/`; a theme override would still win.
    - A subject or heading set in WooCommerce → Settings → Emails is kept.
  - **One action ships an order:** a processing order whose items have all shipped is completed. The "Completed order" email is not sent for such an order, because the shipping email already went out; an order completed without a shipment still gets it. On-hold orders are never completed by a shipment.
  - **Customer's order page:** "It has shipped." / "Part of it has shipped." instead of WooCommerce's "It has been Fulfilled." and "It has no fulfillments yet."
  - Manager guide section "Shipping an order: tracking number and shipping email".
  - **Tests:**
    - `ShippingTrackingTest` sends every shipment through WooCommerce's fulfillment REST route, as the order screen does. It covers one package, two packages, no tracking number, the account link, plain text, on-hold orders, completion without a shipment, the manager's own subject, the order-page sentence, unsafe tracking links, and a guard that fails when WooCommerce changes one of the four templates.
    - `ProvisionTest` checks the feature option and the three emails.
    - `tests/e2e/tracking.spec.js` drives the manager's panel with a USPS number and reads the email in Mailpit.
    - The PHPUnit bootstrap switches the feature on and creates WooCommerce's mailer before the suite saves its hooks, so email tests after the first still send.

## [0.4.0] - 2026-11-06

WooCommerce 11.2.2, SEOPress configured as code (the cart, checkout and account pages `noindex` again), and "What happens next" in the customer's order emails. Tagged by the owner at `19533a9` and deployed to production on 2026-11-06 (release 6, run 42158788889, approved on the `production` Environment). Visitors still see the coming-soon page; what changed for them is the page title, the robots tag and the structured data.

### Added

- FND-04: `CLAUDE.md` rule: run the `code-review` and `security-review` skills before every push and fix the reasonable findings first.
- SEO-01 / SEO-02: SEOPress is configured as code (provisioning step `75-seo`) instead of running on its activation defaults. It sets only its own keys inside SEOPress's option arrays and keeps every other key.
  - **Titles and descriptions:** separator `|`. The home page is "Cigarholic | Handcrafted Wooden Humidors and Cigar Boxes" with a description. The shop is "Shop Humidors and Cigar Boxes | Cigarholic": SEOPress's default archive template had dropped the site name ("Shop -"). Products, pages and collections use "*name* | Cigarholic" with the short or term description.
  - **Kept out of search:** tag, brand, post-format and occasion archives (occasions until CAT-14), and author, date, search and attachment pages.
  - **Sitemaps:** pages, journal posts, products and, new, product categories (`/product_cat-sitemap1.xml`). The empty blog-category sitemap and the author sitemap are gone.
  - **Cart, checkout and My account are `noindex` and out of the page sitemap.** On a public site SEOPress removes WooCommerce's own noindex from these pages (`seopress_robots_wc_pages`) and prints `index, follow`. Production does this today: `/cart/` and `/my-account/` answer with the coming-soon page titled "Cart - Cigarholic" and "My account - Cigarholic", `index, follow`, and the page sitemap lists them (checked from outside 2026-11-05). The step sets SEOPress's per-page noindex on them.
  - **Knowledge graph:** an `OnlineStore` with the name, legal name HuyLinh LLC, the logo from step 25, the Florida address, phone and support email, and a description saying no cigars, tobacco or nicotine are sold. No social profiles: the footer links are still placeholders.
  - **Social cards:** large-image cards.
  - **SEOPress's own Google Analytics module is off**, so GA4 can only come from Google Analytics for WooCommerce (MKT-02); its setup wizard redirect is off.
  - `Seo\WebsiteSchema` (toggle `website-schema`, on) names the home page's WebSite node "Cigarholic". SEOPress copies the whole home title into it, which Google would read as the site name; the repeated `alternateName` is dropped.
  - Manager guide section "Search results and social previews".
  - Tests:
    - `ProvisionTest`: keys set and unrelated top-level and nested keys kept; the cart, checkout and account robots tag rendered by SEOPress on a public site is `noindex`, and `index, follow` without the step's meta.
    - `WebsiteSchemaTest`.
    - `tests/e2e/seo.spec.js`: sitemap index and contents, titles, canonical, card type, the home page's WebSite and OnlineStore nodes.
    - The PHPUnit bootstrap now loads SEOPress with its activation defaults.

- ORD-03 / SHP-03 / CMP-05: the customer's **Processing order** and **Order on-hold** emails get a "What happens next" section after the addresses (`Email\NextSteps`, toggle `email-next-steps`, on). It is written by the same code as the order-received card (CHK-06), so the wording cannot drift:
  - the packing promise with the manager's ship time, or what happens to backordered items;
  - that a tracking email follows, with the Orders link for customers with an account;
  - for an on-hold order, the payment check first.
  The card's "Questions" step and seasoning tip are left out, because every email's footer has the support contact. Admin copies and other emails are unchanged; an unpaid order gets nothing. Plain-text emails get the same text. Tests: `EmailNextStepsTest` (HTML and plain text, placement after the addresses, on hold, admin, completed, unpaid), and the checkout smoke test reads the buyer's processing email from Mailpit.

### Changed

- FND-13: WooCommerce 11.2.1 → 11.2.2, Complianz 7.5.6 → 7.5.7, FluentSMTP 2.4.1 → 2.4.5 (#62) and `php-stubs/woocommerce-stubs` 11.2.1 (#63), Dependabot. WooCommerce 11.2.2 is a fix release: Store API checkout requests each start with their own order and payment data, checkout stops when the order cannot be saved, cart quantity and shipping-rate validation, REST API key authentication only on REST requests, the Jetpack onboarding endpoints need an admin session. Its one database update removes PHP objects from product default attributes (`wc_update_1122_remove_objects_from_default_attributes`). Complianz fixes the banner stylesheet loading and Consent Mode's first page view; FluentSMTP fixes PHP 8.5 deprecation notices among others. Neither is configured yet (CMP-03, B1). Upgraded in place on the Compose stack: `wc update` ran that one function, provisioning dry run 0 changes, PHPUnit and Playwright green.

- FND-03 / CNT-04: staging stays in coming soon like production (owner, 2026-11-05, OWNER-ACTIONS A9). Provisioning step 80 already sets it on every site; `ProvisionTest::test_switch_to_live_in_wp_admin_is_undone` now locks it in (a switch to Live, store-pages-only or a share link in WP admin is reported by a dry run and undone by the next deploy). Manager guide, "Coming soon".

## [0.3.0] - 2026-11-05

Ship-time messaging and order-received next steps, and provisioning that survives the first admin visit. Tagged by the owner at `80b3515` and deployed to production on 2026-11-05 (release 5, run 42073737919, approved on the `production` Environment). Nothing visitors see changes while coming soon is on.

### Added

- CHK-06 / SHP-03 / CMP-05: the order-received "What happens next" card is written from the order (`Checkout\OrderNextSteps`, block `cigarholic/order-next-steps`, toggle `order-next-steps`, on) instead of fixed template text. It covers:
  - Packing with the manager's ship time.
  - Backordered lines (marked by WooCommerce, or a product's stock below zero): they ship when back in stock, the buyer gets the expected date by email and can cancel for a full refund. The ship time is not promised for them.
  - The tracking email, with an Orders link for customers with an account.
  - Support by reply, by email, by the contact page (only once it is published) or by phone, quoting the actual order number.
  - For orders with a humidor, the seasoning instructions (with the FAQ link once that page is published).
  - "Payment check" first for on-hold orders. Pending, failed, cancelled and refunded orders get no card, because WooCommerce's status block already tells the buyer what to do.
  - The order is read only with its valid order key in the URL, as WooCommerce's confirmation blocks require; without it the card shows the general steps.
  - The card is a real `core/group` with the Card style (rendered through `do_blocks`, so WordPress applies the style variation's generated class).

  Tests: `OrderNextStepsTest` (statuses, backorders both ways, account link, humidor tip, page links, order key, block markup with the Card class), and the checkout smoke test now checks the card on a real Cash-on-delivery order (text, order number, Ash tint background and border).

- SHP-03 / CMP-05: one ship-time promise for the whole store, set under **WooCommerce → Settings → Shipping → Shipping settings → Ship time** (business days to the carrier for in-stock items, default 1–2, clamped to 1–60; `Shipping\ShipTime`, toggle `ship-time`, on). The new `cigarholic/ship-time` block shows it on the product page ("Ships in 1–2 business days from our US warehouse in Houston, Texas.") and in the product's shipping section. Each in-stock cart item gets "Ships in 1–2 business days" (Store API `item_data`, no label) in the cart, the checkout summary and the mini cart. The homepage trust bar and the FAQ answer read the same setting. No promise is shown for a product or variation on backorder or out of stock, or for a cart quantity above the stock; a variable product with some options on backorder says "In-stock options ship in …". The hard-coded "1 to 2 business days" is gone from the product template and patterns (the order-received page follows with CHK-06). Manager guide section "Ship time" with the delay procedure (FTC Mail Order Rule). `ShipTimeTest` (range text and clamping, stock states, variations, quantity above stock, the Store API cart line, settings fields, block output), `tests/e2e/ship-time.spec.js` (product page, cart, checkout summary, mini cart).

### Fixed

- FND-03: WooCommerce applies its new-store defaults on the first admin page view after install (`WC_Install::newly_installed` on `admin_init`). One of them turns email theme sync back on, which recoloured the emails (header Cedar `#9c5034` instead of Forest, body Ash instead of Ash tint) until the next deploy's provisioning restored them. This happened on staging and production after their first admin login. Provisioning step `10-woocommerce-general` now runs those defaults itself, once, before its settings, so the first admin visit changes nothing provisioning set (a dry run only reports it). `ProvisionTest::test_first_admin_visit_after_provisioning_changes_nothing`. Both servers already had their first admin visit, so this only affects new installs (the Compose stack, CI, a rebuilt site).

## [0.2.0] - 2026-11-04

The brand style (CNT-01, plan `docs/plans/CNT-01-brand-style.md`): tokens and self-hosted fonts, the Forest header and footer, the homepage, the WooCommerce pages, the logo, site icon and email logo, and robots.txt and the sitemaps on the VPS. Tagged by the owner at `167fd98` and deployed to production on 2026-11-04 (release 4, run 41760596394, approved on the `production` Environment).

### Added

- SEO-01: a site that discourages search engines (`blog_public` 0: staging and development, from `DISALLOW_INDEXING`) answers robots.txt with `User-agent: *` / `Disallow: /` (`Seo\RobotsTxt`, toggle `robots-txt`, on; last on the `robots_txt` filter). WordPress stopped writing that line itself in 5.3 and relies on the noindex meta tag alone, so staging's robots.txt would otherwise have listed only `/wp/wp-admin/`. Public sites (production) keep WordPress's rules plus what WooCommerce and SEOPress add. `RobotsTxtTest`.

- CNT-01 / CMP-04: `ThemeContrastTest` checks every text colour declared in `theme.json` and every `styles/` partial against its background (4.5:1), the palette rules (which text colours each ground allows), the email colour pairs, and that WordPress registers the Forest style for groups and columns. `tests/e2e/brand.spec.js` checks that both fonts are served by the theme, load and actually paint the H1 (Chromium's platform-font report), that nothing is requested from Google Fonts, the Forest ground, the Gold focus ring and the Forest error colour, and AA contrast of every visible text on the coming-soon page, the home page and the shop. It found Cedar links on the canvas's board colour Sand at 4.27:1, so Sand did not become a token. Text over a background image, gradient or Cover block is reported for a manual check instead of passing unchecked. `ThemeContrastTest` also checks the PHP-registered block styles (Card, Eyebrow) on light and on Forest. FND-03 / CNT-04: provisioning step 80 warns when a coming-soon template saved in the Site Editor hides the theme file (it never deletes it).

- CNT-01 / ORD-03: the owner's logo. The wordmark is taken from the supplied artwork (a checkerboard painted into the pixels, so it was separated by colour with soft edges kept; the "by MaX2lab" lines left out) with masters in `brand/`. Provisioning step `25-brand` imports the logo (WebP) and the site icon (the C on Forest, 512 px PNG, core's 32/180/192/270 sizes, kept PNG for iOS) into the media library once per file version (SHA-256), together with the email logo (a 400 px PNG shown 200 px wide, an upload so its URL survives a code rollback), and sets `site_logo`, `site_icon` and the WooCommerce email header image. A copy that is deleted, trashed or edited in the media library is imported again, and alt text and the site-icon marker are enforced on every run. The header shows the logo instead of the site title; the coming-soon page shows it above the H1, now the "Handcrafted humidors" label (Eyebrow works on headings too). `ProvisionTest` (imported once, PNG icon, email logo) and `brand.spec.js` (logo loaded with its alt, favicon and apple-touch-icon PNG).

### Changed

- CNT-01 / CHK-01 / CMP-04: the WooCommerce pages follow the brand (PR 4 of the brand plan). WooCommerce's own colour variables (`--wc-*`: purple primary, grey-violet secondary, `#767676` sub text at 3.9:1) now point at the brand tokens. Form fields on light grounds (account, login, checkout, coupon, shop sorting) have an Ash tint fill, a Stone border (5.89:1) and 16 px text; checkboxes and radios match. The quantity selector shows full-Ink signs (WooCommerce dims them to 4.35:1) in a Stone box; a disabled sign stays dimmed. Product tabs lose the grey-violet folder look: Stone labels, the open tab in Ink on a Cedar rule over a Line hairline. The product gallery fills its column (WooCommerce caps it at 512 px). Shop and category cards are left-aligned with the serif title like the homepage cards. The cart title lines up with the cart (WooCommerce caps it at 1000 px). The checkout gets a Forest header with the logo and the cart link (`parts/checkout-header.html`, `templates/page-checkout.html`) instead of WooCommerce's plain text title. The order-received "What happens next" card uses its own padding instead of an inset column. Cart and checkout validation, error banners and classic error notices use the brand error colour `#9b1c1c` (6.74:1) instead of `#cc1818`. Provisioning step 85 also reports a saved `page-checkout` template or `checkout-header` part. `brand.spec.js` checks these pages (fields, quantity, tabs, gallery, cart title, checkout header, validation colour), that the shop and a product page never scroll sideways from 320 to 1440 px, and AA contrast on product, cart, checkout and account; its contrast walker now skips disabled controls, which WCAG 1.4.3 exempts.

- NAV-04 / CNT-01: the homepage follows the canvas (PR 3 of the brand plan). Hero: a Forest section flush under the header with the Gold label "Handcrafted in Vietnam, shipped from Texas", the serif H1, Mist lead text, Gold "Shop humidors" and Ash outline "See how they are made", and a photo panel in Forest raised (`placeholder-hero.svg`). Shop by category: three across on Ash, each card a 3:2 photo, serif title, Stone text and one Cedar link with its own name ("Shop desktop humidors →", WCAG 2.4.4), with "Shop all humidors →" beside the heading. Best sellers on Ash tint, left-aligned like the category cards, with "All best sellers →" to the shop sorted by popularity. Craftsmanship gets an "Our workshop" label; the trust bar heading aligns left; the newsletter moves to Ash so it does not run into the Forest footer. H1 to H3 break into balanced lines. Copy is unchanged; engraving and gift-occasion links stay out until CAT-13 and CAT-14 exist. Provisioning step 85 also reports a front-page template saved in the Site Editor, which would hide this layout (never deleted). `brand.spec.js` checks the hero (Forest, flush under the header, Gold label, Gold and outline buttons, columns inside their row), the six category links and where each goes, and that the cards reflow (one per row at 360 px, three at 1280 px); the page contrast check covers the whole homepage.

- NAV-01 / NAV-03 / CNT-01: the header and footer are Forest sections (PR 2 of the brand plan). Header: the logo, Ash menu links with Gold hover, a gold hairline, a plain 44 px search icon like the account and cart icons, a Forest phone menu with Ash links, and on phones one row (logo, menu, search, account, cart, the same order for keyboard focus). Footer: the logo, Gold labels over the shop/help/company menus and "Follow us", Ash links, Mist small print (Stone would be 2.47:1 on Forest), gold hairline above the company row, the signup form in the Forest style with its heading aligned to the columns. The hairlines follow the Gold token (`--cigarholic-hairline`). Provisioning step `85-theme-overrides` (replacing the check in step 80) reports a coming-soon template or a header or footer part saved in the Site Editor, which would hide these theme files, and never deletes it. `brand.spec.js` checks both sections, the Gold focus ring in the header, the search target size, the phone row and its left-to-right keyboard order, the hairline colour and the phone menu's colours; `ProvisionTest` covers step 85; the page contrast check covers every header and footer text.

- CNT-01 / CNT-04 / CMP-04 / ORD-03: the owner's brand system replaces the placeholder tokens (ADR 0009, plan `docs/plans/CNT-01-brand-style.md`, PR 1 of 5). `theme.json`: Ash ground, Ash tint panels, Stone, Ink, Cedar links and buttons, new `forest`, `forest-2`, `mist`, `gold` and `line` slugs; Young Serif (headings, weight 400, no synthesized bold or italic) and Hanken Grotesk (everything else) self-hosted from Fontsource 5.3.0 (latin woff2 with OFL licences in `assets/fonts/`, preloaded, nothing requested from Google); a new type scale up to a 40–64 px H1; flat surfaces (the `soft` shadow is gone), 3 px buttons. New section style **Forest** (`styles/sections/forest.json`) for dark sections, with the focus ring, form error colour and eyebrow label switching with it (`style.css` custom properties); block styles **Eyebrow** (new) and **Card** (now Ash tint with a Line border and Ink text, and a light surface inside Forest too: its headings, links and focus ring follow the light rules there). The coming-soon page, the only page visitors see on production, is now a full Forest page with the Young Serif name, a Gold label, Mist text and a Gold signup button. Transactional emails: Forest header, Ash outer, Ash tint body (provisioning step 70; deploys update existing sites). Signup and contact errors use `#f2a08a` on Forest (7.11:1); the signup form heading is one size below an H2. Header, footer, homepage and WooCommerce pages keep their layout until PRs 2 to 4 but already use the new tokens.

### Fixed

- NAV-03: between 782 and 850 px the footer signup column was narrower than the Cloudflare Turnstile widget (about 270 px, drawn in its own frame), so every page scrolled up to 24 px sideways at tablet widths. From 782 to 1023 px the three footer menus share a row and the signup takes the row below. (Noted earlier as a mini-cart drawer overflow; hiding the drawer did not change it.)

- SEO-01: `/robots.txt` and the XML sitemaps answered Nginx's own 404 on both VPS sites (found on production after `v0.1.1`): the vhost's static-asset regex caught every `.txt` and `.xml` and found no file, because WordPress builds them in `index.php`. `site.conf.tpl` now routes `/robots.txt` (exact match) and the core and SEOPress sitemap names (`/sitemap.xml`, `/wp-sitemap*.xml`, `/sitemaps.xml`, `/<type>-sitemap<n>.xml`, `/sitemap_index.xml`) to PHP ahead of that regex, through the same FastCGI cache rules and headers as other pages; real files of those names are still served directly, the hard denies still win, staging keeps basic auth and `noindex`. The Compose runtime never listed `txt` or `xml` as static and needed no change. `tests/infra/nginx-staging-auth.sh` now runs every hard deny and the new locations with the static regex in template order (69 cases, 40 before), and `tests/e2e/robots.spec.js` checks `/robots.txt` on the Compose stack. Reaches the servers through `infra-provision.yml` → `site-staging` and `site-production`, not through a release: applied to both on 2026-11-03 (runs 41599252862, 41599367782); production now serves `/robots.txt` and SEOPress's `/sitemaps.xml` with HTTP 200.

## [0.1.1] - 2026-11-03

Post-launch hardening of the coming-soon site. Tagged by the owner at `813d144` and deployed to production the same day (release 3, approved on the `production` Environment): no administrator login name for visitors, the installer's sample post removed, two-factor required for administrators and shop managers.

### Added

- OPS-07: two-factor authentication is required for administrators and shop managers (`Security\TwoFactorRequired`, toggle `two-factor`, on). A privileged account without a method gets a 3-day grace period from its first login, with a notice naming the deadline; after it, the account keeps only `read` and the admin dashboard, so its profile (where the Two Factor setup lives) is the only admin page and the REST API, admin-ajax, admin-post and application passwords refuse store management. Enrolling restores everything at once; roles are never changed. Provisioning step `45-two-factor` offers Authenticator App and Recovery Codes only (emailed codes would lock managers out while there is no transactional mail). Runbook `docs/runbooks/two-factor.md`, manager guide section, `TwoFactorRequiredTest`.

### Fixed

- OPS-07: no login name reaches a visitor after a fresh install. `?author=N` no longer redirects to `/author/<login>/`, author archives answer 404, author links on the front end point at the home page, the core users sitemap is gone, and feeds (`dc:creator`) and oEmbed cards show the site name while a user's display name is still the login. Found on production right after the `v0.1.0` install: `/?author=1`, `/feed/` and `/wp-json/oembed/1.0/embed` named the administrator.
- FND-03: provisioning (`20-pages`) trashes the installer's untouched "Hello world!" post, which was public in the feed, the REST API and oEmbed during coming-soon, together with its sample comment.
- CNT-04: `cigarholic-core` no longer touches the signups table while WordPress is being installed (`init` runs during `wp core install`, before `wp_options` exists; seen as a database error in the production install log and in the 2026-11-02 staging review).

## [0.1.0] - 2026-11-03

First release, for the coming-soon site on `cigarholic.com` (milestone M1): the WooCommerce store built and provisioned as code, running whole-site coming-soon with email capture; the store itself stays hidden from visitors until the owner switches it to Live. Verified on staging first: WordPress installed with WP-CLI, 11 launch plugins active, provisioning applied and idempotent, seven `SAMPLE-` products for review (never on production). Tagged by the owner on 2026-11-03 at `854a25a` (#43) and deployed to production the same day: release 1, `wp core install`, release 2 (11 plugins active, 77 provisioning changes, health HTTP 200).

### Added

- OPS-07 (#43): `/wp-login.php` and `/wp-admin[/...]` redirect (301) to the same path under `/wp/`, where WordPress lives, on both sites and in the Compose runtime; query strings kept, `/wp-admin/install.php` still denied. Covered by `tests/infra/nginx-staging-auth.sh` (41 cases) and `tests/e2e/admin-urls.spec.js`.
- OPS-01 (#37): `infra-provision.yml` → `status` lists the tables of each site database and counts web-installer requests by method and status from the access logs (counts only, no client addresses); `tests/infra/status-installer-log.sh`.
- OPS-06 (#33): monitoring runbook `docs/runbooks/monitoring.md` (what is monitored and why, the keyword that survives the coming-soon phase, alert routing to the owner, what to do per alert, the server-side signals, UI steps for the owner), `infra/monitoring/uptimerobot.sh` (idempotent UptimeRobot v2 script with `--dry-run` and `--list`, secrets never on a command line or in the log) and the `monitoring.yml` workflow (`environment`, `dry_run`, `list`); optional `UPTIMEROBOT_ALERT_CONTACTS` variable. The API calls wait for the owner's key (OWNER-ACTIONS B3).
- OPS-04 (#32): staging deploys switched on with the marker file `infra/deploy/STAGING_ENABLED`; every push to `main` that touches the application deploys `staging.cigarholic.com`.
- CAT-03 / CAT-02 / CAT-04 / CAT-09 / CAT-10 / CMP-06 / CMP-11 / INV-01 (#27): catalog data model (categories with fixed slugs, `occasion` taxonomy, eight global attributes, Specifications tab with `_ch_*` meta, private compliance fields, Prop 65 toggle), SKU scheme validation, `cigarholic/spec-table` block (in + cm, lb + kg), CSV import template and `docs/catalog.md`, `wp cigarholic catalog check` and `catalog ensure`, `wp cigarholic seed` (seven `SAMPLE-` products). Storefront smoke test now covers browse → cart → checkout → order email.
- FND-03: provisioning steps 10–80 (#14): WooCommerce general settings with HPOS and block pages, checkout rules, Shopify-compatible permalinks, nine draft policy/content pages plus home and journal, Primary navigation, Shop Manager capabilities, shipping classes and zones (contiguous US free humidors, placeholder accessory rate; Alaska/Hawaii/territories unshippable), tax settings for Stripe Tax, branded emails, whole-site coming-soon. Context helpers `page()`, `term()`, `navigation()`; RolesTest and ProvisionTest.
- FND-13 (security subset, #15): Dependabot opens PRs for WordPress core and plugin releases daily (grouped), npm tooling and GitHub Actions weekly.
- FND-01: Bedrock scaffold with WordPress 7.1.4, WooCommerce 11.2.1 and the launch plugin set pinned in `composer.lock`; environment configs; `.env.example`; `scripts/tools.sh` for the pinned PHPStan, PHPUnit and Deployer phars (#4).
- FND-04: `AGENTS.md`, `CLAUDE.md`, issue and PR templates, this changelog, `docs/plugins.md`, `docs/versions.md`, ADRs 0001 to 0008.
- FND-06: CI on every PR: PHP 8.3 + 8.5 lint, PHPCS, PHPStan, Composer audit, eslint, stylelint, shellcheck, actionlint (#6).
- FND-02: Compose runtime pinned to the VPS minors (PHP 8.5-FPM image with phpredis, nginx 1.28, MariaDB 11.8, Valkey 9.0, Mailpit), `scripts/runtime-up.sh`, `Makefile`, `wp-cli.yml`, runbook `docs/runbooks/runtime.md`.
- FND-12: Playwright smoke suite (`tests/e2e/`: coming-soon page and signup for visitors, store for admins, storefront browse → cart → Cash-on-delivery checkout → order email once the catalog is seeded) on desktop and mobile projects; CI `runtime` job builds the PHP image, brings the store up, runs PHPUnit in the container and the Playwright suite (PHP 8.5 on PRs, 8.4 too on main).
- CNT-04 / MKT-01: coming-soon email capture: `cigarholic/signup-form` block (Turnstile, honeypot, rate limit, REST endpoint plus no-JavaScript form fallback), deduplicated storage in `wp_cigarholic_signups`, WooCommerce > Signups page with CSV download, `wp cigarholic signups count|list|export|delete`.
- NAV-02: announcement bar: WooCommerce > Announcement bar settings (text, link, start and end in the site timezone) rendered by the `cigarholic/announcement-bar` block in the theme header.
- FND-05: block theme `cigarholic` (#8) and the `cigarholic-core` mu-plugin skeleton: loader, feature registry with `CIGARHOLIC_FEATURES` toggles, logger, `wp cigarholic version|features|provision`, provisioning runner with the first step (`00-core`), development feature (valid mail sender, system CA for HTTPS in the sandbox), hardening feature (OPS-07: XML-RPC off, no generator tags, generic login errors, no anonymous user listing), PHPUnit harness on the WordPress test suite.
- Docs: `docs/OWNER-ACTIONS.md`, `docs/STATUS.md`, runbooks for the sandbox and the secrets inventory; `docs/FEATURES.md` reconciled with the kickoff brief (#3).

### Fixed

- Docs (#43): the manager guide said two-factor is required; the Two Factor plugin is active but enrolment is not enforced yet (OPS-07, next actions).
- FND-08 / OPS-01 (#31), from the first real runs on the VPS: `infra-provision.yml` reads `LETSENCRYPT_EMAIL` from the repository secret or the variable; the deploy sudoers file no longer sets `requiretty` (sudo on Ubuntu 26.04 rejects it, which stopped `provision.sh` at the visudo check); `status.sh` prints `-` for tools that are not installed yet.
- FND-08 (#34): the first staging deploy failed its health check with HTTP 500 because MariaDB rejected the password in `shared/.env`: `random_secret` in `site.sh` had a `}` inside its `${2:-...}` default, so `:,.<>?-}` was appended to every charset and the `?-}` range added the backslash, which MariaDB reads as an escape and PHP literally. Secrets are now alphanumeric; `site.sh` rotates a non-alphanumeric `DB_PASSWORD` and re-asserts the database user (both sites were affected and rotated). `wp` on the server is a wrapper that silences WP-CLI 2.12's PHP 8.5 deprecations for the CLI only.
- FND-03 (#41): staging reported `blog_public = 1`: `DISALLOW_INDEXING` was defined for staging and development but nothing read it (the Bedrock plugin that does is not installed). Provisioning now sets Settings > Reading > search engine visibility from the constant; production stays visible. Staging was never indexable in practice (basic auth and `X-Robots-Tag: noindex`).
- FND-08 (#40): the deploy activates the plugins (WooCommerce first, then every plugin the `--no-dev` release installed) before `wp wc update`; the first deploy after `wp core install` on staging failed with "'wc' is not a registered wp command" because a fresh install activates none.
- FND-08 (#35): the #34 generator (`tr </dev/urandom | head -c`) exited 141 under `pipefail`; it now reads a finite 4 KiB and loops. `tests/infra/site-secret.sh` runs the shipped code under strict mode in CI.

### Security

- FND-08 (#39): `wp-cli.yml` loads the owner email and initial password from secrets only, and only for a command that references them; `infra-provision.yml` reads `LETSENCRYPT_EMAIL` from the secret only. A repository variable's value is printed in the logs of this public repository.
- OPS-07 / FND-08 (#36, 2026-11-02): the staging basic-auth exemptions for payment webhooks matched URI prefixes, so `/wp/wp-admin/install.php?wc-api=x` and `/wc-api/../wp/wp-admin/install.php` reached the WordPress installer of the freshly deployed, not yet installed staging site without credentials (verified from outside, HTTP 200). Staging was taken offline within minutes (the `current` symlink removed; no install had happened, the database was still empty). The exemptions now match whole URLs with no `.`, `%` or extra query string, `install.php` and `setup-config.php` are denied on both sites, and `tests/infra/nginx-staging-auth.sh` checks 31 cases against a real Nginx in CI. Evidence afterwards (`status`, #37): the staging database held only `wp_cigarholic_signups` (WordPress never installed) and the access logs show five installer requests, all GET, all from the verification probes; no POST.

### Not yet implemented

Payments and tax (PAY-01 to PAY-06, CMP-01; wait for the Stripe and PayPal test credentials), transactional mail through Postmark (B1), off-site backups (B2), monitoring (OPS-06), SEOPress, Complianz and GA4 provisioning, ship-time messaging, the manager handbook sections, accessibility checks. The ordered list is in `docs/STATUS.md`.
