<?php
/**
 * Author Info tag.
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

class Author_Info extends Tag {

	public function get_name() {
		return 'themofy-author-info';
	}

	public function get_title() {
		return esc_html__( 'Author Info', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_AUTHOR;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function get_panel_template_setting_key() {
		return 'key';
	}

	/**
	 * The only author fields this tag will print; never the login name or other account data.
	 *
	 * @return array<string, string>
	 */
	private function get_fields() {
		return [
			'description'  => esc_html__( 'Biography', 'themofy-dynamic-tags-for-elementor' ),
			'display_name' => esc_html__( 'Display Name', 'themofy-dynamic-tags-for-elementor' ),
			'first_name'   => esc_html__( 'First Name', 'themofy-dynamic-tags-for-elementor' ),
			'last_name'    => esc_html__( 'Last Name', 'themofy-dynamic-tags-for-elementor' ),
			'nickname'     => esc_html__( 'Nickname', 'themofy-dynamic-tags-for-elementor' ),
			'user_email'   => esc_html__( 'Email', 'themofy-dynamic-tags-for-elementor' ),
			'user_url'     => esc_html__( 'Website', 'themofy-dynamic-tags-for-elementor' ),
		];
	}

	protected function register_controls() {
		$this->add_control(
			'key',
			[
				'label'   => esc_html__( 'Field', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'description',
				'options' => $this->get_fields(),
			]
		);
	}

	public function render() {
		$author_id = Utils::get_author_id();
		$key       = $this->get_settings( 'key' );

		if ( ! $author_id || ! array_key_exists( $key, $this->get_fields() ) ) {
			return;
		}

		echo wp_kses_post( get_the_author_meta( $key, $author_id ) );
	}
}
