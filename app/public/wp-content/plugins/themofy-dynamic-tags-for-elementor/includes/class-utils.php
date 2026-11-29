<?php
/**
 * Shared helpers for tags.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags;

defined( 'ABSPATH' ) || exit;

/**
 * Context lookups and value normalisation used by several tags.
 */
class Utils {

	/**
	 * Whether a switcher control is on. Classic controls store 'yes'; Elementor 4 atomic controls store true.
	 *
	 * @param mixed $value Switcher value.
	 *
	 * @return bool
	 */
	public static function is_on( $value ) {
		return 'yes' === $value || true === $value || 1 === $value || '1' === $value;
	}

	/**
	 * Title of whatever is being viewed: the post, archive, search results, etc.
	 *
	 * @param bool $include_context Keep prefixes such as "Category:" and "Search Results for:".
	 *
	 * @return string
	 */
	public static function get_page_title( $include_context = false ) {
		if ( is_search() ) {
			$query = get_search_query();

			/* translators: %s: Search query. */
			return $include_context ? sprintf( __( 'Search Results for: %s', 'themofy-dynamic-tags-for-elementor' ), $query ) : $query;
		}

		if ( is_404() ) {
			return __( 'Page Not Found', 'themofy-dynamic-tags-for-elementor' );
		}

		if ( is_home() ) {
			return is_front_page() ? get_bloginfo( 'name' ) : single_post_title( '', false );
		}

		if ( is_archive() ) {
			return self::get_archive_title( $include_context );
		}

		// Singular pages, plus the editor preview where no main query is set up.
		return get_the_title();
	}

	/**
	 * @param bool $include_context Keep the "Category:" style prefix.
	 *
	 * @return string
	 */
	public static function get_archive_title( $include_context = true ) {
		$remove_prefix = static function () {
			return '';
		};

		if ( ! $include_context ) {
			add_filter( 'get_the_archive_title_prefix', $remove_prefix, 99 );
		}

		$title = get_the_archive_title();

		if ( ! $include_context ) {
			remove_filter( 'get_the_archive_title_prefix', $remove_prefix, 99 );
		}

		return $title;
	}

	/**
	 * URL of the archive being viewed.
	 *
	 * @return string
	 */
	public static function get_archive_url() {
		$url = '';

		if ( is_category() || is_tag() || is_tax() ) {
			$url = get_term_link( get_queried_object() );
		} elseif ( is_author() ) {
			$url = get_author_posts_url( get_queried_object_id() );
		} elseif ( is_day() ) {
			$url = get_day_link( get_query_var( 'year' ), get_query_var( 'monthnum' ), get_query_var( 'day' ) );
		} elseif ( is_month() ) {
			$url = get_month_link( get_query_var( 'year' ), get_query_var( 'monthnum' ) );
		} elseif ( is_year() ) {
			$url = get_year_link( get_query_var( 'year' ) );
		} elseif ( is_post_type_archive() ) {
			$post_type = get_query_var( 'post_type' );
			$url       = get_post_type_archive_link( is_array( $post_type ) ? reset( $post_type ) : $post_type );
		} elseif ( is_home() ) {
			$posts_page = (int) get_option( 'page_for_posts' );
			$url        = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
		}

		return is_string( $url ) ? $url : '';
	}

	/**
	 * Author of the current post, or the user whose author archive is being viewed.
	 *
	 * @return int
	 */
	public static function get_author_id() {
		if ( is_author() ) {
			return (int) get_queried_object_id();
		}

		$post = get_post();

		return $post ? (int) $post->post_author : 0;
	}

	/**
	 * URL of the page being viewed.
	 *
	 * @return string
	 */
	public static function get_current_url() {
		// Tags rendered over AJAX (the editor) only know the post being edited.
		if ( wp_doing_ajax() || empty( $_SERVER['HTTP_HOST'] ) || empty( $_SERVER['REQUEST_URI'] ) ) {
			$permalink = get_permalink();

			return $permalink ? $permalink : home_url( '/' );
		}

		$host = sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) );
		$path = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );

		return esc_url_raw( ( is_ssl() ? 'https://' : 'http://' ) . $host . $path );
	}

	/**
	 * Image value in the shape Elementor's image controls expect.
	 *
	 * @param int    $attachment_id Attachment ID.
	 * @param string $size          Image size.
	 *
	 * @return array{id: int, url: string, alt: string}|array{}
	 */
	public static function get_image_data( $attachment_id, $size = 'full' ) {
		$attachment_id = absint( $attachment_id );
		$src           = $attachment_id ? wp_get_attachment_image_src( $attachment_id, $size ) : false;

		if ( ! $src ) {
			return [];
		}

		return [
			'id'  => $attachment_id,
			'url' => $src[0],
			'alt' => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ),
		];
	}

	/**
	 * Turns anything that points at an image into an Elementor image value.
	 *
	 * Accepts an attachment ID, an image URL, a classic media control value (`id`/`url`),
	 * an Elementor 4 image value (`src`) or an ACF image array (`ID`/`url`).
	 *
	 * @param mixed $value Raw value.
	 *
	 * @return array Empty when nothing usable was found.
	 */
	public static function normalize_image( $value ) {
		if ( is_numeric( $value ) ) {
			return self::get_image_data( $value );
		}

		if ( is_string( $value ) ) {
			$value = trim( $value );

			// Only absolute or root-relative URLs; plain text in the field means "no image".
			if ( ! preg_match( '#^(https?://|/)#i', $value ) ) {
				return [];
			}

			$url   = esc_url_raw( $value );
			$image = self::get_image_data( attachment_url_to_postid( $url ) );

			return $image ? $image : [
				'id'  => '',
				'url' => $url,
			];
		}

		if ( ! is_array( $value ) ) {
			return [];
		}

		// Elementor merges the media control defaults (empty `id`/`url`) into the value, so empty keys are skipped.
		$src = $value['src'] ?? null;
		$ids = [ $value['id'] ?? 0, $value['ID'] ?? 0, is_array( $src ) ? ( $src['id'] ?? 0 ) : 0 ];

		foreach ( array_filter( $ids ) as $id ) {
			$image = self::get_image_data( $id );

			if ( $image ) {
				return $image;
			}
		}

		$urls = [ $value['url'] ?? '', is_array( $src ) ? ( $src['url'] ?? '' ) : $src ];

		foreach ( $urls as $url ) {
			$image = is_string( $url ) ? self::normalize_image( $url ) : [];

			if ( $image ) {
				return $image;
			}
		}

		return [];
	}

	/**
	 * Where custom field tags can read from.
	 *
	 * @return array<string, string>
	 */
	public static function get_meta_sources() {
		return [
			'post'   => esc_html__( 'Current Post', 'themofy-dynamic-tags-for-elementor' ),
			'term'   => esc_html__( 'Current Term (archive pages)', 'themofy-dynamic-tags-for-elementor' ),
			'author' => esc_html__( 'Post Author', 'themofy-dynamic-tags-for-elementor' ),
			'user'   => esc_html__( 'Logged-in User', 'themofy-dynamic-tags-for-elementor' ),
			'option' => esc_html__( 'ACF Options Page', 'themofy-dynamic-tags-for-elementor' ),
		];
	}

	/**
	 * Reads a custom field from the chosen source.
	 *
	 * @param string $source One of the keys of get_meta_sources().
	 * @param string $key    Meta key (for ACF, the field name).
	 *
	 * @return mixed Empty string when there is no value.
	 */
	public static function get_meta_value( $source, $key ) {
		$key = trim( (string) $key );

		if ( '' === $key || self::is_sensitive_meta_key( $key ) ) {
			return '';
		}

		switch ( $source ) {
			case 'term':
				$term = get_queried_object();
				return $term instanceof \WP_Term ? get_term_meta( $term->term_id, $key, true ) : '';

			case 'author':
				$author_id = self::get_author_id();
				return $author_id ? get_user_meta( $author_id, $key, true ) : '';

			case 'user':
				return is_user_logged_in() ? get_user_meta( get_current_user_id(), $key, true ) : '';

			case 'option':
				// ACF stores options-page fields as `options_{field_name}`. Arbitrary options are deliberately not readable.
				return get_option( 'options_' . $key, '' );

			default:
				$post_id = get_the_ID();
				return $post_id ? get_post_meta( $post_id, $key, true ) : '';
		}
	}

	/**
	 * Meta keys that must never be printed on a page (passwords, tokens, capabilities…).
	 *
	 * @param string $key Meta key.
	 *
	 * @return bool
	 */
	public static function is_sensitive_meta_key( $key ) {
		$is_sensitive = (bool) preg_match(
			'/pass(word|wd)?|pwd|token|secret|api_?key|private_?key|session|capabilities|user_level|activation_key/i',
			$key
		);

		/**
		 * Filters whether a meta key is blocked from being output by the custom field tags.
		 *
		 * @param bool   $is_sensitive Whether the key is blocked.
		 * @param string $key          Meta key.
		 */
		return (bool) apply_filters( 'themofy_dt_is_sensitive_meta_key', $is_sensitive, $key );
	}

	/**
	 * Allowed HTML for WooCommerce prices, which wrap amounts in `<bdi>` (not allowed by wp_kses_post()).
	 *
	 * Use as `wp_kses( $price_html, Utils::price_allowed_html() )`.
	 *
	 * @return array
	 */
	public static function price_allowed_html() {
		return array_merge( wp_kses_allowed_html( 'post' ), [ 'bdi' => [] ] );
	}

	/**
	 * Flattens a meta value into printable text. Arrays (checkboxes, multi-selects) are joined.
	 *
	 * @param mixed  $value     Raw value.
	 * @param string $separator Separator for array items.
	 *
	 * @return string
	 */
	public static function stringify( $value, $separator = ', ' ) {
		if ( is_array( $value ) ) {
			$items = array_filter(
				array_map(
					static function ( $item ) use ( $separator ) {
						return self::stringify( $item, $separator );
					},
					$value
				),
				'strlen'
			);

			return implode( $separator, $items );
		}

		return is_scalar( $value ) ? (string) $value : '';
	}
}
