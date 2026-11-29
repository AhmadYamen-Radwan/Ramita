<?php
/**
 * Featured Image Data tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Featured_Image_Data extends Tag {

	public function get_name() {
		return 'themofy-featured-image-data';
	}

	public function get_title() {
		return esc_html__( 'Featured Image Data', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_POST;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY, TagsModule::URL_CATEGORY ];
	}

	public function get_panel_template_setting_key() {
		return 'attachment_data';
	}

	protected function register_controls() {
		$this->add_control(
			'attachment_data',
			[
				'label'   => esc_html__( 'Data', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'title',
				'options' => [
					'title'       => esc_html__( 'Title', 'themofy-dynamic-tags-for-elementor' ),
					'alt'         => esc_html__( 'Alt Text', 'themofy-dynamic-tags-for-elementor' ),
					'caption'     => esc_html__( 'Caption', 'themofy-dynamic-tags-for-elementor' ),
					'description' => esc_html__( 'Description', 'themofy-dynamic-tags-for-elementor' ),
					'src'         => esc_html__( 'File URL', 'themofy-dynamic-tags-for-elementor' ),
					'href'        => esc_html__( 'Attachment Page URL', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function render() {
		$attachment_id = get_post_thumbnail_id();

		if ( ! $attachment_id ) {
			return;
		}

		switch ( $this->get_settings( 'attachment_data' ) ) {
			case 'alt':
				$value = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
				break;
			case 'caption':
				$value = wp_get_attachment_caption( $attachment_id );
				break;
			case 'description':
				$value = get_post_field( 'post_content', $attachment_id );
				break;
			case 'src':
				$value = wp_get_attachment_url( $attachment_id );
				break;
			case 'href':
				$value = get_permalink( $attachment_id );
				break;
			default:
				$value = get_the_title( $attachment_id );
		}

		echo wp_kses_post( (string) $value );
	}
}
