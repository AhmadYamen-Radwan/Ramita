<?php
/**
 * Contact URL tag: mailto, tel, WhatsApp, Telegram and similar links.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Tags;

use ThemofyDynamicTags\Plugin;
use Elementor\Controls_Manager;
use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

class Contact_URL extends Data_Tag {

	public function get_name() {
		return 'themofy-contact-url';
	}

	public function get_title() {
		return esc_html__( 'Contact URL', 'themofy-dynamic-tags-for-elementor' );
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

	public function get_panel_template_setting_key() {
		return 'link_type';
	}

	protected function register_controls() {
		$this->add_control(
			'link_type',
			[
				'label'   => esc_html__( 'Type', 'themofy-dynamic-tags-for-elementor' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'email',
				'options' => [
					'email'       => esc_html__( 'Email', 'themofy-dynamic-tags-for-elementor' ),
					'tel'         => esc_html__( 'Phone Call', 'themofy-dynamic-tags-for-elementor' ),
					'sms'         => esc_html__( 'SMS', 'themofy-dynamic-tags-for-elementor' ),
					'whatsapp'    => 'WhatsApp',
					'telegram'    => 'Telegram',
					'messenger'   => 'Messenger',
					'viber'       => 'Viber',
					'skype'       => 'Skype',
					'google_maps' => 'Google Maps',
					'waze'        => 'Waze',
				],
			]
		);

		$this->add_control(
			'email',
			[
				'label'     => esc_html__( 'Email', 'themofy-dynamic-tags-for-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '',
				'condition' => [ 'link_type' => 'email' ],
				'ai'        => [ 'active' => false ],
			]
		);

		$this->add_control(
			'email_subject',
			[
				'label'     => esc_html__( 'Subject', 'themofy-dynamic-tags-for-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '',
				'condition' => [ 'link_type' => 'email' ],
			]
		);

		$this->add_control(
			'phone',
			[
				'label'       => esc_html__( 'Phone Number', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => '+1 555 123 4567',
				'description' => esc_html__( 'Include the country code.', 'themofy-dynamic-tags-for-elementor' ),
				'condition'   => [ 'link_type' => [ 'tel', 'sms', 'whatsapp', 'viber' ] ],
				'ai'          => [ 'active' => false ],
			]
		);

		$this->add_control(
			'username',
			[
				'label'     => esc_html__( 'Username', 'themofy-dynamic-tags-for-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '',
				'condition' => [ 'link_type' => [ 'telegram', 'messenger', 'skype' ] ],
				'ai'        => [ 'active' => false ],
			]
		);

		$this->add_control(
			'skype_action',
			[
				'label'     => esc_html__( 'Action', 'themofy-dynamic-tags-for-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'chat',
				'options'   => [
					'chat' => esc_html__( 'Chat', 'themofy-dynamic-tags-for-elementor' ),
					'call' => esc_html__( 'Call', 'themofy-dynamic-tags-for-elementor' ),
				],
				'condition' => [ 'link_type' => 'skype' ],
			]
		);

		$this->add_control(
			'location',
			[
				'label'       => esc_html__( 'Address or Coordinates', 'themofy-dynamic-tags-for-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => '1600 Amphitheatre Parkway, Mountain View',
				'condition'   => [ 'link_type' => [ 'google_maps', 'waze' ] ],
				'ai'          => [ 'active' => false ],
			]
		);

		$this->add_control(
			'message',
			[
				'label'     => esc_html__( 'Message', 'themofy-dynamic-tags-for-elementor' ),
				'type'      => Controls_Manager::TEXTAREA,
				'default'   => '',
				'condition' => [ 'link_type' => [ 'email', 'sms', 'whatsapp' ] ],
			]
		);
	}

	public function get_value( array $options = [] ) {
		$settings = $this->get_settings();
		$phone    = preg_replace( '/[^\d+]/', '', (string) $settings['phone'] );
		$digits   = preg_replace( '/\D/', '', (string) $settings['phone'] );
		$username = ltrim( trim( (string) $settings['username'] ), '@' );
		$message  = trim( (string) $settings['message'] );

		switch ( $settings['link_type'] ) {
			case 'email':
				$email = sanitize_email( $settings['email'] );

				if ( ! $email ) {
					return '';
				}

				$query = array_filter(
					[
						'subject' => trim( (string) $settings['email_subject'] ),
						'body'    => $message,
					],
					'strlen'
				);

				return 'mailto:' . $email . ( $query ? '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) : '' );

			case 'tel':
				return $phone ? 'tel:' . $phone : '';

			case 'sms':
				return $phone ? 'sms:' . $phone . ( '' !== $message ? '?body=' . rawurlencode( $message ) : '' ) : '';

			case 'whatsapp':
				return $digits ? 'https://wa.me/' . $digits . ( '' !== $message ? '?text=' . rawurlencode( $message ) : '' ) : '';

			case 'viber':
				return $digits ? 'viber://chat?number=' . rawurlencode( '+' . $digits ) : '';

			case 'telegram':
				return $username ? 'https://t.me/' . rawurlencode( $username ) : '';

			case 'messenger':
				return $username ? 'https://m.me/' . rawurlencode( $username ) : '';

			case 'skype':
				// Skype IDs may contain colons and dots (e.g. "live:.cid.123"), which must stay unencoded.
				$username = preg_replace( '/[^\w.:\-]/', '', $username );
				return $username ? 'skype:' . $username . '?' . ( 'call' === $settings['skype_action'] ? 'call' : 'chat' ) : '';

			case 'google_maps':
				$location = trim( (string) $settings['location'] );
				return $location ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $location ) : '';

			case 'waze':
				$location = trim( (string) $settings['location'] );
				return $location ? 'https://waze.com/ul?q=' . rawurlencode( $location ) . '&navigate=yes' : '';
		}

		return '';
	}
}
