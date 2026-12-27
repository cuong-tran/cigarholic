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

has() { grep -qxF -- "$2" "$1" || fail "$(basename "$1") lacks the line: $2"; }

for SITE in staging production; do
  # shellcheck disable=SC2034 # both read by render()
  { ROOT="/var/www/$SITE"; SITE_USER="cigarholic-$SITE"; }
  service="$work/cigarholic-cron-$SITE.service"
  timer="$work/cigarholic-cron-$SITE.timer"
  render "$SERVER_DIR/systemd/cron.service.tpl" "$service" || fail "service not written"
  render "$SERVER_DIR/systemd/cron.timer.tpl" "$timer" || fail "timer not written"
  if render "$SERVER_DIR/systemd/cron.service.tpl" "$service"; then fail "an unchanged unit was rewritten"; fi

  if grep -q '@@' "$service" "$timer"; then fail "unrendered placeholder"; fi
  has "$service" "Type=oneshot"
  has "$service" "ConditionPathExists=!/var/www/$SITE/shared/cron.paused"
  has "$service" "User=cigarholic-$SITE"
  has "$service" "Group=cigarholic-$SITE"
  has "$service" "ConditionPathExists=/var/www/$SITE/current/web/wp/wp-load.php"
  has "$service" "ExecStart=/usr/bin/flock --nonblock --conflict-exit-code 0 /run/cigarholic-cron-$SITE/lock /usr/local/bin/wp --path=/var/www/$SITE/current/web/wp cron event run --due-now"
  has "$service" "RuntimeDirectory=cigarholic-cron-$SITE"
  has "$service" "TimeoutStartSec=10min"
  has "$timer" "OnCalendar=*-*-* *:*:00"
  has "$timer" "WantedBy=timers.target"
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
grep -qF 'render "$SERVER_DIR/systemd/cron.timer.tpl"' "$SERVER_DIR/site.sh" || fail "site.sh does not install the timer"
grep -qF 'svc enable --now "$CRON_UNIT.timer"' "$SERVER_DIR/site.sh" || fail "site.sh does not enable the timer"
# A restore pauses the jobs before it imports the database and resumes them only at its end.
restore="$REPO/infra/backup/restore.sh"
line_of() { grep -nF -- "$1" "$restore" | head -n1 | cut -d: -f1; }
pause=$(line_of 'touch "$CRON_PAUSED"'); import=$(line_of 'gunzip -c "$work/db.sql.gz"')
cleanup=$(line_of 'run_wp cigarholic provision'); resume=$(line_of '"$work/uploads.tar.gz" "$CRON_PAUSED"')
[ -n "$pause" ] && [ -n "$import" ] && [ -n "$cleanup" ] && [ -n "$resume" ] || fail "restore.sh: pause or resume not found"
[ "$pause" -lt "$import" ] && [ "$cleanup" -lt "$resume" ] || fail "restore.sh: jobs are not paused around the import"
grep -qF 'CRON_PAUSED="$ROOT/shared/cron.paused"' "$restore" || fail "restore.sh and the unit name different pause files"
echo "ok: restore.sh pauses the jobs around the import"
echo "ALL PASSED"
