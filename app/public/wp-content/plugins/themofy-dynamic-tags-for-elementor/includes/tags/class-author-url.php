<?php
/**
 * Author URL tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Author_URL extends Data_Tag {

	public function get_name() {
		return 'themofy-author-url';
	}

	public function get_title() {
		return esc_html__( 'Author URL', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_AUTHOR;
	}

	public function get_categories() {
		return [ TagsModule::URL_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'archive',
				'options' => [
					'archive' => esc_html__( 'Author Archive', 'themofy-dynamic-tags-for-elementor' ),
					'website' => esc_html__( 'Author Website', 'themofy-dynamic-tags-for-elementor' ),
				],
			]
		);
	}

	public function get_value( array $options = [] ) {
		$author_id = Utils::get_author_id();

		if ( ! $author_id ) {
			return '';
		}

		return 'website' === $this->get_settings( 'url' )
			? get_the_author_meta( 'user_url', $author_id )
			: get_author_posts_url( $author_id );
	}
}
