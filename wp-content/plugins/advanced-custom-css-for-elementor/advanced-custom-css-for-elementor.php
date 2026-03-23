<?php
/**
 * Plugin Name:             Advanced Custom CSS for Elementor
 * Description:             Adds a custom CSS field to Elementor's Advanced settings for each widget.
 * Version:                 1.0
 * Requires at least:       6.3
 * Requires PHP:            7.4
 * Requires Plugins:        elementor
 * Author:                  Agreem Technologies
 * Author URI:              https://agreemtech.com/
 * License:                 GPLv2 or later
 * License URI:             https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:             advanced-custom-css-for-elementor
 * Elementor tested up to:  3.30.2
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

define( 'ACCE_VERSION', '1.0.0' );
define( 'ACCE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ACCE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once ACCE_PLUGIN_DIR. 'includes/class-acce-plugin.php';

add_action( 'plugins_loaded', function () {
    // Check if Elementor is active and fully loaded
    if ( defined( 'ELEMENTOR_VERSION' ) && did_action( 'elementor/loaded' ) ) {
        // Initialize the custom plugin only if Elementor is ready
        new ACCE_Plugin();
    } else {
        // Display an admin notice if Elementor is not active
        if ( current_user_can( 'activate_plugins' ) ) {
            add_action( 'admin_notices', function () {
                printf(
                    '<div class="notice notice-error is-dismissible"><p><strong>%s:</strong> %s</p></div>',
                    esc_html__( 'Advanced Custom CSS for Elementor Plugin', 'advanced-custom-css-for-elementor' ),
                    esc_html__( 'This plugin requires "Elementor" to be installed and activated.', 'advanced-custom-css-for-elementor' )
                );
            } );
        }
    }

    // === Detect known conflicting plugins ===
    $conflicting_plugins = [
        'custom-css-for-elementor/custom-css-for-elementor.php' => 'Custom CSS for Elementor',
    ];

    include_once ABSPATH . 'wp-admin/includes/plugin.php';

    foreach ( $conflicting_plugins as $plugin_path => $plugin_name ) {
        if ( is_plugin_active( $plugin_path ) && current_user_can( 'activate_plugins' ) ) {
            add_action( 'admin_notices', function () use ( $plugin_name ) {
                printf(
                    '<div class="notice notice-warning"><p><strong>%s:</strong> %s</p></div>',
                    esc_html__( 'Advanced Custom CSS for Elementor Plugin', 'advanced-custom-css-for-elementor' ),
                    esc_html( "'$plugin_name' may conflict with this Plugin. Some features might not work as expected." )
                );
            } );
        }
    }
} );