<?php
/**
 * Product Data tag: weight, dimensions, total sales and product type.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Data extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-data';
	}

	public function get_title() {
		return esc_html__( 'Product Data', 'themofy-dynamic-tags-for-elementor' );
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
		$this->register_product_source_controls();

		$this->add_control(
			'field',
			[
				'label'   => esc_html__( 'Show', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'weight',
				'options' => [
					'weight'      => esc_html__( 'Weight', 'themofy-dynamic-tags-for-elementor' ),
					'dimensions'  => esc_html__( 'Dimensions', 'themofy-dynamic-tags-for-elementor' ),
					'total_sales' => esc_html__( 'Total Sales', 'themofy-dynamic-tags-for-elementor' ),
					'type'        => esc_html__( 'Product Type', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function render() {
		$product = $this->get_product();

		if ( ! $product ) {
			return;
		}

		switch ( $this->get_settings( 'field' ) ) {
			case 'dimensions':
				$value = $product->has_dimensions() ? wc_format_dimensions( $product->get_dimensions( false ) ) : '';
				break;
			case 'total_sales':
				$value = number_format_i18n( $product->get_total_sales() );
				break;
			case 'type':
				$value = wc_get_product_types()[ $product->get_type() ] ?? $product->get_type();
				break;
			default:
				$value = $product->has_weight() ? wc_format_weight( $product->get_weight() ) : '';
		}

		echo esc_html( $value );
	}
}
