<?php
/**
 * Removes plugin data when the plugin is deleted.
 *
 * @package ThemofyDynamicTags
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'themofy_dt_disabled_tags' );
