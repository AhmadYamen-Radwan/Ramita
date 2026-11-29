<?php
/**
 * Product Price tag.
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

class Product_Price extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-price';
	}

	public function get_title() {
		return esc_html__( 'Product Price', 'themofy-dynamic-tags-for-elementor' );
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
			'format',
			[
				'label'       => esc_html__( 'Show', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'html',
				'options'     => [
					'html'    => esc_html__( 'Price', 'themofy-dynamic-tags-for-elementor' ),
					'regular' => esc_html__( 'Regular Price', 'themofy-dynamic-tags-for-elementor' ),
					'sale'    => esc_html__( 'Sale Price', 'themofy-dynamic-tags-for-elementor' ),
					'number'  => esc_html__( 'Number Only', 'themofy-dynamic-tags-for-elementor' ),
				],
				'description' => esc_html__( '"Price" shows sale prices with the old price crossed out, and price ranges for variable products. "Number Only" has no currency symbol.', 'themofy-dynamic-tags-for-elementor' ),
			]
		);
	}

	public function render() {
		$product = $this->get_product();

		if ( ! $product ) {
			return;
		}

		$variable = $product->is_type( 'variable' );
		$html     = '';

		switch ( $this->get_settings( 'format' ) ) {
			case 'regular':
				// Variable products: the lowest variation price, already adjusted for tax display.
				$price = $variable
					? $product->get_variation_regular_price( 'min', true )
					: wc_get_price_to_display( $product, [ 'price' => $product->get_regular_price() ] );

				if ( is_numeric( $price ) && ( $variable || '' !== $product->get_regular_price() ) ) {
					$html = wc_price( $price );
				}
				break;

			case 'sale':
				$price = $variable
					? $product->get_variation_sale_price( 'min', true )
					: wc_get_price_to_display( $product, [ 'price' => $product->get_sale_price() ] );

				if ( $product->is_on_sale() && is_numeric( $price ) ) {
					$html = wc_price( $price );
				}
				break;

			case 'number':
				$html = wc_format_decimal( wc_get_price_to_display( $product ), wc_get_price_decimals() );
				break;

			default:
				$html = $product->get_price_html();
		}

		echo wp_kses( $html, Utils::price_allowed_html() );
	}
}
