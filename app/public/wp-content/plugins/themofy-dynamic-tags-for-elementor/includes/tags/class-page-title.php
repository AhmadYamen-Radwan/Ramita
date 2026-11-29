<?php
/**
 * Page Title tag: the title of whatever is being viewed (post, archive, search…).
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

class Page_Title extends Tag {

	public function get_name() {
		return 'themofy-page-title';
	}

	public function get_title() {
		return esc_html__( 'Page Title', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_SITE;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'include_context',
			[
				'label'       => esc_html__( 'Include Context', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => '',
				'description' => esc_html__( 'Prefixes such as "Category:" or "Search Results for:".', 'themofy-dynamic-tags-for-elementor' ),
			]
		);
	}

	public function render() {
		echo wp_kses_post( Utils::get_page_title( Utils::is_on( $this->get_settings( 'include_context' ) ) ) );
	}
}
