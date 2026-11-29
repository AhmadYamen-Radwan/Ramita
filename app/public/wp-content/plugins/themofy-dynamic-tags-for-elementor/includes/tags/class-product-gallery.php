<?php
/**
 * Product Gallery tag: the product's gallery images.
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

class Product_Gallery extends Data_Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-gallery';
	}

	public function get_title() {
		return esc_html__( 'Product Gallery', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::GALLERY_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_product_source_controls();

		$this->add_control(
			'include_main_image',
			[
				'label'   => esc_html__( 'Include Main Image', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => '',
			]
		);
	}

	public function get_value( array $options = [] ) {
		$product = $this->get_product();

		if ( ! $product ) {
			return [];
		}

		$ids = $product->get_gallery_image_ids();

		if ( Utils::is_on( $this->get_settings( 'include_main_image' ) ) && $product->get_image_id() ) {
			array_unshift( $ids, $product->get_image_id() );
		}

		$images = [];

		foreach ( array_unique( $ids ) as $id ) {
			$image = Utils::get_image_data( $id );

			if ( $image ) {
				$images[] = [
					'id'  => $image['id'],
					'url' => $image['url'],
				];
			}
		}

		return $images;
	}
}
