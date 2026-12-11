// ORD-17: WP admin in Vietnamese is a per-user choice (Users > Profile > Language); the storefront stays English.
import { test, expect } from '@playwright/test';
import { login } from './helpers.js';

// Letters that exist in Vietnamese only, never in the English store copy.
const VIETNAMESE = /[ạảãấầẩẫậắằẳẵặẹẻẽếềểễệỉịọỏốồổỗộớờởỡợụủứừửữựỳỵỷỹđơư]/i;

/** Sets the signed-in user's profile language ('vi' = Tiếng Việt, 'site-default' = Site Default) and saves the profile. */
async function setProfileLanguage( page, locale ) {
	await page.goto( '/wp/wp-admin/profile.php' );
	await page.locator( '#locale' ).selectOption( locale );
	await page.locator( '#submit' ).click();
	await expect( page.locator( '#message.updated, #message.notice-success' ).first() ).toBeVisible();
}

test.describe( 'admin language', () => {
	test.afterEach( async ( { page } ) => {
		// Never leave the shared development admin in Vietnamese for the other specs.
		if ( page.url().includes( '/wp-admin/' ) ) {
			await setProfileLanguage( page, 'site-default' ).catch( () => {} );
		}
	} );

	test( 'an admin switches the profile language to Tiếng Việt and back', async ( { page } ) => {
		await login( page );

		// English by default, and Vietnamese is on offer.
		await page.goto( '/wp/wp-admin/' );
		await expect( page.locator( '#adminmenu' ) ).toContainText( 'Dashboard' );
		await page.goto( '/wp/wp-admin/profile.php' );
		await expect( page.locator( '#locale option[value="vi"]' ) ).toHaveText( 'Tiếng Việt' );

		await setProfileLanguage( page, 'vi' );
		await page.goto( '/wp/wp-admin/' );
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'lang', 'vi' );
		await expect( page.locator( '#adminmenu' ) ).toContainText( 'Trang quản trị' ); // WordPress core
		await expect( page.locator( '#adminmenu' ) ).toContainText( 'Đơn hàng' ); // WooCommerce

		// cigarholic-core: the settings screen of the announcement bar.
		await page.goto( '/wp/wp-admin/admin.php?page=cigarholic-announcement-bar' );
		await expect( page.getByRole( 'button', { name: 'Lưu thanh thông báo' } ) ).toBeVisible();

		await setProfileLanguage( page, 'site-default' );
		await page.goto( '/wp/wp-admin/' );
		await expect( page.locator( 'html' ) ).toHaveAttribute( 'lang', 'en-US' );
		await expect( page.locator( '#adminmenu' ) ).toContainText( 'Dashboard' );
		await expect( page.locator( '#adminmenu' ) ).not.toContainText( 'Đơn hàng' );
	} );

	test( 'a logged-out visitor gets English pages whatever the staff chose', async ( { request } ) => {
		for ( const path of [ '/', '/cart/', '/checkout/', '/my-account/', '/shop/' ] ) {
			const response = await request.get( path );
			expect( response.status(), path ).toBeLessThan( 400 );
			const html = await response.text();
			expect( html, `${ path } is English` ).toMatch( /<html[^>]*lang="en-US"/ );
			expect( html.replace( /<(script|style)[\s\S]*?<\/\1>/gi, '' ), `${ path } has no Vietnamese` ).not.toMatch( VIETNAMESE );
		}
	} );
} );
