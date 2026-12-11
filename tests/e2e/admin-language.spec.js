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

async function expectEnglishForVisitor( request, path ) {
	// The `request` fixture is a fresh context with the configured baseURL and no cookies.
	const response = await request.get( path );
	expect( response.status(), path ).toBeLessThan( 400 );
	const html = await response.text();
	expect( html, `${ path } is English` ).toMatch( /<html[^>]*lang="en-US"/ );
	expect( html.replace( /<(script|style)[\s\S]*?<\/\1>/gi, '' ), `${ path } has no Vietnamese` ).not.toMatch( VIETNAMESE );
}

test.describe( 'admin language', () => {
	test.afterEach( async ( { page } ) => {
		// Never leave the shared development admin in Vietnamese for the other specs.
		await setProfileLanguage( page, 'site-default' ).catch( () => {} );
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

	test( 'the storefront stays English for a Vietnamese staff member', async ( { page, request } ) => {
		await login( page );
		const nonce = ( await ( await page.request.get( '/wp/wp-admin/admin-ajax.php?action=rest-nonce' ) ).text() ).trim();
		const headers = { 'X-WP-Nonce': nonce };
		const products = await ( await page.request.get( '/wp-json/wc/v3/products?per_page=1&type=simple&status=publish', { headers } ) ).json();
		test.skip( ! Array.isArray( products ) || products.length === 0, 'no products in the catalog yet' );
		const address = { first_name: 'Test', last_name: 'Buyer', address_1: '100 Congress Ave', city: 'Austin', state: 'TX', postcode: '78701', country: 'US' };
		const created = await page.request.post( '/wp-json/wc/v3/orders', {
			headers,
			data: { status: 'processing', billing: { ...address, email: 'language-test@example.test', phone: '5125550100' }, shipping: address, line_items: [ { product_id: products[ 0 ].id, quantity: 1 } ] },
		} );
		expect( created.status() ).toBe( 201 );
		const order = await created.json();
		const orderReceived = `/checkout/order-received/${ order.id }/?key=${ order.order_key }`;

		// Premise: this staff member's admin is Vietnamese.
		await setProfileLanguage( page, 'vi' );
		await page.goto( '/wp/wp-admin/' );
		await expect( page.locator( '#adminmenu' ) ).toContainText( 'Đơn hàng' );

		// The same staff member, signed in, on the store front and on the order-received page.
		for ( const path of [ '/', '/shop/', '/cart/', orderReceived ] ) {
			await page.goto( path );
			await expect( page.locator( 'html' ), path ).toHaveAttribute( 'lang', 'en-US' );
			const text = await page.locator( 'main' ).innerText(); // the admin bar is outside <main>
			expect( text, `${ path } as Vietnamese staff has no Vietnamese` ).not.toMatch( VIETNAMESE );
		}
		await expect( page.locator( 'main' ) ).toContainText( 'What happens next' );

		// Back to the account's default, then the same order-received page as a logged-out visitor.
		await setProfileLanguage( page, 'site-default' );
		await expectEnglishForVisitor( request, orderReceived );
	} );
} );

// Outside the describe above on purpose: no login, no profile reset, and it runs even when the catalog is empty
// (the staff test skips then).
test( 'a logged-out visitor gets English pages whatever the staff chose', async ( { request } ) => {
	for ( const path of [ '/', '/cart/', '/checkout/', '/my-account/', '/shop/' ] ) {
		await expectEnglishForVisitor( request, path );
	}
} );
