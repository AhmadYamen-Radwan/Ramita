<?php
/**
 * Post ID tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Post_ID extends Tag {

	public function get_name() {
		return 'themofy-post-id';
	}

	public function get_title() {
		return esc_html__( 'Post ID', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY, TagsModule::NUMBER_CATEGORY ];
	}

	public function render() {
		$post_id = get_the_ID();

		if ( $post_id ) {
			echo (int) $post_id;
		}
	}
}
