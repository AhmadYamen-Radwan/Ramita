<?php
/**
 * Post Gallery tag: the images attached to (uploaded to) the current post.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Post_Gallery extends Data_Tag {

	public function get_name() {
		return 'themofy-post-gallery';
	}

	public function get_title() {
		return esc_html__( 'Post Attached Images', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::GALLERY_CATEGORY ];
	}

	public function get_value( array $options = [] ) {
		$post_id = get_the_ID();

		if ( ! $post_id ) {
			return [];
		}

		$images = [];

		foreach ( get_attached_media( 'image', $post_id ) as $attachment ) {
			$images[] = [
				'id'  => $attachment->ID,
				'url' => wp_get_attachment_url( $attachment->ID ),
			];
		}

		return $images;
	}
}
