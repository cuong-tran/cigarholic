# Deploy

Deployer 8 recipe `infra/deploy/deploy.php`, run by GitHub Actions over SSH (OPS-04, OPS-05). Both
sites are atomic releases under `/var/www/<site>/{releases,shared,current}`; `shared/.env` and
`shared/web/app/uploads` survive deploys; five releases are kept.

## Staging: automatic

Every push to `main` that touches `composer.*`, `config/`, `web/`, `provision/` or the deploy tooling
runs `deploy-staging.yml` (Environment `staging`, concurrency group `deploy-staging`). Manual run:

```bash
gh workflow run deploy-staging.yml --ref main
gh run list --workflow=deploy-staging.yml --limit 3
gh run view <run-id> --log
```

Steps: upsert the application keys into `shared/.env` (`infra/server/env-upsert.sh`, see
`secrets.md`), then `dep deploy staging --revision=<sha>`: new release from the Git mirror on the
server, `composer install --no-dev --prefer-dist --no-interaction`, `wp core update-db`,
`wp wc update`, `wp cigarholic provision` (warning while the mu-plugin does not exist),
`wp redis enable`, symlink switch, PHP-FPM reload, FastCGI cache purge, `wp cache flush`, health check
(HTTP 200 from the site through Nginx on the server) with automatic rollback on failure.

## Production: from a tag, with approval

```bash
git tag -a v1.2.0 -m "Release 1.2.0" && git push origin v1.2.0   # the owner (tag pushes are refused from the sandbox)
```

`deploy-production.yml` starts, waits for the owner's approval on the `production` Environment, then
runs the same steps plus `infra/backup/snapshot.sh production` (database dump to
`shared/backups/pre-deploy-<timestamp>.sql.gz`) before the release switch, and the Cloudflare purge
when the token is set. Fallback the owner runs by hand:

```bash
gh workflow run deploy-production.yml -f tag=v1.2.0
```

A branch name is refused in the workflow and again in the recipe (`cigarholic:guard`).

The recipe also refuses a production deploy while `cigarholic-cron-production.timer` is not active (`cigarholic:cron-timer`, OPS-15): the release switches WordPress's page-view cron off, so the timer must be there first. Run `infra-provision.yml` → `site-production` once, then deploy. The refusal comes before a release is built; the workflow's `.env` upsert runs earlier and has already happened, as with any other failed deploy.

**To stop a site's scheduled jobs, create `/var/www/<site>/shared/cron.paused` and remove it afterwards. Do not stop or disable the timer:** that blocks the next production deploy, the fix included. A deploy warns while the file exists. If the timer is missing or stopped, `site-<site>` installs and starts it again. That action needs `SSH_USER=root`: once root login is off (`disable-root-login`), no workflow can install or repair the timer, only the provider console.

Each deploy also pauses the jobs itself (`shared/cron.deploying`) from before the database updates until the new release is live, so the old code never takes the new release's queued updates. A deploy that is cancelled or cut off can leave that file behind: the next successful deploy removes it. A failed deploy removes it too, unless a WooCommerce database update of the failed release is still queued; then the jobs stay paused until a deploy succeeds, and the log says so.

The pause stops the timer only. While the live release still starts WP-Cron from page views (the first production deploy that carries OPS-15), or through Action Scheduler's run from an admin page view, the old code can still take a queued update: deploy a WooCommerce update at a quiet moment and check `wp wc update` afterwards.

## First deploy of a site

1. `infra-provision.yml` → `provision`, then `site-staging` / `site-production` (creates user,
   directories, `.env`, database, PHP-FPM pool, Nginx, certificate).
2. Deploy. WordPress is not installed yet, so the WP tasks are skipped with a warning and every
   page redirects to the web installer. Nginx denies the installer on both sites (#36, after the
   2026-11-02 staging incident in `docs/history/server-runs.md`); still run step 3 straight after this one,
   on production above all, so the site never sits uninstalled.
3. Install WordPress with `wp-cli.yml` (site `staging`, command below). The workflow exports
   `WP_OWNER_EMAIL` and `WP_OWNER_INITIAL_PASSWORD` on the server for this one command, so the
   password never appears in the form or the log:

   ```bash
   core install --url=https://staging.cigarholic.com --title=Cigarholic --admin_user=owner --admin_email="$WP_OWNER_EMAIL" --admin_password="$WP_OWNER_INITIAL_PASSWORD" --skip-email
   ```

   The owner changes the password at first login and can set up two-factor (Users → Profile). It is
   optional until launch (DEC-31, DEC-43); once the rule is on, an administrator has three days to
   set it up (`docs/runbooks/two-factor.md`).
4. Deploy again: `update-db`, plugin activation (WooCommerce first, then every plugin the release
   installed), `wc update`, `provision` and the object cache now run. `wp core install` activates
   no plugins; the deploy does, on every run, so a plugin added in a release becomes active with it.

## From a laptop or the VPS

```bash
scripts/tools.sh
DEPLOY_HOST=<ip> DEPLOY_USER=deploy php tools/deployer.phar --file=infra/deploy/deploy.php deploy staging --branch=main
DEPLOY_HOST=<ip> DEPLOY_USER=deploy php tools/deployer.phar --file=infra/deploy/deploy.php tree deploy
```

The recipe refuses to run without `DEPLOY_HOST`; `DEPLOY_USER=root` makes every command run as
`deploy` through `sudo`. Known hosts are pinned (`StrictHostKeyChecking=yes`).

## What a deploy changes on the server

| Path | Owner | Written by |
| --- | --- | --- |
| `/var/www/<site>/releases/<n>` | deploy | Deployer (git archive + composer) |
| `/var/www/<site>/current` | deploy | symlink switch |
| `/var/www/<site>/shared/.env` | deploy:cigarholic-<site> 0640 | `site.sh` once, `env-upsert.sh` each deploy |
| `/var/www/<site>/shared/web/app/uploads`, `shared/logs` | deploy + PHP-FPM user (ACL) | WordPress |
| `/var/www/<site>/shared/backups` | deploy | `snapshot.sh`, `backup.sh` |
| `/var/cache/nginx/cigarholic-<site>` | www-data | emptied by `cigarholic-cache-purge` |

Related: `rollback.md`, `health-check.md`, `troubleshooting.md`.
