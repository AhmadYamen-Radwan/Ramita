<?php
/**
 * Store Page URL tag: links to the WooCommerce shop, cart, checkout and account pages.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Store_Page_URL extends Data_Tag {

	public function get_name() {
		return 'themofy-store-page-url';
	}

	public function get_title() {
		return esc_html__( 'Store Page URL', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::URL_CATEGORY ];
	}

	public function get_panel_template_setting_key() {
		return 'page';
	}

	protected function register_controls() {
		$this->add_control(
			'page',
			[
				'label'   => esc_html__( 'Page', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'shop',
				'options' => [
					'shop'      => esc_html__( 'Shop', 'themofy-dynamic-tags-for-elementor' ),
					'cart'      => esc_html__( 'Cart', 'themofy-dynamic-tags-for-elementor' ),
					'checkout'  => esc_html__( 'Checkout', 'themofy-dynamic-tags-for-elementor' ),
					'myaccount' => esc_html__( 'My Account', 'themofy-dynamic-tags-for-elementor' ),
					'terms'     => esc_html__( 'Terms and Conditions', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function get_value( array $options = [] ) {
		$page = $this->get_settings( 'page' );

		if ( ! in_array( $page, [ 'shop', 'cart', 'checkout', 'myaccount', 'terms' ], true ) ) {
			return '';
		}

		return wc_get_page_permalink( $page );
	}
}
