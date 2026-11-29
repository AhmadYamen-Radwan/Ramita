<?php
/**
 * "Source" + "Field Key" controls for the custom field tags.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags\Concerns;

use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

trait Meta_Source {

	public function is_settings_required() {
		return true;
	}

	public function get_panel_template_setting_key() {
		return 'key';
	}

	protected function register_meta_source_controls() {
		$this->add_control(
			'source',
			[
				'label'   => esc_html__( 'Source', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'post',
				'options' => Utils::get_meta_sources(),
			]
		);

		$this->add_control(
			'key',
			[
				'label'       => esc_html__( 'Field Key', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'my_field',
				'description' => esc_html__( 'Meta key or ACF field name.', 'themofy-dynamic-tags-for-elementor' ),
				'ai'          => [ 'active' => false ],
			]
		);
	}

	/**
	 * @return mixed
	 */
	protected function get_meta_value() {
		return Utils::get_meta_value( $this->get_settings( 'source' ), $this->get_settings( 'key' ) );
	}
}
