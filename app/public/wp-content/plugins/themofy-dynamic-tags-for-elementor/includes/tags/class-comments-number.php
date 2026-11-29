<?php
/**
 * Comments Number tag.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use ThemofyDynamicTags\Utils;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Comments_Number extends Tag {

	public function get_name() {
		return 'themofy-comments-number';
	}

	public function get_title() {
		return esc_html__( 'Comments Number', 'themofy-dynamic-tags-for-elementor' );
	}

	public function get_group() {
		return Plugin::GROUP_COMMENTS;
	}

	public function get_categories() {
		return [ TagsModule::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control(
			'format_no_comments',
			[
				'label'   => esc_html__( 'No Comments', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'No Responses', 'themofy-dynamic-tags-for-elementor' ),
				'ai'      => [ 'active' => false ],
			]
		);

		$this->add_control(
			'format_one_comment',
			[
				'label'   => esc_html__( 'One Comment', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'One Response', 'themofy-dynamic-tags-for-elementor' ),
				'ai'      => [ 'active' => false ],
			]
		);

		$this->add_control(
			'format_many_comments',
			[
				'label'       => esc_html__( 'Many Comments', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				/* translators: Keep the {number} placeholder as is. */
				'default'     => __( '{number} Responses', 'themofy-dynamic-tags-for-elementor' ),
				'description' => esc_html__( '{number} is replaced with the comment count.', 'themofy-dynamic-tags-for-elementor' ),
				'ai'          => [ 'active' => false ],
			]
		);

		$this->add_control(
			'link',
			[
				'label'   => esc_html__( 'Link to Comments', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => '',
			]
		);
	}

	public function render() {
		if ( ! get_post() ) {
			return;
		}

		$count = (int) get_comments_number();

		if ( 0 === $count ) {
			$text = $this->get_settings( 'format_no_comments' );
		} elseif ( 1 === $count ) {
			$text = $this->get_settings( 'format_one_comment' );
		} else {
			$text = str_replace( '{number}', number_format_i18n( $count ), (string) $this->get_settings( 'format_many_comments' ) );
		}

		if ( Utils::is_on( $this->get_settings( 'link' ) ) ) {
			printf( '<a href="%s">%s</a>', esc_url( get_comments_link() ), esc_html( $text ) );
		} else {
			echo esc_html( $text );
		}
	}
}
