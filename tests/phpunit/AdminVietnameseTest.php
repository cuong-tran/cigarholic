<?php
/**
 * Tests for the Vietnamese WP admin, chosen per user (ORD-17): the language packs and the cigarholic-core
 * translations resolve for a staff member whose profile language is Vietnamese, and nothing a customer sees
 * (emails, storefront blocks, the coming-soon page) changes language.
 *
 * @package Cigarholic
 */

namespace Cigarholic\Tests;

// These tests translate WordPress core and WooCommerce strings on purpose, so the text domain is not always cigarholic.
// phpcs:disable WordPress.WP.I18n.MissingArgDomain, WordPress.WP.I18n.TextDomainMismatch

use Cigarholic\Core\Plugin;
use Cigarholic\Core\Provision\Runner;
use WC_Order;
use WC_Product_Simple;
use WP_REST_Request;
use WP_UnitTestCase;

/**
 * Feature IDs: ORD-17, ORD-03, SHP-04, CNT-04.
 */
final class AdminVietnameseTest extends WP_UnitTestCase {

	/**
	 * Letters that exist in Vietnamese only (never in the English store copy).
	 */
	private const VIETNAMESE = '/[ạảãấầẩẫậắằẳẵặẹẻẽếềểễệỉịọỏốồổỗộớờởỡợụủứừửữựỳỵỷỹđơư]/iu';

	/**
	 * The staff member whose profile language is Tiếng Việt.
	 *
	 * @var int
	 */
	private int $staff_id = 0;

	/**
	 * Domains whose translations the tests reload.
	 *
	 * @var list<string>
	 */
	private const DOMAINS = array( 'default', 'woocommerce', 'cigarholic' );

	/**
	 * An administrator with locale vi who is inside the admin, mail trapped.
	 */
	public function set_up(): void {
		parent::set_up();
		$this->staff_id = self::factory()->user->create(
			array(
				'role'   => 'administrator',
				'locale' => 'vi',
			)
		);
		reset_phpmailer_instance();
	}

	/**
	 * Back to the logged-out English front end the other tests expect.
	 */
	public function tear_down(): void {
		set_current_screen( 'front' );
		wp_set_current_user( 0 );
		$this->reload_translations();
		parent::tear_down();
		// The provisioning step 00 sets the permalink structure on the shared rewrite object; once the suite's
		// transaction is rolled back, make that object follow the database again for the next test.
		wp_cache_flush();
		$GLOBALS['wp_rewrite']->init();
	}

	/**
	 * Drops every loaded catalog so the next string is translated for the locale determined now.
	 *
	 * @return void
	 */
	private function reload_translations(): void {
		foreach ( self::DOMAINS as $domain ) {
			unload_textdomain( $domain, true );
		}
		// As wp-settings.php does for a request: WordPress's own catalog plus, inside the admin, admin-<locale>.mo.
		load_default_textdomain( determine_locale() );
	}

	/**
	 * Acts as the staff member on an admin screen, as WP admin does for a user with a language set.
	 *
	 * @return void
	 */
	private function enter_admin(): void {
		wp_set_current_user( $this->staff_id );
		set_current_screen( 'dashboard' );
		$this->reload_translations();
		// Premise of every test that calls this: Vietnamese really is active (fails when the packs are missing).
		$this->assertSame( 'Vận chuyển', __( 'Shipping', 'woocommerce' ), 'premise: the WooCommerce Vietnamese pack is loaded for the staff member' );
		$this->assertSame( 'Hồ sơ', __( 'Profile' ), 'premise: the WordPress Vietnamese pack is loaded for the staff member' );
	}

	/**
	 * The site language is English and the staff member's language is Vietnamese.
	 */
	public function test_site_locale_stays_english_while_the_user_locale_is_vietnamese(): void {
		$this->enter_admin();
		$this->assertSame( 'en_US', get_locale() );
		$this->assertSame( 'vi', get_user_locale( $this->staff_id ) );
		$this->assertSame( 'vi', determine_locale() );
		$this->assertContains( 'vi', get_available_languages(), 'the pinned Vietnamese pack is installed in WP_LANG_DIR' );
		$this->assertSame( '', (string) get_option( 'WPLANG', '' ) );
	}

	/**
	 * A WordPress core string, a WooCommerce string and a cigarholic-core string resolve in Vietnamese in the admin.
	 */
	public function test_core_woocommerce_and_cigarholic_strings_are_vietnamese_in_admin(): void {
		$this->enter_admin();

		$this->assertSame( 'Hồ sơ', __( 'Profile' ), 'WordPress core (admin)' );
		$this->assertSame( 'Bài viết', __( 'Posts' ), 'WordPress core' );
		$this->assertSame( 'Cài đặt', __( 'Settings', 'woocommerce' ), 'WooCommerce' );
		$this->assertSame( 'Vận chuyển', __( 'Shipping', 'woocommerce' ), 'WooCommerce' );
		$this->assertSame( 'Thông số kỹ thuật', _x( 'Specifications', 'product data tab', 'cigarholic' ), 'cigarholic-core' );
		$this->assertSame( 'Specifications', __( 'Specifications', 'cigarholic' ), 'the theme\'s heading (no context) is never translated' );
		$this->assertSame( 'Thanh thông báo', __( 'Announcement bar', 'cigarholic' ), 'cigarholic-core' );
	}

	/**
	 * The product data tab the manager edits shows its Vietnamese label, and a plural form translates.
	 */
	public function test_product_data_tab_and_plural_in_admin(): void {
		$this->enter_admin();
		$tabs = apply_filters( 'woocommerce_product_data_tabs', array() );
		$this->assertIsArray( $tabs );
		$labels = wp_list_pluck( $tabs, 'label' );
		$this->assertContains( 'Thông số kỹ thuật', $labels );
		/* translators: %s: number of signups. */
		$this->assertSame( 'Đã có 3 lượt đăng ký.', sprintf( _n( '%s signup so far.', '%s signups so far.', 3, 'cigarholic' ), '3' ) );
	}

	/**
	 * The block editor script of a cigarholic block gets its Vietnamese JSON translations.
	 */
	public function test_block_editor_script_translations(): void {
		$this->enter_admin();
		$handle = 'cigarholic-ship-time-editor-script';
		$this->assertArrayHasKey( $handle, wp_scripts()->registered, 'the block registers its editor script' );
		$this->assertSame( 'cigarholic', wp_scripts()->registered[ $handle ]->textdomain, 'WordPress was told which domain the script uses' );
		$json = load_script_textdomain( $handle, 'cigarholic' );
		$this->assertIsString( $json );
		$this->assertStringContainsString( 'Hiển thị cam kết thời gian gửi hàng', $json );
	}

	/**
	 * Strings written for customers (and everything the theme prints) have no Vietnamese in the catalog, and
	 * resolve to English for a Vietnamese user.
	 */
	public function test_customer_facing_strings_have_no_vietnamese(): void {
		$this->enter_admin();
		$customer = array(
			'Thank you. We will email you when the store opens.',
			'Track your package',
			'What happens next',
			'Your {site_title} order {order_number} has shipped',
			'Please enter a valid email address.',
		);
		foreach ( $customer as $msgid ) {
			$this->assertSame( $msgid, __( $msgid, 'cigarholic' ), $msgid ); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
		}

		$po = $this->catalog();
		foreach ( $customer as $msgid ) {
			$entry = $po->entries[ $msgid ] ?? null;
			$this->assertTrue( null === $entry || '' === ( $entry->translations[0] ?? '' ), "customer string is translated in the catalog: $msgid" );
		}
	}

	/**
	 * Nothing the theme prints (patterns, templates) has a Vietnamese translation in the cigarholic-core catalog:
	 * both use the `cigarholic` text domain, and a Vietnamese staff member who saves a template in the Site Editor
	 * would otherwise freeze the translation into what customers see.
	 */
	public function test_no_theme_string_is_translated(): void {
		$theme = array();
		$files = new \RecursiveIteratorIterator( new \RecursiveDirectoryIterator( get_theme_root() . '/cigarholic', \FilesystemIterator::SKIP_DOTS ) );
		foreach ( $files as $file ) {
			if ( 'php' !== $file->getExtension() ) {
				continue;
			}
			preg_match_all( "/\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\\\]|\\\\.)*)'\s*,\s*'cigarholic'/", (string) file_get_contents( $file->getPathname() ), $m ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- reads a local theme file, not a URL.
			foreach ( $m[1] as $msgid ) {
				$theme[] = stripcslashes( $msgid );
			}
		}
		$this->assertContains( 'Specifications', $theme, 'premise: the scan finds the theme\'s strings' );

		$po = $this->catalog();
		foreach ( array_unique( $theme ) as $msgid ) {
			$entry = $po->entries[ $msgid ] ?? null; // Entries with a context are keyed "context\x04msgid", so they never match.
			$this->assertTrue( null === $entry || '' === ( $entry->translations[0] ?? '' ), "the theme string is translated in cigarholic-vi.po: $msgid" );
		}
	}

	/**
	 * The Vietnamese catalog of cigarholic-core, read from the .po.
	 *
	 * @return \PO
	 */
	private function catalog(): \PO {
		require_once ABSPATH . WPINC . '/pomo/po.php';
		$po = new \PO();
		$this->assertTrue( $po->import_from_file( Plugin::instance()->dir() . '/languages/cigarholic-vi.po' ) );
		return $po;
	}

	/**
	 * Triggers WooCommerce's processing email while the staff member is on an admin screen.
	 *
	 * @return array<string, string> Subject => body of each mail the customer received.
	 */
	private function sent_after_processing(): array {
		$product = new WC_Product_Simple();
		$product->set_name( 'Vietnamese admin test humidor' );
		$product->set_regular_price( '120' );
		$product->save();
		$order = wc_create_order();
		$this->assertInstanceOf( WC_Order::class, $order );
		$order->add_product( $product, 1 );
		$order->set_billing_email( 'buyer@example.test' );
		$order->set_billing_first_name( 'Sam' );
		$order->set_status( 'pending' );
		$order->save();
		reset_phpmailer_instance();

		$this->enter_admin();
		$this->assertSame( 'vi', determine_locale(), 'premise: the admin is Vietnamese when the order changes status' );
		$order->update_status( 'processing' );

		$sent = array();
		foreach ( tests_retrieve_phpmailer_instance()->mock_sent as $mail ) {
			// Only what the customer receives; WooCommerce's own staff notifications ("New order") are not covered.
			if ( in_array( 'buyer@example.test', array_column( $mail['to'], 0 ), true ) ) {
				$sent[ (string) $mail['subject'] ] = (string) $mail['body'];
			}
		}
		return $sent;
	}

	/**
	 * The customer's order email is English, subject and body, when a Vietnamese admin moves the order.
	 */
	public function test_processing_email_is_english_when_a_vietnamese_admin_triggers_it(): void {
		$sent = $this->sent_after_processing();
		$this->assertNotEmpty( $sent, 'the customer was emailed' );

		$subjects = array_keys( $sent );
		$customer = array_values( array_filter( $subjects, static fn( string $s ): bool => str_contains( $s, 'order' ) && ! str_contains( $s, 'New order' ) ) );
		$this->assertNotEmpty( $customer, 'the customer email is in: ' . implode( ' | ', $subjects ) );
		foreach ( $sent as $subject => $body ) {
			$this->assertDoesNotMatchRegularExpression( self::VIETNAMESE, $subject, 'subject' );
			$this->assertDoesNotMatchRegularExpression( self::VIETNAMESE, wp_strip_all_tags( $body ), "body of: $subject" );
		}
		$this->assertStringContainsString( 'What happens next', $sent[ $customer[0] ] );
	}

	/**
	 * The shipping email (Shipping\Tracking) is English when a Vietnamese admin ships the order.
	 */
	public function test_shipping_email_is_english_when_a_vietnamese_admin_ships(): void {
		$product = new WC_Product_Simple();
		$product->set_name( 'Vietnamese admin shipping humidor' );
		$product->set_regular_price( '90' );
		$product->save();
		$order = wc_create_order();
		$this->assertInstanceOf( WC_Order::class, $order );
		$order->add_product( $product, 1 );
		$order->set_billing_email( 'buyer@example.test' );
		$order->set_billing_first_name( 'Sam' );
		$order->set_status( 'processing' );
		$order->save();
		reset_phpmailer_instance();

		$this->enter_admin();
		$item    = array_values( $order->get_items() )[0];
		$request = new WP_REST_Request( 'POST', '/wc/v3/orders/' . $order->get_id() . '/fulfillments' );
		$request->set_query_params( array( 'notify_customer' => true ) );
		$request->set_header( 'content-type', 'application/json' );
		$request->set_body(
			(string) wp_json_encode(
				array(
					'status'       => 'fulfilled',
					'is_fulfilled' => true,
					'items'        => array(
						array(
							'item_id' => $item->get_id(),
							'qty'     => $item->get_quantity(),
						),
					),
					'meta_data'    => array(
						array(
							'key'   => '_tracking_number',
							'value' => '9400111899223197428490',
						),
						array(
							'key'   => '_shipment_provider',
							'value' => 'usps',
						),
						array(
							'key'   => '_tracking_url',
							'value' => 'https://tools.usps.com/go/TrackConfirmAction?tLabels=9400111899223197428490',
						),
					),
				)
			)
		);
		$this->assertSame( 201, rest_do_request( $request )->get_status() );

		$shipping = null;
		foreach ( tests_retrieve_phpmailer_instance()->mock_sent as $mail ) {
			if ( str_contains( (string) $mail['subject'], 'has shipped' ) ) {
				$shipping = $mail;
			}
		}
		$this->assertNotNull( $shipping, 'the shipping email was sent' );
		$this->assertMatchesRegularExpression( '/^Your .+ order .+ has shipped$/', (string) $shipping['subject'] );
		$this->assertDoesNotMatchRegularExpression( self::VIETNAMESE, wp_strip_all_tags( (string) $shipping['body'] ) );
		$this->assertStringContainsString( 'Track your package', (string) $shipping['body'] );
		$this->assertStringContainsString( 'Tracking number', (string) $shipping['body'] );
	}

	/**
	 * Renders the storefront blocks and returns their text, as the current request would print it.
	 *
	 * @return string
	 */
	private function storefront_text(): string {
		$product = new WC_Product_Simple();
		$product->set_name( 'Storefront English test humidor' );
		$product->set_regular_price( '150' );
		$product->save();

		$markup = '';
		foreach ( array( 'cigarholic/signup-form', 'cigarholic/contact-form', 'cigarholic/announcement-bar', 'cigarholic/ship-time', 'cigarholic/spec-table' ) as $block ) {
			$markup .= '<!-- wp:' . $block . ' /-->';
		}
		$GLOBALS['post'] = get_post( $product->get_id() ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		$html            = do_blocks( $markup );
		$this->assertStringContainsString( 'cigarholic-signup', $html, 'the signup form (coming-soon page) rendered' );
		$this->assertStringNotContainsString( 'lang="vi', $html );
		return wp_strip_all_tags( $html );
	}

	/**
	 * The storefront blocks and the coming-soon signup print no Vietnamese for a logged-out visitor, and the
	 * Vietnamese staff member sees the same English on the front end (outside the admin the site language rules).
	 */
	public function test_storefront_and_coming_soon_print_no_vietnamese(): void {
		$this->enter_admin(); // Premise: Vietnamese is active for this user in the admin.

		// The same staff member on the front end.
		set_current_screen( 'front' );
		$this->reload_translations();
		$this->assertSame( 'en_US', determine_locale() );
		$this->assertSame( 'Shipping', __( 'Shipping', 'woocommerce' ), 'staff see WooCommerce in English on the front end' );
		$this->assertDoesNotMatchRegularExpression( self::VIETNAMESE, $this->storefront_text(), 'logged-in staff, front end' );

		// A logged-out visitor.
		wp_set_current_user( 0 );
		$this->reload_translations();
		$this->assertSame( 'en_US', determine_locale() );
		$this->assertDoesNotMatchRegularExpression( self::VIETNAMESE, $this->storefront_text(), 'logged-out visitor' );
	}

	/**
	 * Provisioning leaves the site language and every user's language alone and a second run changes nothing.
	 */
	public function test_provisioning_never_sets_a_language(): void {
		$other = self::factory()->user->create( array( 'role' => 'shop_manager' ) );
		$this->assertSame( '', (string) get_user_meta( $other, 'locale', true ) );

		$lines  = array();
		$runner = new Runner(
			Plugin::instance()->provision_dir(),
			static function ( string $line ) use ( &$lines ): void {
				$lines[] = $line;
			}
		);
		$runner->run( false );
		$this->assertSame( 0, $runner->run( true ), "second run is not a no-op:\n" . implode( "\n", $lines ) );

		$this->assertContains( '   ok: Vietnamese is selectable under Users > Profile > Language', $lines );
		$this->assertSame( array(), preg_grep( '/warning:/', $lines ), 'no warning from the language step' );
		$this->assertSame( '', (string) get_option( 'WPLANG', '' ) );
		$this->assertSame( 'vi', get_user_meta( $this->staff_id, 'locale', true ), 'the staff member keeps their language' );
		$this->assertSame( '', (string) get_user_meta( $other, 'locale', true ), 'nobody else is switched' );
	}
}
