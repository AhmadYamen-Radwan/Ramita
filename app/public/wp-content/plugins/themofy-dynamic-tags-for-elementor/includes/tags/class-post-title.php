<?php
/**
 * Post Title tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Post_Title extends Tag {

	public function get_name() {
		return 'themofy-post-title';
	}

	public function get_title() {
		return esc_html__( 'Post Title', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function render() {
		echo wp_kses_post( get_the_title() );
	}
}
