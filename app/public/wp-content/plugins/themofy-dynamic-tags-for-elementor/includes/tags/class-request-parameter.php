<?php
/**
 * Request Parameter tag: a value from the URL query string or a WordPress query var.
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

class Request_Parameter extends Tag {

	public function get_name() {
		return 'themofy-request-parameter';
	}

	public function get_title() {
		return esc_html__( 'Request Parameter', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_SITE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY, TagsModule::POST_META_CATEGORY ];
	}

	public function is_settings_required() {
		return true;
	}

	public function get_panel_template_setting_key() {
		return 'param_name';
	}

	protected function register_controls() {
		$this->add_control(
			'request_type',
			[
				'label'   => esc_html__( 'Type', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'get',
				'options' => [
					'get'       => esc_html__( 'URL Parameter (GET)', 'themofy-dynamic-tags-for-elementor' ),
					'query_var' => esc_html__( 'Query Var', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'param_name',
			[
				'label'       => esc_html__( 'Parameter Name', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'utm_source',
				'ai'          => [ 'active' => false ],
			]
		);
	}

	public function render() {
		$name = trim( (string) $this->get_settings( 'param_name' ) );

		if ( '' === $name ) {
			return;
		}

		if ( 'query_var' === $this->get_settings( 'request_type' ) ) {
			$value = sanitize_text_field( Utils::stringify( get_query_var( $name ) ) );
		} else {
			// Only displayed, never saved or acted on, so there is no action for a nonce to protect.
			$value = isset( $_GET[ $name ] ) ? sanitize_text_field( wp_unslash( $_GET[ $name ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		echo esc_html( $value );
	}
}
