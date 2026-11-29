<?php
/**
 * Featured Image tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Featured_Image extends Data_Tag {
	use Concerns\Image_Fallback;

	public function get_name() {
		return 'themofy-featured-image';
	}

	public function get_title() {
		return esc_html__( 'Featured Image', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_fallback_control();
	}

	public function get_value( array $options = [] ) {
		$image = Utils::get_image_data( get_post_thumbnail_id() );

		return $image ? $image : $this->get_fallback_image();
	}
}
