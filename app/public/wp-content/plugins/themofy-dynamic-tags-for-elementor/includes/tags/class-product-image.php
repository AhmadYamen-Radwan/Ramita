<?php
/**
 * Product Image tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Image extends Data_Tag {
	use Concerns\Product_Source;
	use Concerns\Image_Fallback;

	public function get_name() {
		return 'themofy-product-image';
	}

	public function get_title() {
		return esc_html__( 'Product Image', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_product_source_controls();
		$this->register_fallback_control();
	}

	public function get_value( array $options = [] ) {
		$product = $this->get_product();
		$image   = $product ? Utils::get_image_data( $product->get_image_id() ) : [];

		if ( $image ) {
			return $image;
		}

		$fallback = $this->get_fallback_image();

		// Without a chosen fallback, behave like WooCommerce and show its placeholder image.
		return $fallback['url'] ? $fallback : [
			'id'  => '',
			'url' => wc_placeholder_img_src( 'full' ),
		];
	}
}
