<?php
/**
 * Production: cigarholic.com. Everything is in config/application.php; only hard production rules here.
 *
 * @package Cigarholic
 */

use Roots\WPConfig\Config;

Config::define( 'WP_DEBUG', false );
Config::define( 'FORCE_SSL_ADMIN', true );
// Scheduled jobs run from the server's clock, not from page views (OPS-15, infra/server/systemd/).
Config::define( 'DISABLE_WP_CRON', true );
