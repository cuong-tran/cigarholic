#!/usr/bin/env bash
# Renders the scheduled-jobs service and timer (infra/server/systemd/cron.*.tpl) for both sites with
# the render() of infra/server/site.sh, and checks the result (OPS-15). When systemd-analyze is
# available the rendered units are verified too. Run: tests/infra/cron-units.sh
set -euo pipefail
REPO=$(cd "$(dirname "$0")/../.." && pwd)
SERVER_DIR="$REPO/infra/server"
fail() { echo "FAIL: $*"; exit 1; }

# Pull the function out of site.sh so the test runs exactly the shipped code.
render_fn=$(sed -n '/^render() {/,/^}/p' "$SERVER_DIR/site.sh")
[ -n "$render_fn" ] || fail "render() not found in site.sh"
eval "$render_fn"

work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
log() { :; }
# shellcheck disable=SC2034 # read by render()
{ HOST=example.test; PHP_SOCKET=/unused; CERT_DIR=/unused; PM_MAX=1; PM_START=1; PM_MIN_SPARE=1; PM_MAX_SPARE=1; HAS_IPV6=1; }

directives() { grep -vE '^(#|$)' "$1"; }

for SITE in staging production; do
  # shellcheck disable=SC2034 # both read by render()
  { ROOT="/var/www/$SITE"; SITE_USER="cigarholic-$SITE"; }
  service="$work/cigarholic-cron-$SITE.service"
  timer="$work/cigarholic-cron-$SITE.timer"
  render "$SERVER_DIR/systemd/cron.service.tpl" "$service" || fail "service not written"
  render "$SERVER_DIR/systemd/cron.timer.tpl" "$timer" || fail "timer not written"
  if render "$SERVER_DIR/systemd/cron.service.tpl" "$service"; then fail "an unchanged unit was rewritten"; fi

  if grep -q '@@' "$service" "$timer"; then fail "unrendered placeholder"; fi
  # The whole unit, comments aside: an added, dropped or changed directive fails here.
  expected_service="[Unit]
Description=Cigarholic $SITE scheduled jobs (WP-Cron and Action Scheduler)
After=network-online.target mariadb.service valkey-server.service
Wants=network-online.target
ConditionPathExists=/var/www/$SITE/current/web/wp/wp-load.php
ConditionPathExists=!/var/www/$SITE/shared/cron.paused
ConditionPathExists=!/var/www/$SITE/shared/cron.deploying
[Service]
Type=oneshot
User=cigarholic-$SITE
Group=cigarholic-$SITE
WorkingDirectory=/var/www/$SITE/current
Environment=WP_CLI_CACHE_DIR=/tmp/wp-cli-cache
PrivateTmp=true
NoNewPrivileges=true
RuntimeDirectory=cigarholic-cron-$SITE
RuntimeDirectoryPreserve=yes
ExecStart=/usr/bin/flock --nonblock --conflict-exit-code 0 /run/cigarholic-cron-$SITE/lock /usr/local/bin/wp --path=web/wp cron event run --due-now
TimeoutStartSec=10min
Nice=5
SyslogIdentifier=cigarholic-cron-$SITE"
  expected_timer="[Unit]
Description=Run the Cigarholic $SITE scheduled jobs every minute
[Timer]
OnCalendar=*-*-* *:*:00
AccuracySec=1s
[Install]
WantedBy=timers.target"
  [ "$(directives "$service")" = "$expected_service" ] || fail "$SITE service differs: $(diff <(echo "$expected_service") <(directives "$service"))"
  [ "$(directives "$timer")" = "$expected_timer" ] || fail "$SITE timer differs: $(diff <(echo "$expected_timer") <(directives "$timer"))"
  other=staging; [ "$SITE" = staging ] && other=production
  if grep -q "$other" "$service" "$timer"; then fail "$SITE units name $other"; fi
  grep -qxF "Config::define( 'DISABLE_WP_CRON', true );" "$REPO/config/environments/$SITE.php" \
    || fail "$SITE does not disable page-view cron, so jobs would have two runners"
  echo "ok: $SITE units render"

  if command -v systemd-analyze >/dev/null 2>&1; then
    # wp and the site user exist on the server only: stand in for them.
    mkdir -p "$work/verify"
    sed -e 's#/usr/local/bin/wp #/bin/true #' -e '/^User=/d' -e '/^Group=/d' "$service" >"$work/verify/$(basename "$service")"
    cp "$timer" "$work/verify/"
    out=$(systemd-analyze verify "$work/verify/$(basename "$service")" "$work/verify/$(basename "$timer")" 2>&1) \
      || fail "systemd-analyze verify: $out"
    if [[ "$out" == *cigarholic-cron-* ]]; then fail "systemd-analyze warns: $out"; fi
    echo "ok: $SITE units pass systemd-analyze verify"
  fi
done
# line_of <file> <fixed string>: number of the first line holding it; fails when there is none.
line_of() {
  local n
  n=$(grep -nF -- "$2" "$1" | head -n1 | cut -d: -f1) || true
  [ -n "$n" ] || fail "$(basename "$1") lacks: $2"
  echo "$n"
}
# in_order <file> <string>...: each is there, on a later line than the one before.
in_order() {
  local file=$1 last=0 n want
  shift
  for want in "$@"; do
    n=$(line_of "$file" "$want") || { echo "$n"; exit 1; }
    [ "$n" -gt "$last" ] || fail "$(basename "$file"): out of order: $want"
    last=$n
  done
}

in_order "$SERVER_DIR/site.sh" \
  'render "$SERVER_DIR/systemd/cron.service.tpl"' \
  'render "$SERVER_DIR/systemd/cron.timer.tpl"' \
  'svc daemon-reload; fi' \
  'svc enable --now "$CRON_UNIT.timer"'
echo "ok: site.sh installs both units"

# The deploy: guard before anything is built, jobs paused from before the database updates until the
# new release is live, and resumed when the deploy fails.
deploy="$REPO/infra/deploy/deploy.php"
tasks="$work/tasks"
sed -n "/^task('deploy', \[/,/^\]);/p" "$deploy" >"$tasks"
in_order "$tasks" "'cigarholic:guard'," "'cigarholic:cron-timer'," "'deploy:prepare'," "'cigarholic:cron:pause'," \
  "'cigarholic:wp:prepare'," "'deploy:symlink'," "'cigarholic:cron:resume',"
failed="$work/failed"
sed -n "/^after('deploy:failed'/,/^});/p" "$deploy" >"$failed"
line_of "$failed" "invoke('cigarholic:cron:resume-after-failure')" >/dev/null
in_order "$deploy" "task('cigarholic:cron:resume-after-failure'" 'hook=woocommerce_update_db_to_current_version' \
  "invoke('cigarholic:cron:resume');"
in_order "$deploy" "task('cigarholic:cron:pause'" "touch {{deploy_path}}/shared/cron.deploying" \
  'is-active cigarholic-cron-{{site}}.service' "task('cigarholic:cron:resume'" "rm -f {{deploy_path}}/shared/cron.deploying"
echo "ok: deploy.php guards, pauses and resumes the jobs"

# A restore pauses the jobs and waits before it imports, drops cached options, and resumes only a
# same-site restore, after the check for live payment keys.
restore="$REPO/infra/backup/restore.sh"
in_order "$restore" 'CRON_PAUSED="$ROOT/shared/cron.paused"' 'touch "$CRON_PAUSED"' \
  'is-active "cigarholic-cron-$TARGET.service"' 'gunzip -c "$work/db.sql.gz"' 'run_wp cache flush >/dev/null || die' \
  'run_wp cigarholic provision' "(sk|rk)_live_" 'if [ "$SOURCE_SITE" = "$TARGET" ]; then' 'rm -f "$CRON_PAUSED"'
[ "$(grep -c 'rm .*"\$CRON_PAUSED"' "$restore")" = 1 ] || fail "restore.sh removes the pause in more than one place"
echo "ok: restore.sh pauses the jobs around the import"
echo "ALL PASSED"
