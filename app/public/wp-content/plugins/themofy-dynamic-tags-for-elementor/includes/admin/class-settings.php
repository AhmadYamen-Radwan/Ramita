<?php
/**
 * Settings → Themofy Dynamic Tags page.
 *
 * @package ThemofyDynamicTags
 */

namespace ThemofyDynamicTags\Admin;

use ThemofyDynamicTags\Plugin;
use Elementor\Modules\DynamicTags\Module as TagsModule;

defined( 'ABSPATH' ) || exit;

/**
 * Lets site admins switch individual tags off.
 */
class Settings {

	const PAGE = 'themofy-dynamic-tags';

	/**
	 * @var Plugin
	 */
	private $plugin;

	/**
	 * @param Plugin $plugin Main plugin instance.
	 */
	public function __construct( Plugin $plugin ) {
		$this->plugin = $plugin;

		add_action( 'admin_menu', [ $this, 'add_page' ] );
		add_action( 'admin_init', [ $this, 'register_setting' ] );
		add_filter( 'plugin_action_links_' . plugin_basename( THEMOFY_DT_FILE ), [ $this, 'add_settings_link' ] );
	}

	public function add_page() {
		add_options_page(
			esc_html__( 'Themofy Dynamic Tags for Elementor', 'themofy-dynamic-tags-for-elementor' ),
			esc_html__( 'Themofy Dynamic Tags', 'themofy-dynamic-tags-for-elementor' ),
			'manage_options',
			self::PAGE,
			[ $this, 'render_page' ]
		);
	}

	public function register_setting() {
		register_setting(
			self::PAGE,
			Plugin::OPTION_DISABLED_TAGS,
			[
				'type'              => 'array',
				'default'           => [],
				'sanitize_callback' => [ $this, 'sanitize' ],
			]
		);
	}

	/**
	 * The form posts the tags left checked (enabled); the option stores the ones unchecked, so tags
	 * added in future versions start out enabled.
	 *
	 * @param mixed $input Submitted value.
	 *
	 * @return string[] Disabled tag names.
	 */
	public function sanitize( $input ) {
		$input = is_array( $input ) ? $input : [];

		// Saved programmatically as a plain list of disabled tag names.
		if ( empty( $input['submitted'] ) ) {
			return array_values( array_filter( array_map( 'sanitize_key', $input ) ) );
		}

		$enabled = isset( $input['enabled'] ) ? array_map( 'sanitize_key', (array) $input['enabled'] ) : [];

		return array_values( array_diff( array_keys( $this->plugin->get_tags() ), $enabled ) );
	}

	/**
	 * @param string[] $links Plugin row action links.
	 *
	 * @return string[]
	 */
	public function add_settings_link( $links ) {
		$url = admin_url( 'options-general.php?page=' . self::PAGE );

		array_unshift( $links, sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html__( 'Settings', 'themofy-dynamic-tags-for-elementor' ) ) );

		return $links;
	}

	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$disabled = Plugin::get_disabled_tags();
		$grouped  = [];

		foreach ( $this->plugin->get_tags() as $name => $tag ) {
			$grouped[ $tag->get_group() ][ $name ] = $tag;
		}

		$field = Plugin::OPTION_DISABLED_TAGS;
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<p>
				<?php esc_html_e( 'Checked tags appear when you click the dynamic tags icon next to a supported field in the Elementor editor. Uncheck any you do not need.', 'themofy-dynamic-tags-for-elementor' ); ?>
			</p>

			<?php if ( defined( 'ELEMENTOR_PRO_VERSION' ) ) : ?>
				<div class="notice notice-info inline">
					<p><?php esc_html_e( 'Elementor Pro is active, so its own dynamic tags are listed as well. You can uncheck any tags here that duplicate ones you already use from Pro.', 'themofy-dynamic-tags-for-elementor' ); ?></p>
				</div>
			<?php endif; ?>

			<form method="post" action="options.php">
				<?php settings_fields( self::PAGE ); ?>
				<input type="hidden" name="<?php echo esc_attr( $field ); ?>[submitted]" value="1">

				<?php foreach ( $this->plugin->get_groups() as $group => $group_title ) : ?>
					<?php
					if ( empty( $grouped[ $group ] ) ) {
						continue;
					}
					?>
					<h2><?php echo esc_html( $group_title ); ?></h2>
					<table class="widefat striped" style="max-width: 960px;">
						<thead>
							<tr>
								<td class="manage-column check-column">
									<input type="checkbox" aria-label="<?php esc_attr_e( 'Toggle all tags in this group', 'themofy-dynamic-tags-for-elementor' ); ?>">
								</td>
								<th scope="col"><?php esc_html_e( 'Tag', 'themofy-dynamic-tags-for-elementor' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Works in', 'themofy-dynamic-tags-for-elementor' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Name', 'themofy-dynamic-tags-for-elementor' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $grouped[ $group ] as $name => $tag ) : ?>
								<tr>
									<th scope="row" class="check-column">
										<input
											type="checkbox"
											id="<?php echo esc_attr( 'themofy-dt-toggle-' . $name ); ?>"
											name="<?php echo esc_attr( $field ); ?>[enabled][]"
											value="<?php echo esc_attr( $name ); ?>"
											<?php checked( ! in_array( $name, $disabled, true ) ); ?>
										>
									</th>
									<td>
										<label for="<?php echo esc_attr( 'themofy-dt-toggle-' . $name ); ?>"><strong><?php echo esc_html( $tag->get_title() ); ?></strong></label>
									</td>
									<td><?php echo esc_html( $this->get_categories_label( $tag->get_categories() ) ); ?></td>
									<td><code><?php echo esc_html( $name ); ?></code></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endforeach; ?>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Human-readable list of the field types a tag can be used in.
	 *
	 * @param string[] $categories Tag categories.
	 *
	 * @return string
	 */
	private function get_categories_label( array $categories ) {
		$labels = [
			TagsModule::TEXT_CATEGORY      => __( 'Text', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::URL_CATEGORY       => __( 'Links', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::IMAGE_CATEGORY     => __( 'Images', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::GALLERY_CATEGORY   => __( 'Galleries', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::NUMBER_CATEGORY    => __( 'Numbers', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::COLOR_CATEGORY     => __( 'Colors', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::POST_META_CATEGORY => __( 'Video, Audio & Map', 'themofy-dynamic-tags-for-elementor' ),
			TagsModule::MEDIA_CATEGORY     => __( 'Media', 'themofy-dynamic-tags-for-elementor' ),
		];

		$names = [];

		foreach ( $categories as $category ) {
			$names[] = $labels[ $category ] ?? $category;
		}

		return implode( ', ', $names );
	}
}
