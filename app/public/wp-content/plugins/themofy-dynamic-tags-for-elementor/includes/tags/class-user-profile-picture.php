<?php
/**
 * User Profile Picture tag: avatar of the logged-in visitor.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class User_Profile_Picture extends Data_Tag {

	public function get_name() {
		return 'themofy-user-profile-picture';
	}

	public function get_title() {
		return esc_html__( 'User Profile Picture', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_USER;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	public function get_value( array $options = [] ) {
		return [
			'id'  => '',
			'url' => is_user_logged_in() ? (string) get_avatar_url( get_current_user_id(), [ 'size' => 300 ] ) : '',
		];
	}
}
