<?php
/**
 * Current Date Time tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Current_Date_Time extends Tag {

	public function get_name() {
		return 'themofy-current-date-time';
	}

	public function get_title() {
		return esc_html__( 'Current Date Time', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_SITE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'format',
			[
				'label'   => esc_html__( 'Format', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default'   => esc_html__( 'Default Date & Time', 'themofy-dynamic-tags-for-elementor' ),
					'date'      => esc_html__( 'Default Date', 'themofy-dynamic-tags-for-elementor' ),
					'time'      => esc_html__( 'Default Time', 'themofy-dynamic-tags-for-elementor' ),
					'F j, Y'    => wp_date( 'F j, Y' ),
					'l, F j, Y' => wp_date( 'l, F j, Y' ),
					'Y-m-d'     => wp_date( 'Y-m-d' ),
					'Y'         => esc_html__( 'Year (for copyright notices)', 'themofy-dynamic-tags-for-elementor' ),
					'custom'    => esc_html__( 'Custom', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'custom_format',
			[
				'label'       => esc_html__( 'Custom Format', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'F j, Y g:i a',
				'description' => esc_html__( 'Uses PHP date format characters.', 'themofy-dynamic-tags-for-elementor' ),
				'condition'   => [ 'format' => 'custom' ],
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		$date_format = get_option( 'date_format' );
		$time_format = get_option( 'time_format' );

		switch ( $this->get_settings( 'format' ) ) {
			case 'default':
				$format = $date_format . ' ' . $time_format;
				break;
			case 'date':
				$format = $date_format;
				break;
			case 'time':
				$format = $time_format;
				break;
			case 'custom':
				$format = (string) $this->get_settings( 'custom_format' );
				break;
			default:
				$format = (string) $this->get_settings( 'format' );
		}

		echo esc_html( wp_date( $format ) );
	}
}
