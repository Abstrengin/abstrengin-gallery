<?php
/**
 * Plugin Name: Abstrengin Gallery
 * Description: A lightweight image gallery plugin with thumbnails, masonry, and mosaic layouts, hover effects, and lightbox.
 * Version: 1.0.0
 * Author: Abstract Engineer
 * Text Domain: abstrengin-gallery
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'ABSTRENGIN_GALLERY_VERSION', '1.0.0' );
define( 'ABSTRENGIN_GALLERY_PATH', plugin_dir_path( __FILE__ ) );
define( 'ABSTRENGIN_GALLERY_URL', plugin_dir_url( __FILE__ ) );

require_once ABSTRENGIN_GALLERY_PATH . 'includes/class-gallery-cpt.php';
require_once ABSTRENGIN_GALLERY_PATH . 'includes/class-gallery-admin.php';
require_once ABSTRENGIN_GALLERY_PATH . 'includes/class-gallery-shortcode.php';
require_once ABSTRENGIN_GALLERY_PATH . 'includes/class-gallery-ajax.php';
require_once ABSTRENGIN_GALLERY_PATH . 'blocks/gallery-block.php';

/**
 * Initialize the plugin.
 */
function abstrengin_gallery_init() {
    Abstrengin_Gallery_CPT::init();
    Abstrengin_Gallery_Admin::init();
    Abstrengin_Gallery_Shortcode::init();
    Abstrengin_Gallery_Ajax::init();
    Abstrengin_Gallery_Block::init();
}
add_action( 'plugins_loaded', 'abstrengin_gallery_init' );

/**
 * Enqueue frontend assets only when a gallery is present.
 */
function abstrengin_gallery_enqueue_frontend() {
    wp_register_style(
        'abstrengin-gallery-frontend',
        ABSTRENGIN_GALLERY_URL . 'assets/css/gallery-frontend.css',
        array(),
        ABSTRENGIN_GALLERY_VERSION
    );
    wp_register_script(
        'abstrengin-gallery-frontend',
        ABSTRENGIN_GALLERY_URL . 'assets/js/gallery-frontend.js',
        array(),
        ABSTRENGIN_GALLERY_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'abstrengin_gallery_enqueue_frontend' );
