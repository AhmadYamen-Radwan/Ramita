<?php
/**
 * Product SKU tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_SKU extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-sku';
	}

	public function get_title() {
		return esc_html__( 'Product SKU', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_product_source_controls();
	}

	public function render() {
		$product = $this->get_product();

		if ( $product ) {
			echo esc_html( $product->get_sku() );
		}
	}
}
