<?php
/**
 * Plugin Name: Modal Launch Button
 * Plugin URI:  https://yourwebsite.com/modal-launch-button
 * Description: A fully customizable Elementor button widget that opens a stylish modal with editable heading, paragraph, and banner image. Full responsive support for all devices.
 * Version:     1.0.0
 * Author:      Your Name
 * Author URI:  https://yourwebsite.com
 * License:     GPL-2.0+
 * Text Domain: modal-launch-button
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'MLB_VERSION', '1.0.0' );
define( 'MLB_PATH', plugin_dir_path( __FILE__ ) );
define( 'MLB_URL',  plugin_dir_url( __FILE__ ) );

/**
 * Check Elementor is active before loading the widget.
 */
function mlb_check_elementor() {
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', function () {
            echo '<div class="notice notice-warning is-dismissible">
                <p><strong>Modal Launch Button</strong> requires <a href="https://wordpress.org/plugins/elementor/" target="_blank">Elementor</a> to be installed and activated.</p>
            </div>';
        });
        return;
    }
    add_action( 'elementor/widgets/register', 'mlb_register_widget' );
}
add_action( 'plugins_loaded', 'mlb_check_elementor' );

/**
 * Register our widget with Elementor.
 */
function mlb_register_widget( $widgets_manager ) {
    require_once MLB_PATH . 'widget/class-mlb-widget.php';
    $widgets_manager->register( new \MLB_Widget() );
}

/**
 * Enqueue front-end assets.
 */
function mlb_enqueue_assets() {
    wp_enqueue_style(
        'mlb-style',
        MLB_URL . 'assets/mlb-style.css',
        [],
        MLB_VERSION
    );
    wp_enqueue_script(
        'mlb-script',
        MLB_URL . 'assets/mlb-script.js',
        [ 'jquery' ],
        MLB_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'mlb_enqueue_assets' );
