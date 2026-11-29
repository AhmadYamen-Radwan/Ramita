<?php
/**
 * Reading Time tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Reading_Time extends Tag {

	public function get_name() {
		return 'themofy-reading-time';
	}

	public function get_title() {
		return esc_html__( 'Reading Time', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'words_per_minute',
			[
				'label'   => esc_html__( 'Words per Minute', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 200,
				'min'     => 1,
			]
		);

		$this->add_control(
			'format',
			[
				'label'       => esc_html__( 'Format', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				/* translators: Keep the {minutes} placeholder as is. */
				'default'     => __( '{minutes} min read', 'themofy-dynamic-tags-for-elementor' ),
				'description' => esc_html__( '{minutes} is replaced with the number of minutes.', 'themofy-dynamic-tags-for-elementor' ),
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		$post = get_post();

		if ( ! $post ) {
			return;
		}

		$text    = wp_strip_all_tags( excerpt_remove_blocks( strip_shortcodes( $post->post_content ) ) );
		$words   = count( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) );
		$per_min = max( 1, absint( $this->get_settings( 'words_per_minute' ) ) );
		$minutes = max( 1, (int) ceil( $words / $per_min ) );

		echo esc_html( str_replace( '{minutes}', number_format_i18n( $minutes ), (string) $this->get_settings( 'format' ) ) );
	}
}
