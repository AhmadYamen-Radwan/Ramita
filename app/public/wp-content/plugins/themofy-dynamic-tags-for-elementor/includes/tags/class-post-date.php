<?php
/**
 * Post Date tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Post_Date extends Tag {

	public function get_name() {
		return 'themofy-post-date';
	}

	public function get_title() {
		return esc_html__( 'Post Date', 'themofy-dynamic-tags-for-elementor' );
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
					'F j, Y'  => wp_date( 'F j, Y' ),
					'Y-m-d'   => wp_date( 'Y-m-d' ),
					'm/d/Y'   => wp_date( 'm/d/Y' ),
					'd/m/Y'   => wp_date( 'd/m/Y' ),
					'human'   => esc_html__( 'Human Readable (2 days ago)', 'themofy-dynamic-tags-for-elementor' ),
					'custom'  => esc_html__( 'Custom', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'custom_format',
			[
				'label'       => esc_html__( 'Custom Format', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'F j, Y',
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

		$modified = 'modified' === $this->get_settings( 'type' );
		$format   = $this->get_settings( 'format' );

		if ( 'human' === $format ) {
			$time  = $modified ? get_post_modified_time( 'U', true ) : get_post_time( 'U', true );
			/* translators: %s: Time difference, e.g. "2 days". */
			$value = sprintf( __( '%s ago', 'themofy-dynamic-tags-for-elementor' ), human_time_diff( $time ) );
		} else {
			if ( 'default' === $format ) {
				$format = '';
			} elseif ( 'custom' === $format ) {
				$format = (string) $this->get_settings( 'custom_format' );
			}

			$value = $modified ? get_the_modified_date( $format ) : get_the_date( $format );
		}

		echo esc_html( $value );
	}
}
