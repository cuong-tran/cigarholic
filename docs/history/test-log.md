# Test log

What was executed in each session and what it showed, newest first, in the four groups the project requires (executed and passed / executed and failed / could not run here / not implemented). Moved here from `docs/STATUS.md` on 2026-11-13 (project revision). The test strategy, the coverage of the required matrix and the commands are in `docs/TESTING.md`; add a section here at the end of every session.

## Scheduled jobs on staging (2026-12-27, OPS-15; `c46d96d`)

- **Executed and passed:** CI on `main`, run 52140820570 (all six jobs); deploy staging with the new pause and resume steps (52140820605); `site-staging` (52141536334); the 19 due actions completed, none failed; an event scheduled one minute ahead ran without a page view; `status` shows the timer active, the last run successful and 0 past due (run IDs in `server-runs.md`).
- **Executed and failed:** one `status` run could not reach the server over SSH (52141637496); the repeat worked. One read-only WP-CLI run used a wrong field name (52141120355).
- **Could not run here:** reading the service journal (no SSH, no workflow prints it), so only the last run's result is known, not every run's.
- **Not implemented:** the production timer (OWNER-ACTIONS A13, owner only).

## Production release `v0.5.0` (2026-12-27, FND-04; `f24c71b`, run 52139828563)

- **Executed and passed:**
  - Deploy log read: pre-deploy snapshot taken, no database update, provisioning 4 changes, theme templates come from the theme, health HTTP 200.
  - Outside, without credentials: home, `/shop/`, `/cart/`, `/my-account/` and `/checkout/` show the coming-soon page with the signup form; WordPress 7.1.5 in asset versions; `/xmlrpc.php` and `install.php` 403; `/?author=1` 404; `www`, `max2lab.com` and `http://` 301 to the apex; HSTS sent.
- **Executed and failed:** nothing.
- **Could not run here:** anything behind the production login (no credentials); no `wp-cli.yml` run on production.
- **Not implemented:** an automated smoke test (WP-09).

## Scheduled jobs from the system clock (2026-12-27, OPS-15, local Mac without Docker)

- **Executed and passed:** `composer check`; `actionlint` apart from one SC2337 warning in an unchanged step; `shellcheck -S warning` on the new and changed files (the newer local shellcheck reports SC2337 in unchanged lines); `tests/infra/cron-units.sh` (with a stand-in for GNU `install -D`, no `systemd-analyze` on macOS); the past-due count command on staging.
- **Could not run here:** PHPUnit and Playwright (no Docker; CI runs them); the units on a real server.
- **After review:** the unit test compares the whole unit and checks the order of the deploy, install and restore steps; 14 broken copies each fail it. The restore clean-up and key check ran against a temporary local MariaDB with stubbed WP-CLI (clean run passes; silent failures and a missing table abort).
- **Not implemented:** nothing of WP-03's code. The server runs and the staging check follow the merge.

## Checks on the commit to tag for `v0.5.0` (2026-12-27, FND-04; `f24c71b`)

- **Executed and passed:**
  - CI on `main`, run 52135383596: all six jobs; PHPUnit 133 tests, 1,646 assertions and Playwright 38 of 38 on both the PHP 8.5.12 and 8.4.19 runtime jobs.
  - Deploy staging, run 52135383602: release 29, provisioning 0 changes, health HTTP 200.
  - Read only on staging (`docs/history/server-runs.md`): WordPress 7.1.5; `two-factor` enabled off; provisioning dry run 0 changes; HPOS 5 compatible, 0 incompatible, 0 uncertain; core checksums verify.
  - Outside staging, without credentials: `/`, `/shop/`, `/wp/wp-admin/`, `/robots.txt` and `/wp-json/` answer 401; `/xmlrpc.php` 403; `http://` 301 to `https://`; HSTS and `X-Robots-Tag: noindex, nofollow, noarchive` are sent.
  - #98 and #99 each had the code and security reviews of their own changes; the independent security review covers `v0.4.0..046e736` only.
- **Executed and failed:** nothing.
- **Could not run here:** the staging smoke test behind the login (no staging credentials); any production check.
- **Not implemented:** an automated staging smoke test (WP-09); a secret scanner in CI (WP-04).

## Owner check of the Vietnamese admin on staging (2026-12-27, ORD-17)

- **Executed and passed (by the owner, reported through the manager session):** logged in on staging, the Vietnamese WP admin looks good. Complianz screens are English, as expected: there is no Vietnamese pack (`docs/plugins.md`, `docs/manager-guide.md`).

## Independent security review for `v0.5.0` (2026-12-25, FND-04; independent Opus sub-agent, read-only)

Range: `v0.4.0` (`19533a9`) .. `origin/main` (`046e736`): 12 commits, 104 files, +7,895 / -521.

- **Executed and passed:**
  - **Secret scan:** no credentials found. Regex patterns over all added lines and every commit's patch (gitleaks and trufflehog are not installed), `strings` on the 17 added binaries. Only fake or test values and the public support address are present.
  - **Security read of the custom code in the range** (`Shipping\Tracking` and its email templates, Seed, Features, Plugin, DataModel, provisioning steps 02, 50 and 70, theme patterns, i18n scripts, `ci.yml`, and the permission check of WooCommerce's Order Fulfillments REST route): no finding that blocks the tag. The added PHP has no new request input, raw SQL, AJAX or REST registration or exec.
  - **Composer:** the locked commits and hashes of `composer/installers` 2.4.0, `vlucas/phpdotenv` 5.8.1, `composer-dropin-installer` 1.4 and WordPress 7.1.5 match upstream. The dropin installer was scanned, not fully audited.
  - Pre-existing issues re-confirmed and unchanged by this tag: WP-01, WP-05, WP-13.
- **Executed and failed:** nothing.
- **Could not run here / not examined:** the live servers, the production `.env`, GitHub settings, the contents of the language pack zips, third-party plugin code beyond the WooCommerce parts named, the sample-photo development scripts line by line; no dynamic testing.
- **Not implemented:** a scanner in CI (WP-04).

## Release checks for `v0.5.0` (2026-12-25, FND-04; staging at `1b6c5f6`)

- **Executed and passed:**
  - Outside staging, without credentials: `/`, `/shop/`, `/wp/wp-admin/`, `/robots.txt` and `/wp-json/` answer 401; `/xmlrpc.php` 403; `http://` 301 to `https://`; HSTS and `X-Robots-Tag: noindex, nofollow, noarchive` are sent.
  - On the server, read only: the runs of 2026-12-25 in `docs/history/server-runs.md`, including the provisioning dry run (0 changes).
  - HPOS, plugin by plugin (source of the installed versions, then `wp wc hpos compatibility-info` on staging):

    | Plugin | Declares `custom_order_tables` | Listed on staging |
    |---|---|---|
    | WooCommerce 11.2.2 | provides HPOS | not listed (the platform) |
    | WooCommerce Stripe Gateway 11.1.1 | yes | compatible |
    | WooCommerce PayPal Payments 4.2.0 | yes | compatible |
    | Stripe Tax 2.2.0 | yes | compatible |
    | Google Analytics for WooCommerce 2.4.4 | yes | compatible |
    | SEOPress 10.4 | yes | compatible |
    | Complianz 7.5.7, FluentSMTP 2.4.5, Redis Object Cache 3.0.0, Two Factor 0.17.0, Modern Image Formats 2.7.1 | no | not listed: WooCommerce does not treat them as WooCommerce plugins |
    | `cigarholic-core` (must-use) | yes (`Plugin.php`) | not listed (must-use) |

- **Executed and failed:** nothing.
- **Could not run here:** the staging smoke test behind the login (`docs/CHECKLIST.md` section 2; store-level checks in `docs/runbooks/health-check.md`) and the Vietnamese screens: they need the staging basic-auth and WordPress credentials. The owner or manager does them in a browser (A11). Production was not touched.
- **Not implemented:** an automated smoke test against staging (WP-09).

## Tests executed after the 2026-12-25 merges (FND-13: #94, #97, on `main` and staging)

- **Executed and passed:** CI on `main` at `c1abfc0` (run 51777589204) and at `1b6c5f6` (run 51784037475); on the latter PHPUnit 133 tests, 1,646 assertions and Playwright 38 of 38 on PHP 8.5.12 and on 8.4.19. Staging deploys 51777589126 and 51784037500: health HTTP 200, provisioning 0 changes.
- **Executed and failed:** nothing.
- **Could not run here:** the staging pages and WP admin were not opened (no staging credentials in this session); production was not touched.
- **Not implemented:** nothing.

## Tests executed for the WordPress 7.1.5 security update (2026-12-25, FND-13, local Mac without Docker)

- **Executed and passed:** `composer check` (validate, lint, PHPCS, PHPStan) and `npm run lint` on PHP 8.6; `composer audit` (no advisories); `scripts/i18n.sh --check`; `composer install` from the new lock file puts core 7.1.5 in `web/wp` and the Vietnamese core pack in `web/app/languages`. Releases checked against wordpress.org (`version-check`, `stable-check`, the 7.1.5 announcement): 7.1.5 is the newest 7.1.x.
- **Executed and failed:** `make up` (Docker is not installed on this Mac).
- **Could not run here:** `make test` and `make e2e`, including `AdminVietnameseTest` and `admin-language.spec.js`; the CI runtime job on the pull request runs both suites. Staging and production.
- **Not implemented:** nothing.

## Tests executed in the ORD-17 session (2026-12-11: WP admin in Vietnamese, local Mac without Docker)

Host: macOS, PHP 8.6.0 (the project targets 8.3 to 8.5; WooCommerce 11.2.2 raises `is_a()` deprecations on 8.6, hidden by a local mu-plugin that is gitignored), MariaDB 13.1 installed with Homebrew and run from a scratch directory, PHP's built-in server with four workers, WP-CLI 3.0.1, Playwright Chromium 153. There is no Docker on this Mac, so `make up`, `make test` and `make e2e` were not used; the same suites were run against that stack.

- **Executed and passed:**
  - **CI on PR #90 (run 48796106650, head 5741b01): all five jobs green** (shell and workflow lint, JS and CSS lint, PHP 8.3, PHP 8.5, Runtime PHP 8.5.12 with PHPUnit 133 tests / 1,646 assertions and Playwright 37 passed). Earlier heads failed on a PHPCS warning in the new test (fixed with a reasoned ignore), the missing `xgettext` on the runner (gettext is now installed in the step) and the `.pot` source-reference wrapping that differs between gettext versions (the check ignores `#:` lines).
  - `composer check` (validate, lint of 119 files, PHPCS, PHPStan on 81 files) and `npm run lint`.
  - PHPUnit, whole suite: **133 tests, 1,646 assertions, OK** (123 before, 10 new in `AdminVietnameseTest`, after the review of PR #90: storefront-leak fix, premises asserted in every test).
  - Mutation checks by hand, each failed as it should and was reverted: language packs moved away from `web/app/languages` (3 failures; the others fail on their premise too); `cigarholic-core/languages` moved away (3 failures); `add_filter( 'woocommerce_email_setup_locale', '__return_false' )` added (the customer's processing email and the shipping email come out Vietnamese: 2 failures); site language set to `vi` (`wp option update WPLANG vi`): the anonymous-visitor Playwright test fails on `lang="en-US"`.
  - Playwright on the local stack, chromium project: `admin-language.spec.js` (2), `coming-soon.spec.js`, `brand.spec.js`, `seo.spec.js`, `robots.spec.js`, `ship-time.spec.js` and the rest: 27 passed in the full run; `admin-language.spec.js` and `coming-soon.spec.js` passed again, twice, on a rerun with four server workers.
  - Real install: `wp core install`, `wp cigarholic provision` (99 changes, second run 0, step `02-admin-language` logs "ok"), `wp cigarholic seed`, `WPLANG` empty; a screenshot of the product screen in Vietnamese (`docs/history/ORD-17-admin-vietnamese.png`).
  - `composer install --no-dev` in a clean directory from the committed lock file: the pinned packs land in `web/app/languages` (core files, and `plugins/` with WooCommerce, SEOPress, Two Factor, FluentSMTP, Modern Image Formats).
  - Review-round mutation checks, each failed as it should and was reverted: packs moved away (9 of 10 tests fail, all but the theme-overlap test); `msgctxt "product data tab"` removed from the `.po` (`test_no_theme_string_is_translated` and `scripts/i18n-check-theme.php` fail); "Track your package" translated (`test_customer_facing_strings_have_no_vietnamese` fails); `woocommerce_email_setup_locale` returning false (both customer email tests fail); `WPLANG=vi` and a front-end `locale` filter following the logged-in user (the storefront Playwright spec fails).
  - `scripts/i18n.sh --check` (`.pot`, `.po`, `.mo`, JSON are current; no committed file is orphaned; no string is shared with the theme; now also a CI step), `msgfmt --check` on the `.po`.
- **Executed and failed:**
  - First full Playwright run: `admin-language.spec.js` timed out on its first request because PHP's built-in server was single-threaded; passed with `PHP_CLI_SERVER_WORKERS=4`. Not a product defect.
  - Playwright `admin-urls.spec.js` (2 tests: the `/wp-admin/` redirect and 301s need Nginx), `storefront.spec.js` "checkout with Cash on delivery produces an order and an email" and `tracking.spec.js` "manager ships an order" (both read Mailpit): fail on this stack for lack of Nginx and Mailpit, not because of the change. CI runs them on the real Compose stack.
  - During development, `ProvisionTest::test_all_steps_apply_once` failed after the new test class ran first (the global rewrite object kept `/%postname%/` after the transaction rolled back); fixed in the new test's `tear_down`, not by touching `ProvisionTest`.
- **Could not run here:** the Compose stack, Nginx, Mailpit and Valkey; the staging and production servers; PHP 8.3 and 8.5 (only 8.6 is installed); the Mobile Playwright project; CI (it starts with the PR).
- **Not implemented:** translations of the theme (`web/app/themes/cigarholic`: pattern titles, template part names) and of the WP-CLI output; Vietnamese for the six plugins that have no pack (listed in `docs/plugins.md`); a Vietnamese `wp i18n make-json` (`scripts/i18n-json.php` does the same job without WP-CLI's i18n package).

## Tests executed in Turn 12 (2026-11-13: project revision, documents only)

- **Executed and passed:**
  - Three read-only audits (custom plugin, theme and provisioning; infrastructure and workflows; tests), then each high finding re-read in the code: the `Run` step of `wp-cli.yml`, the missing `environment:` in `infra-provision.yml`, the sudoers file, `backup.sh` and its service unit, the absence of `DISABLE_WP_CRON` and of any reader of `POSTMARK_SERVER_TOKEN`, `client_ip()` and `Turnstile::verify()`.
  - Read from GitHub: the open Dependabot PRs and their CI runs. #79 (WooCommerce 11.3.0): PHPUnit 123 tests, 5 failures, all in `ShippingTrackingTest` (four `400` answers from the fulfillment REST route, one changed template). #76: `npm ci` fails on a stylelint peer conflict. #77: green.
  - A script over the new and changed documents: every relative link resolves, every `WP-`, `DEC-`, `TD-` and feature ID that is referenced is defined, and the priority totals of `docs/FEATURES.md` section 8 match a count of its rows.
- **Executed and failed:** nothing.
- **Could not run here:** anything on the server (no SSH; the review's "to confirm on the server" items wait for their work packages); staging pages (basic auth).
- **Not run because nothing they test changed:** `composer check`, PHPUnit, Playwright. The last results on this code are CI on #75 (green) and Turn 10 below.
- **Not implemented:** every fix the review lists; they are work packages WP-01 to WP-14 in `docs/PLAN.md`.

## Tests executed in Turn 10 (2026-11-06: sample photos)

- **Executed and passed (sandbox, Compose stack):**
  - All 15 images rendered by `node scripts/sample-photos/render.mjs` (48 frames each, about 25 minutes): hero 1440 × 1080, six category cards 1200 × 800, workshop 1400 × 1050 (WebP, 21 to 37 KB); seven product images 1200 × 1200 (JPEG, 69 to 111 KB). Each checked by eye; none shows cigars or tobacco.
  - `make seed` on a stack seeded before the photos: the seven GD placeholders were replaced by the JPEGs (attachments 11 → 18, AVIF thumbnails generated by `webp-uploads`), a second run changed nothing; after the photos were re-rendered, one more replacement (18 → 25), then again nothing.
  - `composer check`, `npx eslint` on the new files; PHPUnit 123 tests / 1453 assertions (`CatalogSeedTest`: photos attached, replaced once, kept when an upload fails); Playwright 35/35, including `brand.spec.js` "homepage photos load, are described and stay light".
  - Mutation check: with the upload-failure fallback removed, `CatalogSeedTest` fails.
  - Screenshots of the homepage (desktop full page, phone) and the shop: every image slot shows a photo.
  - `code-review` (medium): first run used a stale `origin/main` and reviewed 135 files of already-merged code (10 findings, all outside this change; none acted on here). Second run on this branch: 9 findings, 8 fixed (upload failure kept the image, unreadable hash, 8-bit frame averaging, local file server path check and directories, argument validation, WebGL context release, e2e body read), 1 left by design (an old placeholder attachment stays in the media library: deleting media on staging is avoided).
  - `security-review`: no findings.
- **Executed and passed (staging):** deploy run 42199954917 (release 24, 0 provisioning changes, health 200); `wp-cli.yml` `cigarholic seed` run 42200148851 (7 updated) and the read-only check 42200214991 (all seven images are the new JPEGs). Staging is behind basic auth, so the homepage there was not viewed from the sandbox; the same theme files are verified in the Compose stack.
- **Not done:** production; the homepage images go live with the next owner tag (behind coming soon).

## Tests executed in Turn 9 (2026-11-06: #71, SHP-04)

- **Executed and passed (sandbox, Compose stack):**
  - First, WooCommerce's feature as it ships: option `woocommerce_feature_fulfillments_enabled` on, a processing order, the order screen's panel in Chromium (items ticked, a USPS number, **Find info** → provider USPS and the USPS tracking link, **Fulfill items**), the badge "Fulfilled", order notes for the shipment and the email, the email in Mailpit. The flow works; the email had "Woo!", the carrier as `usps`, empty lines and links without tracking, and a "My Account > Orders" link to `/wp/my-account/orders/` (WooCommerce builds it with `site_url()`, Bedrock's core path: a 404).
  - With #71: guest, registered customer, two-package and no-tracking orders through WooCommerce's fulfillment REST route; subjects "Your Cigarholic order N has shipped", "Part of your …", "The rest of your …"; carrier names; button; account link only for the customer; no "Completed order" email; HTML rendered in Chromium; My Account → order "…Completed. It has shipped." with the tracking number linked.
  - `composer check`, `npm run lint`; PHPUnit 121 tests / 1395 assertions (`ShippingTrackingTest`: 8 tests through WooCommerce's REST route, plus a guard that fails when WooCommerce changes one of the four overridden templates); Playwright 34/34 (`tracking.spec.js`: the manager's panel with a USPS number, then the email in Mailpit); provisioning 3 changes on the running stack, then a dry run 0.
  - Mutation checks: with `Tracking`'s hooks off 3 of its tests fail; without the auto-fulfillment guard its test fails.
  - `code-review` (high, 8 findings; 2 fixed, 1 documented in the manager guide, 5 left with reasons in #71) and `security-review` (nothing at confidence 8 or more).
  - CI green on all 5 jobs of #71's head (runtime job: fresh install, provision, PHPUnit, Playwright on PHP 8.5.12).
- **Executed and passed (staging):** release 23 (run 42169654778): provisioning 4 changes, step 85 `ok`, health HTTP 200; `wp-cli.yml` 42169820853 confirmed the feature on, its tables created and the three emails enabled. A shipment on staging itself was not entered (no paid order there; the flow is covered by CI's runtime job on the same code).
- **Executed and failed, then fixed:**
  - Email tests after the first sent nothing: WordPress's test case restores the hooks after each test and so dropped the email triggers WooCommerce's mailer adds when it is first created inside a test; the bootstrap creates the mailer before the suite saves its hooks.
  - The "Part of" subject fell back to WooCommerce's text in the same process: WooCommerce stores the first default subject it computes in the email object's settings, so "is this still the default?" cannot be answered by comparing strings; the class reads the saved setting.
  - PHPStan on the data store's magic `read_fulfillments()` (now resolved from WooCommerce's container with its interface) and a redundant `is_array`; PHPCS alignment.
- **Found on the way:**
  - WooCommerce's own default subject switches singular/plural only for the first email in a PHP process (same cache); irrelevant on the servers (one email per request) and replaced by the store's subject anyway.
  - An order whose unshipped items are refunded keeps its fulfillment status: WooCommerce's refund hook returns early without recomputing it, so such an order is not completed by itself (manager guide: complete it by hand).
  - The footer's newsletter column shows two different consent sentences: the signup block's own ("We only email you about the store opening and new pieces…") and the footer's ("A few emails a year about humidor care…"); one should go (next actions).
- **Could not run here:** a real inbox (no transactional mail before B1); staging pages from outside (basic auth).

## Tests executed in Turn 8 (2026-11-05 and 06: #62, #63, #65, #66, #67)

- **Executed and passed (sandbox, Compose stack):**
  - Dependabot #62 + #63 merged together in a scratch worktree, installed over a stack built on `main` (WooCommerce 11.2.1): `wc update` ran the one 11.2.2 function, provisioning dry run 0 changes, `composer check` with the new stubs, PHPUnit 106 tests, Playwright 28/28. `main`'s lock after the merges is byte-identical to the tested one.
  - #65: `ProvisionTest` 9 tests; the new coming-soon test fails when step 80's line is removed (mutation check).
  - #66: with `blog_public` 1 (production's condition) the stack rendered `index, follow` on `/cart/` and `/my-account/` before the step; `provision --step=75-seo` 8 changes, then a full dry run 0; PHPUnit 111 tests / 1276 assertions (SEOPress robots tag rendered for cart, checkout and account, `index, follow` again without the meta; WebSite node); Playwright 33/33 with `seo.spec.js`; the WebSite-name test fails without the filter.
  - #67: PHPUnit 113 tests / 1301 assertions (`EmailNextStepsTest` on WooCommerce's real email classes, HTML and plain text); Playwright 33/33, the checkout test now opens the buyer's processing email in Mailpit; both new tests fail without the hook; screenshot of the email from Mailpit.
  - `composer check` and `npm run lint` on every PR; CI green on every head (5 jobs).
- **Executed and passed (staging and production):** the staging deploys in "Server" (releases 18 to 22). From outside, production `/cart/` and `/my-account/` answer `index, follow` (to be fixed by `v0.4.0`), its page sitemap lists `/cart/`, `/checkout/`, `/my-account/`, and `post-sitemap1.xml` holds only `/journal/`.
- **Executed and failed, then fixed:**
  - The coming-soon test counted 4 dry-run changes after other tests (the known `$wp_rewrite` leftover); it resets the permalinks like its neighbour.
  - `seo.spec.js` failed 4/4 against SEOPress's defaults (as intended before the step).
  - The SEO PHPUnit tests first ran without SEOPress (the bootstrap now loads it with its activation defaults), and SEOPress only strips WooCommerce's noindex when WooCommerce is in `active_plugins` (the test lists it, as on the servers).
  - PHPCS alignment and a reserved parameter name.
- **Found on the way:**
  - SEOPress removes WooCommerce's `noindex` from cart, checkout and account on a public site and prints `index, follow` (fixed by #66 on staging; production with `v0.4.0`).
  - SEOPress's default archive title template drops the site name ("Shop -"), and its WebSite node takes the whole home title as the site name (both fixed in #66).
  - The footer's social links point to the networks' home pages, not to Cigarholic profiles (OWNER-ACTIONS B13).
- **Could not run here:**
  - Google's Rich Results Test and Search Console (coming soon, SEO-04 not started).
  - A real inbox check of the emails (no transactional mail before B1).
  - Lighthouse.
  - Staging pages from outside (basic-auth credentials are not readable from the sandbox).

## Tests executed in Turn 7 (2026-11-04: #58, #59, #60)

- **Executed and passed (production from outside, after `v0.2.0`):** `/`, `/shop/`, `/cart/`, `/my-account/` 200 (coming-soon page); `/checkout/` 302 to the cart; `/?author=1` 404; `/robots.txt` 200 `text/plain`; `/sitemaps.xml` 200 XML; `/wp-admin` 301 into `/wp/`; installer and `xmlrpc.php` 403; theme fonts, the PNG site icon and the WebP logo 200 with the right types; HSTS and the security headers; no `googleapis` in the page.
- **Executed and passed (sandbox, Compose stack):**
  - Static checks: `composer check` and `npm run lint` on every PR.
  - PHPUnit: 94, then 99, then 106 tests (1227 assertions).
  - Playwright: `make e2e` 28/28 on #59 and #60.
  - #58: `make up` from scratch ran the new-store defaults in provisioning. A real admin login and page view followed, then `provision --dry-run` showed 0 changes.
  - #59: saving 3/5, 4/4 and 1/2 in the WooCommerce settings form changed the product page each time.
  - #60: a Cash-on-delivery order shows the card with the Card style (Ash tint, 1 px border) and its order number.
  - CI green on every PR head (5 jobs, including the runtime job).
- **Executed and failed, then fixed:**
  - #58's test against the old step 10: after provisioning, the first admin visit set theme sync to `yes`, the email base colour to `#9c5034` and the body background to `#eee9e0`.
  - #59's first mini-cart locator.
  - #60's first card wrapper rendered unstyled, because WordPress gives each Card group its own `is-style-card--N` class.
  - Lint findings on all three (PHPCS array style, a docblock type, WooCommerce's filter name, an eslint browser global).
- **Found on the way:**
  - The production coming-soon page is a Site Editor copy (A9).
  - Coming soon had been switched off on staging (A9).
  - `/favicon.ico` answers Nginx's 404 on production. Browsers use the `<link rel="icon">` PNGs, so nothing is broken, but a request log shows the 404s; WordPress would redirect it to the site icon if the vhost passed it to PHP (small follow-up with the next vhost change).
- **Could not run here:** Lighthouse (not in the sandbox image); a look at the staging pages (basic-auth credentials are not readable from the sandbox).

## Tests executed in Turn 6 (2026-11-03, CNT-01 PR 4)

- **Executed and passed (sandbox, Compose stack):** `composer check`, `npm run lint`, balanced block comments (27 files), `jq` on `theme.json`, PHPUnit 93 tests / 1117 assertions (step 85 also reports `page-checkout` and `checkout-header`), provisioning re-run (step 85 `ok` for all six watched files), Playwright `brand.spec.js` 11/11 including three new tests: WooCommerce pages follow the brand (sorting field, left-aligned cards, gallery fills its column, quantity signs and box, tabs, cart title aligned, Forest checkout header with logo, Ash tint fields with a Stone border, `#9b1c1c` validation text), no sideways scroll at 320/390/782/800/834/1024/1440 px on the shop and a product page, and AA contrast on home, shop, product, cart, checkout and account. An audit script covered 16 pages at 390 and 1440 px (shop, category, search, empty and full cart, mini cart, checkout, order received, account pages, 404): no contrast failure, no overflow.
- **Executed and failed, then fixed:** the three new tests fail on the theme from `main` (browser-grey sorting field, 24 px overflow at 782 px, the quantity `+` at 4.35:1). The overflow sweep (320 to 1300 px) traced the tablet overflow to the Turnstile widget in the footer signup column (782 to 850 px), not the mini-cart drawer.
- **Executed and passed (CI and staging):** CI green on every #56 head (b504044, f41f3c2 with the review fixes, be32cd7), including the runtime job (install, provision, PHPUnit, Playwright). After the merge, staging release 14 (run 41699313149): provisioning 0 changes, step 85 `ok` for all six watched files, health HTTP 200.
- **Could not run here:** a logged-out look at the account login form and the cart (coming-soon mode serves the launch page to visitors; checked logged in). Lighthouse is not in the sandbox image (Core Web Vitals still to be measured on staging, see next action 2).

## Tests executed in Turn 5 (2026-11-03, CNT-01 PR 1)

- **Executed and passed (sandbox, Compose stack):** `composer check` (lint, PHPCS, PHPStan level 6), `npm run lint` (eslint, stylelint), PHPUnit 89 tests / 1066 assertions (new `ThemeContrastTest`: declared pairs, palette rules, email pairs, Forest registration), provisioning re-run (email colours `#1f2b25` / `#eee9e0` / `#f7f4ef` / `#1a1815` / `#5e574e`), Playwright 18/18 (new `brand.spec.js`: fonts served, loaded and painting the H1 per Chromium's platform-font report, no Google Fonts requests, Forest ground at least one viewport tall, Gold focus ring, `#f2a08a` error on Forest, AA contrast of every visible text on coming soon, home and shop). Screenshots at 1440 and 390 px of coming soon (plain and error state), home, shop and a product.
- **Executed and failed, then fixed:** the page contrast check found Cedar links on Sand `#e3dcd0` at 4.27:1 ("Shop all humidors", the newsletter's privacy link); Sand was dropped as a token (`neutral-1` is now the Ash tint) and a palette-rules test added so a ground without rules fails in PHPUnit. PHPCS flagged `file_get_contents` in the new test (now `wp_json_file_decode`); eslint needed the browser globals used inside `page.evaluate`. After a mouse click the focused signup button turned Ash (the button `:focus` style copied hover); removed, keyboard focus shows the ring.
- **Could not run here:** Lighthouse (no Lighthouse in the sandbox image; Core Web Vitals to be measured on staging after merge).

## Tests executed in Turn 5 (2026-11-03, #49)

- **Executed and passed:**
  - Before the fix, from outside: production `/robots.txt`, `/wp-sitemap.xml`, `/sitemap.xml`, `/sitemaps.xml` 404 `text/html` (Nginx's page); `/wp-sitemap.xsl` 404 from WordPress (`xsl` is no static extension; SEOPress switches core sitemaps off).
  - `tests/infra/nginx-staging-auth.sh` 69 cases locally and in CI; the same script against three broken copies of the template (the `main` one, the static regex moved first, `=404` fallbacks) fails as it should; `nginx -t` on the complete rendered staging vhost.
  - `composer check`, `npm run lint`, `shellcheck -S warning`; on the Compose stack `make test` 84 tests / 922 assertions, `make e2e` 15/15; CI green on all 5 jobs.
  - After the merge: the server runs and outside checks in "Server" and "Where we are".
- **Executed and failed, then fixed:** PHPCS on the new class's file docblock (lower-case first word).
- **Found on the way:** WordPress has not written `Disallow: /` for a non-public site since 5.3 (it relies on the noindex meta tag), so staging's robots.txt would have invited crawlers; `Seo\RobotsTxt` closes that.
- **Could not run here:** a request for staging's robots.txt with credentials (basic-auth secrets are not readable from the sandbox); WordPress's output on staging was checked through WP-CLI instead, and the vhost is the same template as production's.

## Tests executed in Turn 4 (2026-11-03)

- **Executed and passed:**
  - Production from outside after release 2 (curl through the sandbox proxy): the table in "Where we are". Also `wp-json/wc/store/v1/products` 200 `[]`, `/robots.txt` 404 (see next actions), `/feed/` and oEmbed reachable during coming-soon (they named `owner` and served the sample post, fixed in #45 for `v0.1.1`).
  - `composer check` on both PRs; `make test` 76 tests (#45) then 82 tests / 918 assertions (#46); `make e2e` 14/14 on both PRs; CI green on #45 (5 jobs).
  - On the Compose stack: author URLs 404, users sitemap 404, feed and oEmbed show "Cigarholic" for a probe post. Two-factor in a real browser (Playwright script): grace notice with the deadline and full access; grace moved into the past → `edit.php` redirects to `profile.php#two-factor-options`, menu Dashboard and Profile only, `/wp/v2/settings` 403 with a valid nonce; TOTP enrolled from that state with a computed code → `wp two-factor status admin` `using_2fa true`, products page back at once.
- **Executed and failed, then fixed:** the new ProvisionTest first failed (earlier tests leave `$wp_rewrite` at `/%postname%/` in memory after the rollback; the test resets it); the first restricted-state browser run stopped at WordPress's "not allowed" page because `wp-admin/menu.php` refuses pages before `admin_init` (now also hooked on `admin_page_access_denied`, asserted in the test).
- **Could not run here:** a login on production (the owner's account; I never use the owner password); the `v0.1.1` production deploy (needs the owner's tag).

## Tests executed in Turns 1–2 (2026-10-30 / 31)

- **Executed and passed:**
  - Static checks on every PR, locally and in CI: `composer check` (parallel-lint, PHPCS WordPress-Extra + Docs + PHPCompatibilityWP, PHPStan level 6), `npm run lint` (eslint, stylelint), shellcheck, actionlint. CI green on PRs 6 to 12 (PHP 8.3 and 8.5 legs).
  - Runtime in the sandbox: image build through the proxy, `make up` on `main` (WordPress 7.1.4 installed, 12 plugins active, theme active, provisioning applied 66 changes then 0, HPOS enabled, 9 draft pages + home/journal, Primary navigation, Cash on delivery in development), Valkey object cache connected, mail trapped by Mailpit, WordPress HTTP API reaching Turnstile and wordpress.org through the gateway CA; anonymous `/` is the coming-soon page with one signup form and no navigation.
  - PHPUnit in the php container (`make test`): 71 tests / 839 assertions on `main` (features/toggles, hardening, signups, announcement bar, contact form, roles, provisioning idempotency, catalog data model, SKU rules, spec table, CSV import, catalog check, seed); also green in the CI runtime job on every PR.
  - Playwright (`make e2e`): 10/10 on desktop and mobile, twice in a row: coming-soon page for visitors with a real signup through the Turnstile test widget, duplicate accepted, invalid refused, administrator sees the store; shop → product page with spec table → cart → Cash-on-delivery checkout → order received → order emails in Mailpit (the thin P0 vertical slice of brief section 2, with the development gateway).
  - Theme render on the stack: `/`, `/shop/`, `/cart/`, `/my-account/` 200 with the right h1, `/nonexistent/` 404, empty `/checkout/` 302, coming-soon template for anonymous visitors.
  - Infrastructure dry runs: full `provision.sh` + `site.sh staging|production` in an `ubuntu:26.04` container (idempotent second run; nginx 1.28.3, PHP 8.5.4, MariaDB 11.8.6, Valkey 9.0.4), Deployer recipe parsing (`list`, `tree deploy|rollback`, `config`), Cloudflare scripts `--dry-run`.
  - FEATURES priority recount after the reconciliation; RDAP and DNS checks of both domains.
- **Executed and failed, then fixed:** PHPUnit 11 against the WordPress test suite (moved to 9.6); Composer source clones of PHPStan/PHPUnit too large for the sandbox (phars instead, ADR 0007); PEAR's HTTP/1.0 download of phpredis (curl + `docker-php-ext-install`); Compose bake entitlements (plain `docker build`); container TLS without the gateway CA (CA mounted, `https_ssl_verify` in development); `woocommerce_store_pages_only` defaulting to `yes` (provisioning pins `no`).
- **Executed and failed (expected, owner action):** `infra-provision.yml` → `status` on 2026-10-31: SSH host key mismatch against the pinned `SSH_KNOWN_HOSTS` (server reinstalled after the scan); the workflow refused to connect, which is the intended behaviour of host-key pinning.
- **Could not run here:** anything on the VPS beyond that check (no SSH from the sandbox by design): provisioning, Deployer end to end, Let's Encrypt, backups to B2; Stripe/PayPal test checkout (staging only, test keys not yet provided); the storefront smoke test end to end (needs seeded products from CAT-03); axe/Lighthouse budgets.
- **Not implemented yet:** ORD-05 full manager guide (grows per feature), OPS-06 monitoring runbook, the PHP 8.5 gate on staging (needs the server).

## 2026-12-28, CAT-10 shipping class names (Mac without Docker: PHP 8.6.0, throwaway local MariaDB)

- **Executed and failed, as intended:** `CatalogCsvTest` with the new assertions on the unfixed code: 2 failures (the template names `Humidor`, `Oversized humidor`, `Accessory`; after provisioning, the imported humidor gets class `humidor-2`).
- **Executed and passed:** after the fix, PHPUnit 134 tests, 133 pass; `composer check` clean; `scripts/i18n.sh --check` clean.
- **Executed and failed, unrelated:** `OrderNextStepsTest::test_block_render`, also on the unchanged code here: a PHP 8.6 deprecation from WooCommerce is printed into the rendered block. CI runs 8.5 and 8.4.
- **Could not run here:** Playwright; any check of staging or production.
