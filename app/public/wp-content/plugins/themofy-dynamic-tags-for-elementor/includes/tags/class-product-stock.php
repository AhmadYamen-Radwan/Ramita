<?php
/**
 * Product Stock tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Stock extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-stock';
	}

	public function get_title() {
		return esc_html__( 'Product Stock', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY, TagsModule::NUMBER_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_product_source_controls();

		$this->add_control(
			'show',
			[
				'label'   => esc_html__( 'Show', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'status',
				'options' => [
					'status'   => esc_html__( 'Stock Status ("In stock", "3 in stock")', 'themofy-dynamic-tags-for-elementor' ),
					'quantity' => esc_html__( 'Quantity Only', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function render() {
		$product = $this->get_product();

		if ( ! $product ) {
			return;
		}

		if ( 'quantity' === $this->get_settings( 'show' ) ) {
			$quantity = $product->managing_stock() ? $product->get_stock_quantity() : null;

			if ( null !== $quantity ) {
				echo (int) $quantity;
			}

			return;
		}

		// WooCommerce leaves the text empty for in-stock products that don't track quantity.
		$text = $product->get_availability()['availability'] ?? '';

		if ( '' === $text ) {
			$text = wc_get_product_stock_status_options()[ $product->get_stock_status() ] ?? '';
		}

		echo esc_html( $text );
	}
}
