<?php
/**
 * Provisioning step: Vietnamese WP admin, per user (ORD-17).
 *
 * The site language stays English (`WPLANG` is empty, step 00): the storefront, checkout and every
 * customer email are English. Vietnamese is a choice each staff member makes under Users → Profile →
 * Language, which WordPress offers for every language pack installed in WP_LANG_DIR. The packs are
 * pinned Composer packages (koodimonni-language/*, koodimonni-plugin-language/*) placed in
 * web/app/languages by `composer install`, so nothing is downloaded here and this step changes
 * nothing: it only reports whether the pack is there. It never sets or resets a user's language
 * (DEC-38, DEC-42).
 *
 * Feature IDs: ORD-17.
 *
 * @package Cigarholic
 */

use Cigarholic\Core\Provision\Context;

return static function ( Context $ctx ): void {
	if ( in_array( 'vi', get_available_languages(), true ) ) {
		$ctx->log( 'ok: Vietnamese is selectable under Users > Profile > Language' );
	} else {
		$ctx->log( 'warning: the Vietnamese language pack is missing from ' . WP_LANG_DIR . ' (run composer install); staff cannot select Tiếng Việt yet' );
	}

	if ( '' !== (string) get_option( 'WPLANG', '' ) ) {
		$ctx->log( 'warning: the site language is not English; the storefront and customer emails must stay en_US (step 00 resets it)' );
	}
};
