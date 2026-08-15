<?php
/**
 * Plugin Name:       RestaurantMenuWP
 * Plugin URI:        https://restaurantmenuwp.com
 * Description:       A beautiful, customisable restaurant menu block for WordPress. Add menus anywhere with a Gutenberg block or [restaurant_menu] shortcode.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            RestaurantMenuWP
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       restaurantmenuwp
 */

defined( 'ABSPATH' ) || exit;

define( 'RMWP_VERSION',     '1.0.0' );
define( 'RMWP_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'RMWP_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );

/* ---------------------------------------------------------------
   Load core files
--------------------------------------------------------------- */
require_once RMWP_PLUGIN_DIR . 'includes/post-type.php';
require_once RMWP_PLUGIN_DIR . 'includes/shortcode.php';
require_once RMWP_PLUGIN_DIR . 'includes/block.php';
require_once RMWP_PLUGIN_DIR . 'includes/rest-api.php';

/* ---------------------------------------------------------------
   Activation / deactivation
--------------------------------------------------------------- */
register_activation_hook( __FILE__, 'rmwp_activate' );
function rmwp_activate(): void {
    rmwp_register_post_type();
    flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, function () {
    flush_rewrite_rules();
} );

/* ---------------------------------------------------------------
   Enqueue frontend assets
--------------------------------------------------------------- */
add_action( 'wp_enqueue_scripts', 'rmwp_enqueue_frontend' );
function rmwp_enqueue_frontend(): void {
    wp_enqueue_style(
        'rmwp-frontend',
        RMWP_PLUGIN_URL . 'assets/css/frontend.css',
        [],
        RMWP_VERSION
    );
    wp_enqueue_script(
        'rmwp-frontend',
        RMWP_PLUGIN_URL . 'assets/js/frontend.js',
        [],
        RMWP_VERSION,
        true
    );
}

/* ---------------------------------------------------------------
   Enqueue editor assets (block editor)
--------------------------------------------------------------- */
add_action( 'enqueue_block_editor_assets', 'rmwp_enqueue_editor' );
function rmwp_enqueue_editor(): void {
    wp_enqueue_style(
        'rmwp-editor',
        RMWP_PLUGIN_URL . 'assets/css/editor.css',
        [ 'wp-edit-blocks' ],
        RMWP_VERSION
    );
}
