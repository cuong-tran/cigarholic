<?php
/**
 * Fails when a translated cigarholic-core string (no context) is also used by the theme under the same
 * `cigarholic` text domain: the theme's patterns and templates are saved into the database when a staff member
 * edits them in the Site Editor, so a Vietnamese translation would be frozen into what customers see (ORD-17).
 * Give the admin string a context (_x) instead. Used by scripts/i18n.sh.
 *
 * Usage: php scripts/i18n-check-theme.php web/app/mu-plugins/cigarholic-core/languages
 *
 * @package Cigarholic
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.Security.EscapeOutput.OutputNotEscaped

$dir  = $argv[1] ?? '';
$root = dirname( __DIR__ );
require_once $root . '/web/wp/wp-includes/pomo/po.php';

$theme = array();
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root . '/web/app/themes/cigarholic', FilesystemIterator::SKIP_DOTS ) );
foreach ( $files as $file ) {
	if ( ! in_array( $file->getExtension(), array( 'php', 'html', 'json' ), true ) ) {
		continue;
	}
	$code = (string) file_get_contents( $file->getPathname() );
	if ( preg_match_all( "/\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\\\]|\\\\.)*)'\s*,\s*'cigarholic'/", $code, $matches ) ) {
		foreach ( $matches[1] as $msgid ) {
			$theme[ stripcslashes( $msgid ) ] = $file->getFilename();
		}
	}
}

$status = 0;
foreach ( glob( $dir . '/cigarholic-*.po' ) ?: array() as $po_file ) {
	$po = new PO();
	$po->import_from_file( $po_file );
	foreach ( $po->entries as $entry ) {
		if ( '' === (string) $entry->context && '' !== ( $entry->translations[0] ?? '' ) && isset( $theme[ $entry->singular ] ) ) {
			fwrite( STDERR, sprintf( "%s translates \"%s\", which the theme also uses (%s): add a context with _x() to the cigarholic-core string.\n", basename( $po_file ), $entry->singular, $theme[ $entry->singular ] ) );
			$status = 1;
		}
	}
}
exit( $status );
