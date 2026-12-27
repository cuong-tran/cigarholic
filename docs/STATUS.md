# Status

Where the Cigarholic build is today. A fresh agent reads `CLAUDE.md` (which imports `AGENTS.md`), this file, then `docs/HANDOVER.md`. Kept short on purpose: history lives in `docs/history/`, the work in `docs/PLAN.md`, the owner's list in `docs/OWNER-ACTIONS.md`.

Last updated: 2026-12-28: **the store management guide is written in English and Vietnamese (`docs/store-guide.en.md`, `docs/store-guide.vi.md`, ORD-05, DEC-45; documents only). Screenshots and a walk through the screens on staging are still to do (WP-19).** Before that, 2026-12-27: **OPS-15 (scheduled jobs from the system clock) is implemented and waits for merge and server runs; taken ahead of WP-01 on the owner's request.** Earlier the same day: **two-factor is switched off for production during development (DEC-43); it takes effect with the next tag and blocks the launch until it is on again.** Earlier: 2026-12-25: **ORD-17 (WP admin in Vietnamese, per user, #90), the `composer audit` fixes (#94) and the WordPress 7.1.5 security update (#97) are merged and on staging, not on production.** Earlier: 2026-11-13, Turn 12: **project revision.** Every document was read and the code, infrastructure and tests audited; the architecture stays (ADR 0010); the documents were restructured and 22 features added. No code, configuration or server changed in this turn.

## Where we are

| | |
|---|---|
| Milestone | **M1 "Coming soon live" reached 2026-11-03.** Next: **M1b "Safe to keep live"** (backups, monitoring, mail, form protection, scheduled jobs, approval gaps), then M2 "Store works on staging" (waits for payment test credentials). `docs/ROADMAP.md` |
| Production | `https://cigarholic.com`, release 6, tag **`v0.4.0`** (`19533a9`, 2026-11-06). Coming-soon page with email signup for every visitor; WordPress 7.1.4, WooCommerce 11.2.2, 11 plugins active, HPOS on, object cache on, two-factor required for administrators and shop managers until the next production deploy (DEC-43). No products. `www`, `max2lab.com` and `http://` redirect to the apex; Let's Encrypt certificate to 2027-01-31 |
| Staging | `https://staging.cigarholic.com`, `main` at #99 (`f24c71b`, release 29, deploy run 52135383602 on 2026-12-27, health HTTP 200), WordPress 7.1.5. Everything on production plus tracking numbers and the shipping email (SHP-04), the sample photos, Vietnamese selectable in WP admin (ORD-17), and two-factor not required. Basic auth, `noindex`, coming soon on, seven `SAMPLE-` products (products as last checked before the 2026-12-25 deploys) |
| Waiting for a tag | **`v0.5.0`** at `f24c71b` (OWNER-ACTIONS A11): SHP-04, the sample photos, ORD-17, two-factor off and the FND-13 updates to production, including the WordPress security release (risk 7). `CHANGELOG.md` 0.5.0 lists what was checked and what was not: the logged-in staging smoke test is still open |
| In progress | Nothing in flight. First open package: `docs/PLAN.md` WP-01 |
| Open PRs | Dependabot #76 (npm tooling), #89 (dev tooling), #91 (WooCommerce and plugins), #96 (WooCommerce's Vietnamese pack 11.4.1). Handled by WP-02 |
| Blocked on the owner | B2 backups, B3 monitoring, B1 Postmark, B6 Turnstile (all four are M1b); B4 and B5 payment test credentials (M2); B9 and B12 catalog; A12 repository protection; B14 where the stock is |

## Risks that are open on the live site

Found by the review of 2026-11-13 (`docs/ARCHITECTURE.md` section 7). None has caused harm that we know of; each has a work package.

1. **The owner's production approval can be bypassed** by a WP-CLI workflow run against staging, and three workflows act on production without it (WP-01). Until fixed, agents run `wp-cli.yml` with plain WP-CLI arguments only and never dispatch `infra-provision.yml` actions on production without the owner saying so in the session.
2. **No backup leaves the server and the nightly backup fails every night** for lack of credentials; only pre-deploy database dumps exist, on the same disk (WP-07, B2).
3. **Nothing watches the site** (B3).
4. **Scheduled jobs are not driven by anything** but chance page views until the OPS-15 timers are installed (WP-03, implemented 2026-12-27, on no server yet). On staging it is confirmed that nothing runs at all: the loopback answers 401, and on 2026-12-27 19 Action Scheduler actions and 24 cron events were due, the oldest since 2026-11-02. Production has not been measured. After merge: `site-staging`, then before the next production tag `site-production` (OWNER-ACTIONS A13). Two limits: installing or repairing the timer needs root SSH (after `disable-root-login`, only the provider console), and a production database restored into staging keeps its webhooks, mail settings and any non-payment secrets (WP-07).
5. **Mail cannot be delivered**, and supplying the Postmark token alone will not change that (WP-06, B1). A contact message would be lost; the contact page is still a draft, but its REST route is live.
6. **The public signup and contact routes can be flooded**: the rate limit trusts a header the client sets, and Turnstile is not configured (WP-05, B6).
7. **Production runs WordPress 7.1.4; [7.1.5](https://wordpress.org/news/2026/11/wordpress-7-1-5-release/) is a security release** (2026-11-18). The update is on `main` (#97) and on staging; production gets it only with a tag the owner approves.
8. **Two-factor is switched off for production during development** (owner decision, DEC-43), from the next production deploy. It must be on again before launch (`docs/CHECKLIST.md` section 3, OWNER-ACTIONS C6).

## Tests, latest totals

On `main` at `f24c71b` (#99; CI run 52135383596, 2026-12-27): **green**, all six jobs. PHPUnit **133 tests, 1,646 assertions** and Playwright **38 of 38**, on both the PHP 8.5.12 and 8.4.19 runtime jobs; `composer audit` clean in both lint jobs. `main` was red at `composer audit` from the merge of #90 (run 51764861799) until #94.

Before that, on `main` (CI run of #75, and Turn 10 in the sandbox): `composer check` and `npm run lint` clean; PHPUnit **123 tests, 1,453 assertions**; Playwright **35 of 35**; infrastructure tests green. The ORD-17 branch, run on a Mac without Docker (local MariaDB and PHP's built-in server): PHPUnit **133 tests, 1,646 assertions**, Playwright 2 new tests green, the rest of the chromium project green except four that need Nginx or Mailpit (`docs/history/test-log.md`); CI on the PR (run 48796106650, head 5741b01, all five jobs green) shows PHPUnit **133 tests, 1,646 assertions** and Playwright **38 of 38**. Turn 12 changed documents only; what was run is in `docs/history/test-log.md`. What the suite does not cover is in `docs/TESTING.md` section 5: of the twelve required matrix rows, one is covered, eight are partial, three are not covered.

## What changed on 2026-12-25 (FND-13)

- #94: `composer/installers` 2.4.0 and `vlucas/phpdotenv` 5.8.1, so `composer audit` is clean; Dependabot #84 and #92 closed themselves.
- #97: WordPress 7.1.5 with the Vietnamese core pack; Dependabot #82 (by then proposing 7.2, an `x.0`) was closed as superseded.

## What changed in the ORD-17 session (2026-12-11)

- ORD-17 (WP-31): Tiếng Việt selectable per user in WP admin; packs pinned in `composer.lock`; `cigarholic-core` admin strings translated (`languages/`, `scripts/i18n.sh`); provisioning step `02-admin-language`; PHPUnit `AdminVietnameseTest` and Playwright `admin-language.spec.js`; DEC-42; manager guide section; scope row in `docs/FEATURES.md`. Merged 2026-12-25 and deployed to staging (`docs/history/server-runs.md`); the owner checked the Vietnamese admin on staging on 2026-12-27.

## What changed in Turn 12

- New: `docs/ARCHITECTURE.md`, `docs/ROADMAP.md`, `docs/PLAN.md`, `docs/CHECKLIST.md`, `docs/TESTING.md`, `docs/DECISIONS.md`, `docs/HANDOVER.md`, `docs/adr/0010-architecture-review-2026-11.md`, `docs/history/` (merged PRs, server runs and the 2026-11-02 incident, test log, environment report; moved from this file unchanged).
- Revised: this file (from 72 KB to a page), `README.md`, `AGENTS.md`, `CLAUDE.md`, `docs/FEATURES.md` (22 features, D-11, scope change log), `docs/OWNER-ACTIONS.md` (A12, B14, B15, order of the B items), `docs/LAUNCH-PLAN.md` and `docs/KICKOFF-BRIEF.md` (a note on what changed since), runbook pointers, the PR template, `CHANGELOG.md`.

## Next

`docs/PLAN.md`, stage 1, in order: WP-01 (approval gaps), WP-02 (dependency PRs and WooCommerce 11.3), WP-03 (scheduled jobs), WP-04 (repository guard), WP-05 (forms), WP-06 (mail wiring), WP-07 (backups). Owner items B1, B2, B3 and B6 jump the queue when they arrive.
