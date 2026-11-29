<?php
/**
 * Custom Field Image tag: an image stored in a custom field as an attachment ID, URL or ACF image array.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Custom_Field_Image extends Data_Tag {
	use Concerns\Meta_Source;
	use Concerns\Image_Fallback;

	public function get_name() {
		return 'themofy-custom-field-image';
	}

	public function get_title() {
		return esc_html__( 'Custom Field Image', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_CUSTOM_FIELDS;
	}

	public function get_categories() {
		return [ TagsModule::IMAGE_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_meta_source_controls();
		$this->register_fallback_control();
	}

	public function get_value( array $options = [] ) {
		$image = Utils::normalize_image( $this->get_meta_value() );

		return $image ? $image : $this->get_fallback_image();
	}
}
