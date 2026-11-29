<?php
/**
 * Plugin Name:       Themofy Dynamic Tags for Elementor
 * Description:       Adds dynamic tags for posts, archives, site info, authors, users, custom fields, contact links and WooCommerce products to Elementor. Works with the free version of Elementor — no Pro license needed.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            Themofy
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       themofy-dynamic-tags-for-elementor
 *
 * Elementor tested up to: 4.2.4
 * WC requires at least:   5.0
 * WC tested up to:        11.0
 *
 * @package ThemofyDynamicTags
 */

defined( 'ABSPATH' ) || exit;

define( 'THEMOFY_DT_VERSION', '1.0.0' );
define( 'THEMOFY_DT_FILE', __FILE__ );
define( 'THEMOFY_DT_PATH', plugin_dir_path( __FILE__ ) );
define( 'THEMOFY_DT_MIN_ELEMENTOR_VERSION', '3.5.0' );

/**
 * Autoloads `ThemofyDynamicTags\Foo\Bar_Baz` from `includes/foo/class-bar-baz.php` (or `trait-bar-baz.php`).
 */
spl_autoload_register(
	static function ( $class ) {
		$prefix = 'ThemofyDynamicTags\\';

		if ( 0 !== strpos( $class, $prefix ) ) {
			return;
		}

		$parts = explode( '\\', substr( $class, strlen( $prefix ) ) );
		$file  = strtolower( str_replace( '_', '-', array_pop( $parts ) ) ) . '.php';
		$dir   = THEMOFY_DT_PATH . 'includes/' . ( $parts ? strtolower( implode( '/', $parts ) ) . '/' : '' );

		foreach ( [ 'class-', 'trait-' ] as $type ) {
			if ( is_readable( $dir . $type . $file ) ) {
				require $dir . $type . $file;
				return;
			}
		}
	}
);

add_action( 'plugins_loaded', 'themofy_dt_init' );
add_action( 'before_woocommerce_init', 'themofy_dt_declare_woocommerce_compatibility' );

/**
 * Boots the plugin once Elementor is known to be loaded.
 */
function themofy_dt_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'themofy_dt_notice_missing_elementor' );
		return;
	}

	if ( ! version_compare( ELEMENTOR_VERSION, THEMOFY_DT_MIN_ELEMENTOR_VERSION, '>=' ) ) {
		add_action( 'admin_notices', 'themofy_dt_notice_old_elementor' );
		return;
	}

	\ThemofyDynamicTags\Plugin::instance();
}

/**
 * The plugin never touches orders or the checkout, so it is safe with WooCommerce's
 * High-Performance Order Storage and the Cart & Checkout blocks.
 */
function themofy_dt_declare_woocommerce_compatibility() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', THEMOFY_DT_FILE, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', THEMOFY_DT_FILE, true );
	}
}

/**
 * Dependency notices appear only on the Plugins screen, where they can be acted on.
 *
 * @return bool
 */
function themofy_dt_is_plugins_screen() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	return $screen && in_array( $screen->id, [ 'plugins', 'plugins-network' ], true );
}

/**
 * Admin notice shown when Elementor is not active.
 */
function themofy_dt_notice_missing_elementor() {
	if ( ! themofy_dt_is_plugins_screen() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
		esc_html__( 'Themofy Dynamic Tags requires the Elementor plugin to be installed and active.', 'themofy-dynamic-tags-for-elementor' )
	);
}

/**
 * Admin notice shown when the installed Elementor is too old.
 */
function themofy_dt_notice_old_elementor() {
	if ( ! themofy_dt_is_plugins_screen() || ! current_user_can( 'update_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
		esc_html(
			sprintf(
				/* translators: %s: Minimum required Elementor version. */
				__( 'Themofy Dynamic Tags requires Elementor version %s or newer. Please update Elementor.', 'themofy-dynamic-tags-for-elementor' ),
				THEMOFY_DT_MIN_ELEMENTOR_VERSION
			)
		)
	);
}
