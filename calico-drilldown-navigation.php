<?php
/**
 * Plugin Name: Calico Drill Down Menu for Elementor
 * Plugin URI: https://github.com/CalicoDesignCo/calico-drill-down-menu-for-elementor
 * Update URI: https://github.com/CalicoDesignCo/calico-drill-down-menu-for-elementor
 * Description: WordPress menus with icons and sliding, accessible drill-down dropdowns.
 * Version: 1.7.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Author: Calico Design
 * Text Domain: calico-drilldown-navigation
 * License: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'CDN_NAV_VERSION', '1.7.0' );
require_once __DIR__ . '/includes/class-cdn-nav-updater.php';
CDN_Nav_Updater::register( __FILE__ );
require_once __DIR__ . '/includes/class-cdn-nav-presets.php';
add_action( 'elementor/editor/after_enqueue_scripts', function() {
    wp_enqueue_script( 'cdn-nav-presets', plugins_url( 'assets/editor-presets.js', __FILE__ ), array( 'elementor-editor' ), CDN_NAV_VERSION, true );
    wp_localize_script( 'cdn-nav-presets', 'cdnNavPresets', array( 'presets' => CDN_Nav_Presets::all() ) );
} );
function cdn_nav_assets() {
    wp_register_style( 'calico-drilldown-navigation', plugins_url( 'assets/navigation.css', __FILE__ ), array(), CDN_NAV_VERSION );
    wp_register_script( 'calico-drilldown-navigation', plugins_url( 'assets/navigation.js', __FILE__ ), array( 'elementor-frontend' ), CDN_NAV_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'cdn_nav_assets' );
add_action( 'elementor/widgets/register', function( $manager ) {
    cdn_nav_assets();
    require_once __DIR__ . '/includes/widget.php';
    $manager->register( new \Calico_Drilldown_Navigation_Widget() );
} );
add_action( 'admin_notices', function() {
    if ( current_user_can( 'activate_plugins' ) && ! did_action( 'elementor/loaded' ) ) {
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'Calico Drill Down Menu for Elementor requires Elementor to be active.', 'calico-drilldown-navigation' ) . '</p></div>';
    }
} );
