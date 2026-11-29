<?php
/**
 * Product Attribute tag: the value(s) of an attribute such as Color or Size.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Attribute extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-attribute';
	}

	public function get_title() {
		return esc_html__( 'Product Attribute', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function is_settings_required() {
		return true;
	}

	public function get_panel_template_setting_key() {
		return 'attribute';
	}

	protected function register_controls() {
		$this->register_product_source_controls();

		$this->add_control(
			'attribute',
			[
				'label'       => esc_html__( 'Attribute', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'color',
				'description' => esc_html__( 'Attribute name or slug, e.g. "color" or "pa_color". Multiple values are comma-separated.', 'themofy-dynamic-tags-for-elementor' ),
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		$product   = $this->get_product();
		$attribute = trim( (string) $this->get_settings( 'attribute' ) );

		if ( $product && '' !== $attribute ) {
			echo esc_html( $product->get_attribute( $attribute ) );
		}
	}
}
