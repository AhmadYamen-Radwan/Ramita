<?php
/**
 * Post Time tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Post_Time extends Tag {

	public function get_name() {
		return 'themofy-post-time';
	}

	public function get_title() {
		return esc_html__( 'Post Time', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'type',
			[
				'label'   => esc_html__( 'Type', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'published',
				'options' => [
					'published' => esc_html__( 'Published', 'themofy-dynamic-tags-for-elementor' ),
					'modified'  => esc_html__( 'Last Modified', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'format',
			[
				'label'   => esc_html__( 'Format', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default' => esc_html__( 'Default', 'themofy-dynamic-tags-for-elementor' ),
					'g:i a'   => wp_date( 'g:i a' ),
					'g:i A'   => wp_date( 'g:i A' ),
					'H:i'     => wp_date( 'H:i' ),
					'custom'  => esc_html__( 'Custom', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'custom_format',
			[
				'label'       => esc_html__( 'Custom Format', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'g:i a',
				'description' => esc_html__( 'Uses PHP date format characters.', 'themofy-dynamic-tags-for-elementor' ),
				'condition'   => [ 'format' => 'custom' ],
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		if ( ! get_post() ) {
			return;
		}

		$format = $this->get_settings( 'format' );

		if ( 'default' === $format ) {
			$format = '';
		} elseif ( 'custom' === $format ) {
			$format = (string) $this->get_settings( 'custom_format' );
		}

		$value = 'modified' === $this->get_settings( 'type' ) ? get_the_modified_time( $format ) : get_the_time( $format );

		echo esc_html( $value );
	}
}
