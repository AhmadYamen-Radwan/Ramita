<?php
/**
 * Custom Field Gallery tag: images stored in a custom field as a list of attachment IDs (e.g. an ACF gallery).
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Custom_Field_Gallery extends Data_Tag {
	use Concerns\Meta_Source;

	public function get_name() {
		return 'themofy-custom-field-gallery';
	}

	public function get_title() {
		return esc_html__( 'Custom Field Gallery', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_CUSTOM_FIELDS;
	}

	public function get_categories() {
		return [ TagsModule::GALLERY_CATEGORY ];
	}

	protected function register_controls() {
		$this->register_meta_source_controls();
	}

	public function get_value( array $options = [] ) {
		$value = $this->get_meta_value();

		// Accept "12,34,56" as well as arrays of IDs or image arrays.
		$items  = is_array( $value ) ? $value : explode( ',', (string) $value );
		$images = [];

		foreach ( $items as $item ) {
			$image = Utils::normalize_image( is_string( $item ) ? trim( $item ) : $item );

			if ( ! empty( $image['id'] ) ) {
				$images[] = [
					'id'  => $image['id'],
					'url' => $image['url'],
				];
			}
		}

		return $images;
	}
}
