<?php
/**
 * Writes the JSON translation files WordPress loads for the block editor scripts of cigarholic-core (what
 * `wp i18n make-json` does): one Jed file per script, named <domain>-<locale>-<md5 of the script path>.json,
 * from the entries of the .po file that reference an editor.js. Used by scripts/i18n.sh.
 *
 * Usage: php scripts/i18n-json.php languages/cigarholic-vi.po web/app/mu-plugins/cigarholic-core
 *
 * @package Cigarholic
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.GlobalVariablesOverride

$po_file = $argv[1] ?? '';
$plugin  = $argv[2] ?? '';
$root    = dirname( __DIR__ );

require_once $root . '/web/wp/wp-includes/pomo/po.php';

if ( ! preg_match( '/^cigarholic-(.+)\.po$/', basename( $po_file ), $m ) ) {
	fwrite( STDERR, "Not a cigarholic-<locale>.po file: $po_file\n" );
	exit( 1 );
}
$locale = $m[1];
$dir    = dirname( $po_file );

foreach ( glob( $dir . '/cigarholic-' . $locale . '-*.json' ) ?: array() as $old ) {
	unlink( $old );
}

$po = new PO();
if ( ! $po->import_from_file( $po_file ) ) {
	fwrite( STDERR, "Cannot read $po_file\n" );
	exit( 1 );
}

$scripts = array();
foreach ( $po->entries as $entry ) {
	if ( '' === ( $entry->translations[0] ?? '' ) ) {
		continue;
	}
	foreach ( $entry->references as $reference ) {
		$path = preg_replace( '/:\d+$/', '', $reference );
		if ( ! str_ends_with( $path, '.js' ) ) {
			continue;
		}
		$key = ( '' !== (string) $entry->context ? $entry->context . "\x04" : '' ) . $entry->singular;
		$scripts[ $path ][ $key ] = $entry->translations;
	}
}

foreach ( $scripts as $path => $messages ) {
	$json = array(
		'translation-revision-date' => gmdate( 'Y-m-d H:i:sO', 0 ),
		'generator'                 => 'cigarholic scripts/i18n-json.php',
		'domain'                    => 'messages',
		'locale_data'               => array(
			'messages' => array(
				'' => array(
					'domain'       => 'messages',
					'lang'         => $locale,
					'plural-forms' => $po->headers['Plural-Forms'] ?? 'nplurals=1; plural=0;',
				),
			) + $messages,
		),
		'source'                    => $path,
	);
	file_put_contents(
		$dir . '/cigarholic-' . $locale . '-' . md5( $path ) . '.json',
		json_encode( $json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) . "\n"
	);
}
