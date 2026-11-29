<?php
/**
 * Post Terms tag.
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

class Post_Terms extends Tag {

	public function get_name() {
		return 'themofy-post-terms';
	}

	public function get_title() {
		return esc_html__( 'Post Terms', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function get_panel_template_setting_key() {
		return 'taxonomy';
	}

	protected function register_controls() {
		$taxonomies = [];

		foreach ( get_taxonomies( [ 'public' => true ], 'objects' ) as $taxonomy ) {
			$taxonomies[ $taxonomy->name ] = sprintf( '%s (%s)', $taxonomy->label, $taxonomy->name );
		}

		$this->add_control(
			'taxonomy',
			[
				'label'   => esc_html__( 'Taxonomy', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'category',
				'options' => $taxonomies,
			]
		);

		$this->add_control(
			'separator',
			[
				'label'   => esc_html__( 'Separator', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => ', ',
				'ai'      => [ 'active' => false ],
			]
		);

		$this->add_control(
			'link',
			[
				'label'   => esc_html__( 'Link to Term', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
	}

	public function render() {
		$post_id  = get_the_ID();
		$taxonomy = $this->get_settings( 'taxonomy' );

		if ( ! $post_id || ! taxonomy_exists( $taxonomy ) ) {
			return;
		}

		$separator = (string) $this->get_settings( 'separator' );

		if ( Utils::is_on( $this->get_settings( 'link' ) ) ) {
			$value = get_the_term_list( $post_id, $taxonomy, '', $separator );
		} else {
			$terms = get_the_terms( $post_id, $taxonomy );
			$value = $terms && ! is_wp_error( $terms ) ? implode( $separator, wp_list_pluck( $terms, 'name' ) ) : '';
		}

		if ( is_string( $value ) ) {
			echo wp_kses_post( $value );
		}
	}
}
