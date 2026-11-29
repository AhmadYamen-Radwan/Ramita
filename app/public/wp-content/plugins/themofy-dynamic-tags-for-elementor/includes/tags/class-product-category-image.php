<?php
/**
 * Product Category Image tag: thumbnail of the product category being viewed,
 * or of the current product's first category.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Category_Image extends Data_Tag {
	use Concerns\Image_Fallback;

	public function get_name() {
		return 'themofy-product-category-image';
	}

	public function get_title() {
		return esc_html__( 'Product Category Image', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_fallback_control();
	}

	public function get_value( array $options = [] ) {
		$term = get_queried_object();

		if ( ! $term instanceof \WP_Term || 'product_cat' !== $term->taxonomy ) {
			$terms = get_the_ID() ? get_the_terms( get_the_ID(), 'product_cat' ) : false;
			$term  = $terms && ! is_wp_error( $terms ) ? reset( $terms ) : null;
		}

		$image = $term ? Utils::get_image_data( get_term_meta( $term->term_id, 'thumbnail_id', true ) ) : [];

		return $image ? $image : $this->get_fallback_image();
	}
}
