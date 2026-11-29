<?php
/**
 * Custom Field tag: any post, term, user or ACF options value as text, URL, number or color.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Custom_Field extends Tag {
	use Concerns\Meta_Source;

	public function get_name() {
		return 'themofy-custom-field';
	}

	public function get_title() {
		return esc_html__( 'Custom Field', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_CUSTOM_FIELDS;
	}

	public function get_categories() {
		return [
			TagsModule::TEXT_CATEGORY,
			TagsModule::URL_CATEGORY,
			TagsModule::NUMBER_CATEGORY,
			TagsModule::COLOR_CATEGORY,
			TagsModule::POST_META_CATEGORY,
		];
	}

	protected function register_controls() {
		$this->register_meta_source_controls();
	}

	public function render() {
		echo wp_kses_post( Utils::stringify( $this->get_meta_value() ) );
	}
}
