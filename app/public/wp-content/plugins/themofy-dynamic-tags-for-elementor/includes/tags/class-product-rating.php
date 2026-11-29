<?php
/**
 * Product Rating tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Rating extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-rating';
	}

	public function get_title() {
		return esc_html__( 'Product Rating', 'themofy-dynamic-tags-for-elementor' );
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
			'field',
			[
				'label'   => esc_html__( 'Show', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'average',
				'options' => [
					'average'      => esc_html__( 'Average Rating (4.5)', 'themofy-dynamic-tags-for-elementor' ),
					'rating_count' => esc_html__( 'Number of Ratings', 'themofy-dynamic-tags-for-elementor' ),
					'review_count' => esc_html__( 'Number of Reviews', 'themofy-dynamic-tags-for-elementor' ),
					'stars'        => esc_html__( 'Star Rating (WooCommerce stars)', 'themofy-dynamic-tags-for-elementor' ),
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
			case 'rating_count':
				echo (int) $product->get_rating_count();
				break;
			case 'review_count':
				echo (int) $product->get_review_count();
				break;
			case 'stars':
				echo wp_kses_post( wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ) );
				break;
			default:
				echo esc_html( round( (float) $product->get_average_rating(), 1 ) );
		}
	}
}
