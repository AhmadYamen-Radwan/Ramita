<?php
/**
 * Internal URL tag: link to a post, term, author or media file by ID, so links survive slug changes.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Internal_URL extends Data_Tag {

	public function get_name() {
		return 'themofy-internal-url';
	}

	public function get_title() {
		return esc_html__( 'Internal URL', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_LINKS;
	}

	public function get_categories() {
		return [ TagsModule::URL_CATEGORY ];
	}

	public function is_settings_required() {
		return true;
	}

	protected function register_controls() {
		$this->add_control(
			'type',
			[
				'label'   => esc_html__( 'Link To', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'post',
				'options' => [
					'post'       => esc_html__( 'Post / Page', 'themofy-dynamic-tags-for-elementor' ),
					'term'       => esc_html__( 'Category / Tag / Term', 'themofy-dynamic-tags-for-elementor' ),
					'author'     => esc_html__( 'Author Archive', 'themofy-dynamic-tags-for-elementor' ),
					'attachment' => esc_html__( 'Media File', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);

		$this->add_control(
			'object_id',
			[
				'label'       => esc_html__( 'ID', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'description' => esc_html__( 'Shown in the admin URL when editing the item, e.g. post.php?post=42.', 'themofy-dynamic-tags-for-elementor' ),
			]
		);
	}

	public function get_value( array $options = [] ) {
		$id = absint( $this->get_settings( 'object_id' ) );

		if ( ! $id ) {
			return '';
		}

		switch ( $this->get_settings( 'type' ) ) {
			case 'term':
				$url = get_term_link( $id );
				break;
			case 'author':
				$url = get_userdata( $id ) ? get_author_posts_url( $id ) : '';
				break;
			case 'attachment':
				$url = wp_get_attachment_url( $id );
				break;
			default:
				$url = get_permalink( $id );
		}

		return is_string( $url ) ? $url : '';
	}
}
