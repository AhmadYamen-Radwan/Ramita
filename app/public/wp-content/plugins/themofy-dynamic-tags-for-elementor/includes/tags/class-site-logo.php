<?php
/**
 * Site Logo tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Site_Logo extends Data_Tag {
	use Concerns\Image_Fallback;

	public function get_name() {
		return 'themofy-site-logo';
	}

	public function get_title() {
		return esc_html__( 'Site Logo', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_SITE;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_fallback_control();
	}

	public function get_value( array $options = [] ) {
		// Set under Appearance → Customize → Site Identity, or Elementor → Site Settings → Site Identity.
		$image = Utils::get_image_data( get_theme_mod( 'custom_logo' ) );

		return $image ? $image : $this->get_fallback_image();
	}
}
