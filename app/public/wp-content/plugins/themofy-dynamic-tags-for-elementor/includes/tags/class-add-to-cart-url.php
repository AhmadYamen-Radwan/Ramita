<?php
/**
 * Add To Cart URL tag: a link that adds a product to the cart.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Add_To_Cart_URL extends Data_Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-add-to-cart-url';
	}

	public function get_title() {
		return esc_html__( 'Add To Cart URL', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::URL_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_product_source_controls();

		$this->add_control(
			'quantity',
			[
				'label'   => esc_html__( 'Quantity', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 1,
				'min'     => 1,
			]
		);

		$this->add_control(
			'redirect',
			[
				'label'   => esc_html__( 'Then Go To', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'current',
				'options' => [
					'current'  => esc_html__( 'Stay on This Page', 'themofy-dynamic-tags-for-elementor' ),
					'cart'     => esc_html__( 'Cart', 'themofy-dynamic-tags-for-elementor' ),
					'checkout' => esc_html__( 'Checkout', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function get_value( array $options = [] ) {
		$product = $this->get_product();

		if ( ! $product ) {
			return '';
		}

		// Variable and grouped products need options picked first, and external products link out:
		// WooCommerce returns the product page or external URL for those.
		if ( ! $product->is_type( 'simple' ) || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return $product->add_to_cart_url();
		}

		switch ( $this->get_settings( 'redirect' ) ) {
			case 'cart':
				$base = wc_get_cart_url();
				break;
			case 'checkout':
				$base = wc_get_checkout_url();
				break;
			default:
				$base = remove_query_arg( [ 'add-to-cart', 'quantity' ], Utils::get_current_url() );
		}

		return add_query_arg(
			[
				'add-to-cart' => $product->get_id(),
				'quantity'    => max( 1, absint( $this->get_settings( 'quantity' ) ) ),
			],
			$base
		);
	}
}
