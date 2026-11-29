<?php
/**
 * Product Sale tag: badge text shown only while the product is on sale.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Product_Sale extends Tag {
	use Concerns\Product_Source;

	public function get_name() {
		return 'themofy-product-sale';
	}

	public function get_title() {
		return esc_html__( 'Product Sale Badge', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_WOOCOMMERCE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_product_source_controls();

		$this->add_control(
			'text',
			[
				'label'       => esc_html__( 'Text', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => __( 'Sale!', 'themofy-dynamic-tags-for-elementor' ),
				'description' => esc_html__( 'Shown only when the product is on sale. {percent} is replaced with the discount percentage (a number).', 'themofy-dynamic-tags-for-elementor' ),
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		$product = $this->get_product();

		if ( ! $product || ! $product->is_on_sale() ) {
			return;
		}

		echo esc_html( str_replace( '{percent}', (string) $this->get_discount_percent( $product ), (string) $this->get_settings( 'text' ) ) );
	}

	/**
	 * Discount in percent; for variable products the biggest discount of any variation.
	 *
	 * @param \WC_Product $product Product.
	 *
	 * @return int
	 */
	private function get_discount_percent( $product ) {
		if ( $product->is_type( 'variable' ) ) {
			$prices = $product->get_variation_prices();
			$pairs  = [];

			foreach ( $prices['regular_price'] as $variation_id => $regular ) {
				$pairs[] = [ $regular, $prices['sale_price'][ $variation_id ] ?? $regular ];
			}
		} else {
			$pairs = [ [ $product->get_regular_price(), $product->get_sale_price() ] ];
		}

		$percent = 0;

		foreach ( $pairs as list( $regular, $sale ) ) {
			$regular = (float) $regular;
			$sale    = (float) $sale;

			if ( $regular > 0 && $sale < $regular ) {
				$percent = max( $percent, ( $regular - $sale ) / $regular * 100 );
			}
		}

		return (int) round( $percent );
	}
}
