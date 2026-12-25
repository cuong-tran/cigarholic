# Versions (pinned)

What runs where, and when it was last tested together. Same PHP minor on CI, staging and production, always. No `x.0` release of WordPress or WooCommerce on production; wait for the first point release. Upgrades arrive as PRs tested on staging; no major version jump without a documented compatibility check.

| Component | Version | Where pinned | Tested | Notes |
|---|---|---|---|---|
| WordPress | 7.1.5 | `composer.lock` (`roots/wordpress`) | 2026-12-25 (clean `composer install`, `composer check`; CI runtime job on the PR) | [Security release](https://wordpress.org/news/2026/11/wordpress-7-1-5-release/) of 2026-11-18, newest 7.1.x. 7.2 is out (2026-12-08) but is an `x.0`; wait for 7.2.1 |
| WooCommerce | 11.2.2 | `composer.lock` | 2026-11-05 (upgrade from 11.2.1 on the Compose stack, CI runtime job) | Fix release (Store API checkout and cart validation, REST API keys only on REST requests, CSV importer column mapping). One DB update, `wc_update_1122_remove_objects_from_default_attributes`: strips PHP objects from `_default_attributes` postmeta; plain string defaults stay |
| `composer/installers` | 2.4.0 | `composer.json` (`^2.4`), `composer.lock` | 2026-12-25 (clean `composer install --no-dev`: plugins, mu-plugin and `web/app/languages` land exactly as with 2.3.0; CI) | Fixes GHSA-cq4x-wmwc-7frq (high): a package could install itself outside its directory through path separators or `..` in `extra.installer-name`. Also adds Backdrop types and drops REDAXO types, neither used here |
| `vlucas/phpdotenv` | 5.8.1 | `composer.json` (`^5.8`), `composer.lock` | 2026-12-25 (CI) | Fixes GHSA-v37r-475v-c294 and GHSA-3jfq-76j9-qmgg (low, CPU use on nested variables and multiline values) |
| PHP (VPS, Compose, CI) | 8.5 (image `php:8.5.12-fpm-trixie`; Ubuntu 26.04 archive 8.5.4) | `docker-compose.yml`, `docker/php/Dockerfile`, `infra/` | 2026-10-30 (runtime) | Same minor everywhere; gate before M2, fallback 8.4 via ondrej PPA (ADR 0001). WP-CLI 2.12's own libraries emit 8.5 deprecations |
| PHP (sandbox host, lint only) | 8.3.6 | `composer.json` platform | 2026-10-30 | Code stays 8.3-compatible |
| MariaDB | 11.8 (image 11.8.9; Ubuntu 26.04 archive 11.8.6) | `docker-compose.yml`, `infra/` | 2026-10-30 (runtime) | |
| Valkey | 9.0 (image `valkey/valkey:9.0.7-alpine`; Ubuntu 26.04 archive 9.0.4) | `docker-compose.yml`, `infra/` | 2026-10-30 (runtime) | Redis protocol; phpredis 6.3.0 client |
| Nginx | 1.28 (image 1.28.3-alpine; Ubuntu 26.04 archive 1.28.3) | `docker-compose.yml`, `docker/nginx`, `infra/` | 2026-10-30 (runtime) | |
| Node (tooling) | 22 | `.nvmrc` | 2026-10-30 | eslint 9.39, stylelint 16.26 in `package-lock.json` |
| Playwright | 1.63.0 | `package-lock.json` | 2026-10-31 (smoke suite green in the sandbox) | Pinned to the sandbox image's Chromium 1243; CI installs Chromium with `playwright install` |
| Vietnamese language packs (WP admin, per user) | core 7.1.5; WooCommerce 11.2.2; FluentSMTP 2.4.5; SEOPress 10.4; Two Factor 0.17.0; Modern Image Formats 2.7.1 | `composer.lock` (`koodimonni-language/core-vi`, `koodimonni-plugin-language/*-vi`; `koodimonni/composer-dropin-installer` 1.4) | 2026-12-11 (PHPUnit and Playwright on a local stack; not yet on Compose or staging) | Packs follow the version of what they translate: bump them in the same Composer PR as the plugin. Three come from `downloads.wordpress.org/translation/plugin/<slug>/<version>/vi.zip` through `package` repositories in `composer.json`; Two Factor's pack is partial (21 strings) |
| three.js | 0.187.0 | `package-lock.json` (dev only) | 2026-11-06 | Renders the sample photos (`scripts/sample-photos/`) in headless Chromium; never shipped to the site |
| Composer | 2.8.12 | sandbox image, `docker/php/Dockerfile` | 2026-10-30 | |
| Mailpit | v1.32.0 | `docker-compose.yml`, `docker/php/Dockerfile` (sendmail shim) | 2026-10-30 (runtime) | Development only |
| WP-CLI | 2.12.0 | `docker/php/Dockerfile` (from `wordpress:cli-2.12.0-php8.5`), sandbox | 2026-10-30 | |
| PHPStan | 2.3.4 | `scripts/tools.sh` | 2026-10-30 | phar; `szepeviktor/phpstan-wordpress` 2.0.x, `php-stubs/woocommerce-stubs` 11.2.1 (2026-11-05) |
| PHPUnit | 9.6.38 | `scripts/tools.sh` | 2026-10-30 (6 tests green in the container) | phar; the WordPress test suite (`wp-phpunit/wp-phpunit` 7.1.3) still uses PHPUnit 9 APIs; `yoast/phpunit-polyfills` 4.0 |
| Deployer | 8.0.5 | `scripts/tools.sh` | 2026-10-30 | phar |
| PHP_CodeSniffer + WPCS | 3.x + 3.4.1 | `composer.lock` | 2026-10-30 | PHPCompatibilityWP 2.1.x |
| Young Serif (font) | Fontsource `@fontsource/young-serif` 5.3.0, latin 400 | `web/app/themes/cigarholic/assets/fonts/` (vendored woff2, OFL) | 2026-11-03 (rendered in Chromium) | ADR 0009; sha256 `6ba68b99…`, 26 992 bytes |
| Hanken Grotesk (font) | Fontsource `@fontsource-variable/hanken-grotesk` 5.3.0, latin, wght 100–900 | `web/app/themes/cigarholic/assets/fonts/` (vendored woff2, OFL) | 2026-11-03 (rendered in Chromium) | ADR 0009; sha256 `e9201edd…`, 34 704 bytes |

Plugin versions: see `docs/plugins.md` (all pinned exactly in `composer.lock`).

## Upgrade routine

Dependabot (`.github/dependabot.yml`) opens the PRs: WordPress core and plugins daily, npm tooling and GitHub Actions weekly. Review the plugin changelog for HPOS or checkout changes, let CI run (static checks and the runtime job with PHPUnit and Playwright), merge; staging deploys; production follows with the next approved tag. The phars in `scripts/tools.sh` are updated by hand.

1. `composer update <package>` (or edit `scripts/tools.sh` for a phar) on a `chore/deps-<date>` branch.
2. `composer check`, `make up`, `make test`, `make e2e`; read the plugin changelog for HPOS or checkout changes.
3. PR, CI green, merge, staging deploys; run the Playwright suite against staging.
4. Update this table (version + tested date) and `CHANGELOG.md`.
