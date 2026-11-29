<?php
/**
 * "Product" + "Product ID" controls for the WooCommerce tags.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags\Concerns;

use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

trait Product_Source {

	protected function register_product_source_controls() {
		$this->add_control(
			'product_source',
			[
				'label'   => esc_html__( 'Product', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'current',
				'options' => [
					'current' => esc_html__( 'Current Product', 'themofy-dynamic-tags-for-elementor' ),
					'id'      => esc_html__( 'Product by ID', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'product_id',
			[
				'label'       => esc_html__( 'Product ID', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'description' => esc_html__( 'Shown under the product name in Products → All Products.', 'themofy-dynamic-tags-for-elementor' ),
				'condition'   => [ 'product_source' => 'id' ],
			]
		);
	}

	/**
	 * @return \WC_Product|null
	 */
	protected function get_product() {
		if ( 'id' === $this->get_settings( 'product_source' ) ) {
			$product = wc_get_product( absint( $this->get_settings( 'product_id' ) ) );

			// Drafts and private products stay hidden from visitors who can't see them.
			if ( $product && 'publish' !== $product->get_status() && ! current_user_can( 'read_post', $product->get_id() ) ) {
				return null;
			}

			return $product ? $product : null;
		}

		$post_id = get_the_ID();
		$global  = $GLOBALS['product'] ?? null;

		// WooCommerce keeps the loop's product in a global; it can be stale on non-product pages, so match it to the post.
		if ( $global instanceof \WC_Product && $global->get_id() === $post_id ) {
			return $global;
		}

		$product = $post_id ? wc_get_product( $post_id ) : false;

		return $product ? $product : null;
	}
}
