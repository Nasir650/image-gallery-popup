<?php
/**
 * Plugin Name: Elementor Image Gallery with Popup Widget
 * Description: A fully customizable image gallery widget for Elementor with popup functionality
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: elementor-gallery-popup
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define('ELEMENTOR_GALLERY_POPUP_URL', plugin_dir_url(__FILE__));
define('ELEMENTOR_GALLERY_POPUP_PATH', plugin_dir_path(__FILE__));

// Register Widget Scripts
function elementor_gallery_popup_scripts() {
    wp_register_script(
        'image-gallery-popup-script',
        ELEMENTOR_GALLERY_POPUP_URL . 'assets/js/gallery-widget.js',
        ['jquery'],
        '1.0.0',
        true
    );
    
    wp_register_style(
        'image-gallery-popup-style',
        ELEMENTOR_GALLERY_POPUP_URL . 'assets/css/gallery-widget.css',
        [],
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'elementor_gallery_popup_scripts');

// Register Widget
function register_gallery_popup_widget($widgets_manager) {
    require_once(ELEMENTOR_GALLERY_POPUP_PATH . 'widgets/image-gallery-popup.php');
    $widgets_manager->register(new \ElementorCustom\Widgets\Image_Gallery_Popup());
}
add_action('elementor/widgets/register', 'register_gallery_popup_widget');

// Add widget category (optional)
function add_elementor_widget_categories($elements_manager) {
    $elements_manager->add_category(
        'custom-widgets',
        [
            'title' => __('Custom Widgets', 'elementor-gallery-popup'),
            'icon' => 'fa fa-plug',
        ]
    );
}
add_action('elementor/elements/categories_registered', 'add_elementor_widget_categories');