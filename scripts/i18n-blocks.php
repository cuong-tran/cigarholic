<?php
/**
 * Prints block.json titles, descriptions and keywords as translation calls, so that xgettext picks them up
 * (WordPress translates them at registration through the block's "textdomain"). Used by scripts/i18n.sh.
 *
 * @package Cigarholic
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.Security.EscapeOutput.OutputNotEscaped

$plugin = $argv[1] ?? '';
$files  = glob( $plugin . '/blocks/*/block.json' );
sort( $files );

echo "<?php\n";
foreach ( $files as $file ) {
	$data = json_decode( (string) file_get_contents( $file ), true );
	if ( ! is_array( $data ) ) {
		fwrite( STDERR, "Invalid JSON: $file\n" );
		exit( 1 );
	}
	$strings = array_filter( array_merge( array( $data['title'] ?? '', $data['description'] ?? '' ), $data['keywords'] ?? array() ) );
	foreach ( $strings as $string ) {
		echo '__( ' . var_export( $string, true ) . ", 'cigarholic' );\n";
	}
}
