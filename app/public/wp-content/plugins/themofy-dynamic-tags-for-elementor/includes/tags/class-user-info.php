<?php
/**
 * User Info tag: details of the logged-in visitor.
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

class User_Info extends Tag {

	public function get_name() {
		return 'themofy-user-info';
	}

	public function get_title() {
		return esc_html__( 'User Info', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_USER;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function get_panel_template_setting_key() {
		return 'type';
	}

	/**
	 * The only user fields this tag will print, plus "meta" for a custom meta key.
	 *
	 * @return array<string, string>
	 */
	private function get_fields() {
		return [
			'display_name' => esc_html__( 'Display Name', 'themofy-dynamic-tags-for-elementor' ),
			'first_name'   => esc_html__( 'First Name', 'themofy-dynamic-tags-for-elementor' ),
			'last_name'    => esc_html__( 'Last Name', 'themofy-dynamic-tags-for-elementor' ),
			'nickname'     => esc_html__( 'Nickname', 'themofy-dynamic-tags-for-elementor' ),
			'user_login'   => esc_html__( 'Username', 'themofy-dynamic-tags-for-elementor' ),
			'user_email'   => esc_html__( 'Email', 'themofy-dynamic-tags-for-elementor' ),
			'description'  => esc_html__( 'Biography', 'themofy-dynamic-tags-for-elementor' ),
			'user_url'     => esc_html__( 'Website', 'themofy-dynamic-tags-for-elementor' ),
			'ID'           => esc_html__( 'User ID', 'themofy-dynamic-tags-for-elementor' ),
			'meta'         => esc_html__( 'User Meta', 'themofy-dynamic-tags-for-elementor' ),
		];
	}

	protected function register_controls() {
		$this->add_control(
			'type',
			[
				'label'   => esc_html__( 'Field', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'display_name',
				'options' => $this->get_fields(),
			]
		);

		$this->add_control(
			'meta_key',
			[
				'label'     => esc_html__( 'Meta Key', 'themofy-dynamic-tags-for-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '',
				'condition' => [ 'type' => 'meta' ],
				'ai'        => [ 'active' => false ],
			]
		);
	}

	public function render() {
		if ( ! is_user_logged_in() ) {
			return;
		}

		$type = $this->get_settings( 'type' );

		if ( 'meta' === $type ) {
			$value = Utils::stringify( Utils::get_meta_value( 'user', $this->get_settings( 'meta_key' ) ) );
		} elseif ( array_key_exists( $type, $this->get_fields() ) ) {
			$value = get_the_author_meta( $type, get_current_user_id() );
		} else {
			return;
		}

		echo wp_kses_post( (string) $value );
	}
}
