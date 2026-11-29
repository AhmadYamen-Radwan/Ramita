<?php
/**
 * Author Name tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Author_Name extends Tag {

	public function get_name() {
		return 'themofy-author-name';
	}

	public function get_title() {
		return esc_html__( 'Author Name', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_AUTHOR;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	public function render() {
		$author_id = Utils::get_author_id();

		if ( $author_id ) {
			echo wp_kses_post( get_the_author_meta( 'display_name', $author_id ) );
		}
	}
}
