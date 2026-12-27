# Starts cigarholic-cron-@@SITE@@.service every minute (OPS-15). Installed by infra/server/site.sh.
[Unit]
Description=Run the Cigarholic @@SITE@@ scheduled jobs every minute

[Timer]
OnCalendar=*-*-* *:*:00
AccuracySec=1s

[Install]
WantedBy=timers.target
