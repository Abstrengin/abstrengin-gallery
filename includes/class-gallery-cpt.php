<?php
/**
 * Gallery Custom Post Type registration.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Abstrengin_Gallery_CPT {

    public static function init() {
        add_action( 'init', array( __CLASS__, 'register_post_type' ) );
    }

    public static function register_post_type() {
        $labels = array(
            'name'               => 'Galleries',
            'singular_name'      => 'Gallery',
            'menu_name'          => 'Image Gallery',
            'add_new'            => 'Add New Gallery',
            'add_new_item'       => 'Add New Gallery',
            'edit_item'          => 'Edit Gallery',
            'new_item'           => 'New Gallery',
            'view_item'          => 'View Gallery',
            'search_items'       => 'Search Galleries',
            'not_found'          => 'No galleries found',
            'not_found_in_trash' => 'No galleries found in Trash',
        );

        $args = array(
            'labels'       => $labels,
            'public'       => false,
            'show_ui'      => true,
            'show_in_menu' => true,
            'show_in_rest' => true,
            'menu_icon'    => 'dashicons-format-gallery',
            'supports'     => array( 'title' ),
            'has_archive'  => false,
            'rewrite'      => false,
        );

        register_post_type( 'abstrengin_gallery', $args );
    }
}
