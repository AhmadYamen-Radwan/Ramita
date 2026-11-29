<?php
/**
 * Cart Info tag: item count, subtotal or total of the visitor's cart.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Cart_Info extends Tag {

	const FIELDS = [ 'count', 'subtotal', 'total' ];

	public function get_name() {
		return 'themofy-cart-info';
	}

	public function get_title() {
		return esc_html__( 'Cart Info', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function get_panel_template_setting_key() {
		return 'field';
	}

	protected function register_controls() {
		$this->add_control(
			'field',
			[
				'label'   => esc_html__( 'Show', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'count',
				'options' => [
					'count'    => esc_html__( 'Number of Items', 'themofy-dynamic-tags-for-elementor' ),
					'subtotal' => esc_html__( 'Subtotal', 'themofy-dynamic-tags-for-elementor' ),
					'total'    => esc_html__( 'Total', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function render() {
		$field = $this->get_settings( 'field' );

		if ( ! in_array( $field, self::FIELDS, true ) ) {
			return;
		}

		// Lets WooCommerce refresh the value after AJAX add-to-cart and on cached pages (see add_fragments()).
		wp_enqueue_script( 'wc-cart-fragments' );

		echo wp_kses( self::get_html( $field ), Utils::price_allowed_html() );
	}

	/**
	 * Sends fresh cart values to WooCommerce's cart fragments script, which swaps them into the page.
	 *
	 * @param array $fragments Selector => HTML.
	 *
	 * @return array
	 */
	public static function add_fragments( $fragments ) {
		foreach ( self::FIELDS as $field ) {
			$fragments[ 'span.themofy-cart-' . $field ] = self::get_html( $field );
		}

		return $fragments;
	}

	/**
	 * @param string $field One of self::FIELDS.
	 *
	 * @return string
	 */
	private static function get_html( $field ) {
		$cart = WC()->cart;

		if ( ! $cart ) {
			$value = 'count' === $field ? '0' : '';
		} elseif ( 'subtotal' === $field ) {
			$value = $cart->get_cart_subtotal();
		} elseif ( 'total' === $field ) {
			$value = $cart->get_total();
		} else {
			$value = (string) $cart->get_cart_contents_count();
		}

		return sprintf( '<span class="themofy-cart-%s">%s</span>', esc_attr( $field ), wp_kses( $value, Utils::price_allowed_html() ) );
	}
}
