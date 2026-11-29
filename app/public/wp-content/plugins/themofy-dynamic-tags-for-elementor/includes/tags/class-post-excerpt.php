<?php
/**
 * Post Excerpt tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Post_Excerpt extends Tag {

	public function get_name() {
		return 'themofy-post-excerpt';
	}

	public function get_title() {
		return esc_html__( 'Post Excerpt', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'length',
			[
				'label'       => esc_html__( 'Length (words)', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'description' => esc_html__( '0 shows the full excerpt.', 'themofy-dynamic-tags-for-elementor' ),
			]
		);

		$this->add_control(
			'generate',
			[
				'label'       => esc_html__( 'Generate From Content', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => 'yes',
				'description' => esc_html__( 'Used when the post has no manual excerpt.', 'themofy-dynamic-tags-for-elementor' ),
			]
		);
	}

	public function render() {
		$post = get_post();

		if ( ! $post || post_password_required( $post ) ) {
			return;
		}

		$excerpt = $post->post_excerpt;
		$length  = absint( $this->get_settings( 'length' ) );

		if ( '' === trim( $excerpt ) && Utils::is_on( $this->get_settings( 'generate' ) ) ) {
			// Built from the raw content on purpose: running `the_content` here would render this Elementor page inside itself.
			$excerpt = wp_strip_all_tags( excerpt_remove_blocks( strip_shortcodes( $post->post_content ) ) );

			if ( ! $length ) {
				/** This filter is documented in wp-includes/formatting.php */
				$length = (int) apply_filters( 'excerpt_length', 55 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core filter.
			}
		}

		if ( $length ) {
			$excerpt = wp_trim_words( $excerpt, $length );
		}

		echo wp_kses_post( $excerpt );
	}
}
