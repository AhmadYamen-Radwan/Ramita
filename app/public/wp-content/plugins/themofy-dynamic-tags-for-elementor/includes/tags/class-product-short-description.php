<?php
/**
 * Product Short Description tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Short_Description extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-short-description';
	}

	public function get_title() {
		return esc_html__( 'Product Short Description', 'themofy-dynamic-tags-for-elementor' );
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
			/** This filter is documented in woocommerce/templates/single-product/short-description.php */
			echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce filter.
		}
	}
}
