# Scheduled jobs for Cigarholic @@SITE@@ (OPS-15): due WP-Cron events, run from the system clock because
# DISABLE_WP_CRON stops page views from starting them. Action Scheduler needs no runner of its own: its
# queue is the WP-Cron event action_scheduler_run_queue (every minute), which this run executes.
# Rendered by infra/server/site.sh to /etc/systemd/system/cigarholic-cron-@@SITE@@.service; started by
# the .timer of the same name. Output: journalctl -u cigarholic-cron-@@SITE@@
[Unit]
Description=Cigarholic @@SITE@@ scheduled jobs (WP-Cron and Action Scheduler)
After=network-online.target mariadb.service valkey-server.service
Wants=network-online.target
# Skipped, not failed, until the first deploy has created current/.
ConditionPathExists=@@ROOT@@/current/web/wp/wp-load.php
# Skipped while a restore is rewriting the database: infra/backup/restore.sh creates and removes this file.
ConditionPathExists=!@@ROOT@@/shared/cron.paused
# The same, while a deploy updates the database ahead of the live code (infra/deploy/deploy.php).
ConditionPathExists=!@@ROOT@@/shared/cron.deploying

[Service]
Type=oneshot
User=@@USER@@
Group=@@USER@@
WorkingDirectory=@@ROOT@@/current
# The site user's home is not writable, so WP-CLI gets a cache directory in the unit's private /tmp.
Environment=WP_CLI_CACHE_DIR=/tmp/wp-cli-cache
PrivateTmp=true
NoNewPrivileges=true
# systemd never starts a second copy of a running oneshot; the lock also keeps out a run started by
# hand with the same lock file. A run that finds the lock taken ends successfully and does nothing.
RuntimeDirectory=cigarholic-cron-@@SITE@@
RuntimeDirectoryPreserve=yes
# --path is relative to WorkingDirectory, so a run that spans a deploy stays in the release it started in.
ExecStart=/usr/bin/flock --nonblock --conflict-exit-code 0 /run/cigarholic-cron-@@SITE@@/lock /usr/local/bin/wp --path=web/wp cron event run --due-now
# A stuck job is stopped here; the next minute starts a new run.
TimeoutStartSec=10min
Nice=5
SyslogIdentifier=cigarholic-cron-@@SITE@@
