<?php
/**
 * Shortcode tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Shortcode extends Tag {

	public function get_name() {
		return 'themofy-shortcode';
	}

	public function get_title() {
		return esc_html__( 'Shortcode', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_SITE;
	}

	public function get_categories() {
		return [
			TagsModule::TEXT_CATEGORY,
			TagsModule::URL_CATEGORY,
			TagsModule::NUMBER_CATEGORY,
			TagsModule::COLOR_CATEGORY,
			TagsModule::POST_META_CATEGORY,
		];
	}

	public function is_settings_required() {
		return true;
	}

	protected function register_controls() {
		$this->add_control(
			'shortcode',
			[
				'label'       => esc_html__( 'Shortcode', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => '',
				'placeholder' => '[my_shortcode]',
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		$shortcode = (string) $this->get_settings( 'shortcode' );

		if ( '' === trim( $shortcode ) ) {
			return;
		}

		/**
		 * Filters the HTML allowed in shortcode output (default: what's allowed in post content).
		 *
		 * Add tags such as `form`, `input` or `iframe` here for shortcodes that print them.
		 *
		 * @param array  $allowed_html Allowed tags and attributes, as for wp_kses().
		 * @param string $shortcode    The shortcode being rendered.
		 */
		$allowed_html = apply_filters( 'themofy_dt_shortcode_allowed_html', wp_kses_allowed_html( 'post' ), $shortcode );

		echo wp_kses( do_shortcode( $shortcode ), $allowed_html );
	}
}
