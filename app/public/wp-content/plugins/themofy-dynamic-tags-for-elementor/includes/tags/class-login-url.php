<?php
/**
 * Login / Logout URL tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Login_URL extends Data_Tag {

	public function get_name() {
		return 'themofy-login-url';
	}

	public function get_title() {
		return esc_html__( 'Login / Logout URL', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_LINKS;
	}

	public function get_categories() {
		return [ TagsModule::URL_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'action',
			[
				'label'   => esc_html__( 'Link', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => [
					'auto'         => esc_html__( 'Login or Logout (automatic)', 'themofy-dynamic-tags-for-elementor' ),
					'login'        => esc_html__( 'Login', 'themofy-dynamic-tags-for-elementor' ),
					'logout'       => esc_html__( 'Logout', 'themofy-dynamic-tags-for-elementor' ),
					'register'     => esc_html__( 'Register', 'themofy-dynamic-tags-for-elementor' ),
					'lostpassword' => esc_html__( 'Lost Password', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'redirect',
			[
				'label'   => esc_html__( 'Redirect After', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'current',
				'options' => [
					'current' => esc_html__( 'Current Page', 'themofy-dynamic-tags-for-elementor' ),
					'home'    => esc_html__( 'Home Page', 'themofy-dynamic-tags-for-elementor' ),
					'none'    => esc_html__( 'WordPress Default', 'themofy-dynamic-tags-for-elementor' ),
				],
				'condition' => [ 'action!' => 'register' ],
			]
		);
	}

	public function get_value( array $options = [] ) {
		switch ( $this->get_settings( 'redirect' ) ) {
			case 'home':
				$redirect = home_url( '/' );
				break;
			case 'none':
				$redirect = '';
				break;
			default:
				$redirect = Utils::get_current_url();
		}

		$action = $this->get_settings( 'action' );

		if ( 'auto' === $action ) {
			$action = is_user_logged_in() ? 'logout' : 'login';
		}

		switch ( $action ) {
			case 'logout':
				// wp_logout_url() returns an HTML-escaped URL; tags must return it raw, Elementor escapes on output.
				return str_replace( '&amp;', '&', wp_logout_url( $redirect ) );
			case 'register':
				return wp_registration_url();
			case 'lostpassword':
				return wp_lostpassword_url( $redirect );
			default:
				return wp_login_url( $redirect );
		}
	}
}
