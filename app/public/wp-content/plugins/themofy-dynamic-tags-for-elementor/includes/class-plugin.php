<?php
/**
 * Main plugin class.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags;

use Elementor\Core\DynamicTags\Base_Tag;
use Elementor\Core\DynamicTags\Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the tag groups and tags with Elementor.
 */
final class Plugin {

	const GROUP_POST          = 'themofy-post';
	const GROUP_ARCHIVE       = 'themofy-archive';
	const GROUP_SITE          = 'themofy-site';
	const GROUP_AUTHOR        = 'themofy-author';
	const GROUP_USER          = 'themofy-user';
	const GROUP_COMMENTS      = 'themofy-comments';
	const GROUP_CUSTOM_FIELDS = 'themofy-custom-fields';
	const GROUP_LINKS         = 'themofy-links';
	const GROUP_WOOCOMMERCE   = 'themofy-woocommerce';

	/**
	 * Option holding the names of tags switched off on the settings page.
	 */
	const OPTION_DISABLED_TAGS = 'themofy_dt_disabled_tags';

	/**
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Tag instances keyed by tag name.
	 *
	 * @var Base_Tag[]|null
	 */
	private $tags = null;

	/**
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'elementor/dynamic_tags/register', [ $this, 'register_tags' ] );

		if ( self::is_woocommerce_active() ) {
			add_filter( 'woocommerce_add_to_cart_fragments', [ Tags\Cart_Info::class, 'add_fragments' ] );
		}

		if ( is_admin() ) {
			new Admin\Settings( $this );
		}
	}

	/**
	 * @return bool
	 */
	public static function is_woocommerce_active() {
		return class_exists( 'WooCommerce' );
	}

	/**
	 * Tag groups, in the order they appear in the editor.
	 *
	 * @return array<string, string> Group name => title.
	 */
	public function get_groups() {
		$groups = [
			self::GROUP_POST          => esc_html__( 'Post', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_ARCHIVE       => esc_html__( 'Archive', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_SITE          => esc_html__( 'Site', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_AUTHOR        => esc_html__( 'Author', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_USER          => esc_html__( 'User', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_COMMENTS      => esc_html__( 'Comments', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_CUSTOM_FIELDS => esc_html__( 'Custom Fields', 'themofy-dynamic-tags-for-elementor' ),
			self::GROUP_LINKS         => esc_html__( 'Links', 'themofy-dynamic-tags-for-elementor' ),
		];

		if ( self::is_woocommerce_active() ) {
			$groups[ self::GROUP_WOOCOMMERCE ] = esc_html__( 'WooCommerce', 'themofy-dynamic-tags-for-elementor' );
		}

		return $groups;
	}

	/**
	 * Every tag class the plugin provides.
	 *
	 * @return string[]
	 */
	public function get_tag_classes() {
		$classes = [
			// Post.
			Tags\Post_Title::class,
			Tags\Post_Excerpt::class,
			Tags\Post_URL::class,
			Tags\Post_ID::class,
			Tags\Post_Date::class,
			Tags\Post_Time::class,
			Tags\Post_Terms::class,
			Tags\Reading_Time::class,
			Tags\Featured_Image::class,
			Tags\Featured_Image_Data::class,
			Tags\Post_Gallery::class,
			// Archive.
			Tags\Archive_Title::class,
			Tags\Archive_Description::class,
			Tags\Archive_URL::class,
			// Site.
			Tags\Site_Title::class,
			Tags\Site_Tagline::class,
			Tags\Site_URL::class,
			Tags\Site_Logo::class,
			Tags\Page_Title::class,
			Tags\Current_Date_Time::class,
			Tags\Request_Parameter::class,
			Tags\Shortcode::class,
			// Author.
			Tags\Author_Name::class,
			Tags\Author_Info::class,
			Tags\Author_URL::class,
			Tags\Author_Profile_Picture::class,
			// User.
			Tags\User_Info::class,
			Tags\User_Profile_Picture::class,
			// Comments.
			Tags\Comments_Number::class,
			Tags\Comments_URL::class,
			// Custom fields.
			Tags\Custom_Field::class,
			Tags\Custom_Field_Image::class,
			Tags\Custom_Field_Gallery::class,
			// Links.
			Tags\Contact_URL::class,
			Tags\Internal_URL::class,
			Tags\Login_URL::class,
		];

		if ( self::is_woocommerce_active() ) {
			array_push(
				$classes,
				Tags\Product_Title::class,
				Tags\Product_Price::class,
				Tags\Product_Sale::class,
				Tags\Product_Short_Description::class,
				Tags\Product_SKU::class,
				Tags\Product_Stock::class,
				Tags\Product_Rating::class,
				Tags\Product_Attribute::class,
				Tags\Product_Data::class,
				Tags\Product_Image::class,
				Tags\Product_Gallery::class,
				Tags\Product_Category_Image::class,
				Tags\Add_To_Cart_URL::class,
				Tags\Store_Page_URL::class,
				Tags\Cart_Info::class
			);
		}

		/**
		 * Filters the tag classes registered by the plugin.
		 *
		 * Add your own class (extending an Elementor tag class) to register it alongside the built-in tags
		 * and have it listed on the settings page.
		 *
		 * @param string[] $classes Fully qualified class names.
		 */
		return apply_filters( 'themofy_dt_tag_classes', $classes );
	}

	/**
	 * All tag instances, whether enabled or not.
	 *
	 * @return Base_Tag[] Keyed by tag name.
	 */
	public function get_tags() {
		if ( null === $this->tags ) {
			$this->tags = [];

			foreach ( $this->get_tag_classes() as $class ) {
				if ( ! class_exists( $class ) || ! is_subclass_of( $class, Base_Tag::class ) ) {
					continue;
				}

				$tag = new $class();

				$this->tags[ $tag->get_name() ] = $tag;
			}
		}

		return $this->tags;
	}

	/**
	 * Names of the tags switched off on the settings page.
	 *
	 * @return string[]
	 */
	public static function get_disabled_tags() {
		$disabled = get_option( self::OPTION_DISABLED_TAGS, [] );

		return is_array( $disabled ) ? $disabled : [];
	}

	/**
	 * @param Manager $manager Elementor dynamic tags manager.
	 */
	public function register_tags( $manager ) {
		foreach ( $this->get_groups() as $name => $title ) {
			$manager->register_group( $name, [ 'title' => $title ] );
		}

		$disabled = self::get_disabled_tags();

		foreach ( $this->get_tags() as $name => $tag ) {
			if ( ! in_array( $name, $disabled, true ) ) {
				$manager->register( $tag );
			}
		}
	}
}
