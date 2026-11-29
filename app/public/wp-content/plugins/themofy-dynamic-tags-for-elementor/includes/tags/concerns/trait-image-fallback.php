<?php
/**
 * Fallback image control for image tags.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags\Concerns;

use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

trait Image_Fallback {

	protected function register_fallback_control() {
		$this->add_control(
			'fallback',
			[
				'label' => esc_html__( 'Fallback', 'themofy-dynamic-tags-for-elementor' ),
				'type'  => Controls_Manager::MEDIA,
			]
		);
	}

	/**
	 * @return array Image value, empty `id`/`url` when no fallback was chosen.
	 */
	protected function get_fallback_image() {
		$fallback = Utils::normalize_image( $this->get_settings( 'fallback' ) );

		return $fallback ? $fallback : [
			'id'  => '',
			'url' => '',
		];
	}
}
