<?php
/**
 * Plugin Name: Custom Swiper Slider for Elementor
 * Requires Plugins: elementor
 * Description: Create responsive, template-based Swiper sliders inside Elementor. Includes navigation, pagination, grid, and autoplay.
 * Version: 1.0.1
 * Author: Mykola Psuk
 * Author URI: https://buymeacoffee.com/mykolapsuk
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: psukcssfe-custom-swiper-slider-for-elementor
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'PSUKCSSFE_VERSION',     '1.0.0' );
define( 'PSUKCSSFE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'PSUKCSSFE_PLUGIN_URL',  plugin_dir_url( __FILE__ )  );



/** Віджет */
add_action( 'elementor/widgets/register', function( $widgets_manager ) {
	require_once PSUKCSSFE_PLUGIN_PATH . 'widgets/psukcssfe-custom-swiper-slider-for-elementor.php';
	$widgets_manager->register( new \Psukcssfe_Elementor_Custom_Swiper_Slider() );
} );

/** Адмін-нотіс, якщо Elementor не активний (приємний бонус для .org) */
add_action( 'admin_init', function(){
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', function(){
			echo '<div class="notice notice-error"><p>'
				. esc_html__( 'Custom Swiper Slider for Elementor requires the Elementor plugin to be installed and active.', 'psukcssfe-custom-swiper-slider-for-elementor' )
				. '</p></div>';
		} );
	}
} );

/** Реєстрація ассетів (enqueue зроблять get_*_depends() віджета) */
function psukcssfe_register_assets() {
	wp_register_style(
		'psukcssfe-swiper',
		PSUKCSSFE_PLUGIN_URL . 'assets/css/swiper-bundle.min.css',
		[],
		'11.2.10'
	);
	wp_register_script(
		'psukcssfe-swiper',
		PSUKCSSFE_PLUGIN_URL . 'assets/js/swiper-bundle.min.js',
		[],
		'11.2.10',
		true
	);

	wp_register_style(
		'psukcssfe-slider',
		PSUKCSSFE_PLUGIN_URL . 'assets/css/swiper-slider.css',
		[ 'psukcssfe-swiper' ],
		PSUKCSSFE_VERSION
	);

	// JS ініціалізатор (читає JSON з <script type="application/json"> у віджеті)
	wp_register_script(
		'psukcssfe-frontend',
		PSUKCSSFE_PLUGIN_URL . 'assets/js/psukcssfe-frontend.js',
		[ 'jquery', 'psukcssfe-swiper', 'elementor-frontend' ],
		PSUKCSSFE_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'psukcssfe_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'psukcssfe_register_assets' );
add_action( 'elementor/preview/enqueue_scripts', 'psukcssfe_register_assets' );
