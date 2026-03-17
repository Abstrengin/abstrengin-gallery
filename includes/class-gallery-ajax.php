<?php
/**
 * REST API routes for the Gutenberg block.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Abstrengin_Gallery_Ajax {

    public static function init() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
    }

    public static function register_routes() {
        register_rest_route( 'abstrengin-gallery/v1', '/galleries', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_galleries' ),
            'permission_callback' => function () {
                return current_user_can( 'edit_posts' );
            },
        ) );

        register_rest_route( 'abstrengin-gallery/v1', '/render/(?P<id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'render_gallery' ),
            'permission_callback' => function () {
                return current_user_can( 'edit_posts' );
            },
            'args'                => array(
                'id' => array(
                    'validate_callback' => function ( $param ) {
                        return is_numeric( $param );
                    },
                ),
            ),
        ) );
    }

    public static function get_galleries() {
        $galleries = get_posts( array(
            'post_type'   => 'abstrengin_gallery',
            'post_status' => 'publish',
            'numberposts' => 100,
            'orderby'     => 'title',
            'order'       => 'ASC',
        ) );

        $result = array();
        foreach ( $galleries as $gallery ) {
            $result[] = array(
                'id'    => $gallery->ID,
                'title' => $gallery->post_title,
            );
        }

        return rest_ensure_response( $result );
    }

    public static function render_gallery( $request ) {
        $gallery_id = absint( $request['id'] );
        if ( ! $gallery_id || 'abstrengin_gallery' !== get_post_type( $gallery_id ) ) {
            return new WP_Error( 'not_found', 'Gallery not found', array( 'status' => 404 ) );
        }

        $image_ids = get_post_meta( $gallery_id, '_abstrengin_gallery_images', true );
        if ( empty( $image_ids ) || ! is_array( $image_ids ) ) {
            return rest_ensure_response( array( 'html' => '<p>No images in this gallery.</p>' ) );
        }

        $layout  = get_post_meta( $gallery_id, '_abstrengin_gallery_layout', true ) ?: '16x9';
        $columns = absint( get_post_meta( $gallery_id, '_abstrengin_gallery_columns', true ) ) ?: 3;
        $gap     = absint( get_post_meta( $gallery_id, '_abstrengin_gallery_gap', true ) );

        $html = Abstrengin_Gallery_Shortcode::build_html( $image_ids, $layout, $columns, $gap, $gallery_id );

        return rest_ensure_response( array( 'html' => $html ) );
    }
}
