<?php
/**
 * Gutenberg block: Abstrengin Gallery.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Abstrengin_Gallery_Block {

    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_block' ) );
    }

    public static function register_block() {
        wp_register_script(
            'abstrengin-gallery-block',
            ABSTRENGIN_GALLERY_URL . 'assets/js/gallery-block.js',
            array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-data', 'wp-api-fetch' ),
            ABSTRENGIN_GALLERY_VERSION,
            true
        );

        wp_register_style(
            'abstrengin-gallery-editor',
            ABSTRENGIN_GALLERY_URL . 'assets/css/gallery-frontend.css',
            array(),
            ABSTRENGIN_GALLERY_VERSION
        );

        register_block_type( 'abstrengin/gallery', array(
            'editor_script'   => 'abstrengin-gallery-block',
            'editor_style'    => 'abstrengin-gallery-editor',
            'render_callback' => array( __CLASS__, 'render_block' ),
            'attributes'      => array(
                'galleryId' => array(
                    'type'    => 'number',
                    'default' => 0,
                ),
            ),
        ) );
    }

    public static function render_block( $attributes ) {
        $gallery_id = absint( $attributes['galleryId'] ?? 0 );
        if ( ! $gallery_id ) {
            return '';
        }

        // Reuse the shortcode rendering.
        return Abstrengin_Gallery_Shortcode::render( array( 'id' => $gallery_id ) );
    }
}
