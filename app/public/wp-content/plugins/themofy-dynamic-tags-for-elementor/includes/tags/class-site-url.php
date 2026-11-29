<?php
/**
 * Site URL tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Site_URL extends Data_Tag {

	public function get_name() {
		return 'themofy-site-url';
	}

	public function get_title() {
		return esc_html__( 'Site URL', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_SITE;
	}

	public function get_categories() {
		return [ TagsModule::URL_CATEGORY ];
	}

	public function get_value( array $options = [] ) {
		return home_url( '/' );
	}
}
