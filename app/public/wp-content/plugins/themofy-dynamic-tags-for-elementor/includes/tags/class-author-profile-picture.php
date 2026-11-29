<?php
/**
 * Author Profile Picture tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Author_Profile_Picture extends Data_Tag {

	public function get_name() {
		return 'themofy-author-profile-picture';
	}

	public function get_title() {
		return esc_html__( 'Author Profile Picture', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_AUTHOR;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	public function get_value( array $options = [] ) {
		$author_id = Utils::get_author_id();

		return [
			'id'  => '',
			'url' => $author_id ? (string) get_avatar_url( $author_id, [ 'size' => 300 ] ) : '',
		];
	}
}
