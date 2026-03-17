<?php
/**
 * Gallery admin meta boxes and save logic.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Abstrengin_Gallery_Admin {

    public static function init() {
        add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
        add_action( 'save_post_abstrengin_gallery', array( __CLASS__, 'save_gallery' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
    }

    public static function add_meta_boxes() {
        add_meta_box(
            'abstrengin_gallery_images',
            'Gallery Images',
            array( __CLASS__, 'render_images_meta_box' ),
            'abstrengin_gallery',
            'normal',
            'high'
        );

        add_meta_box(
            'abstrengin_gallery_settings',
            'Gallery Settings',
            array( __CLASS__, 'render_settings_meta_box' ),
            'abstrengin_gallery',
            'side',
            'default'
        );

        add_meta_box(
            'abstrengin_gallery_shortcode',
            'Shortcode',
            array( __CLASS__, 'render_shortcode_meta_box' ),
            'abstrengin_gallery',
            'side',
            'default'
        );
    }

    public static function enqueue_admin_assets( $hook ) {
        global $post_type;
        if ( 'abstrengin_gallery' !== $post_type ) {
            return;
        }

        wp_enqueue_media();
        wp_enqueue_style(
            'abstrengin-gallery-admin',
            ABSTRENGIN_GALLERY_URL . 'assets/css/gallery-admin.css',
            array(),
            ABSTRENGIN_GALLERY_VERSION
        );
        wp_enqueue_script(
            'abstrengin-gallery-admin',
            ABSTRENGIN_GALLERY_URL . 'assets/js/gallery-admin.js',
            array( 'jquery', 'jquery-ui-sortable' ),
            ABSTRENGIN_GALLERY_VERSION,
            true
        );
    }

    public static function render_images_meta_box( $post ) {
        wp_nonce_field( 'abstrengin_gallery_save', 'abstrengin_gallery_nonce' );
        $image_ids = get_post_meta( $post->ID, '_abstrengin_gallery_images', true );
        if ( ! is_array( $image_ids ) ) {
            $image_ids = array();
        }
        ?>
        <div id="abstrengin-gallery-images-wrap">
            <input type="hidden" name="abstrengin_gallery_images" id="abstrengin-gallery-image-ids" value="<?php echo esc_attr( implode( ',', $image_ids ) ); ?>" />
            <ul id="abstrengin-gallery-image-list" class="abstrengin-gallery-image-list">
                <?php
                foreach ( $image_ids as $id ) {
                    $thumb = wp_get_attachment_image_url( $id, 'thumbnail' );
                    if ( $thumb ) {
                        printf(
                            '<li data-id="%d"><img src="%s" alt="" /><button type="button" class="abstrengin-remove-image" title="Remove">&times;</button></li>',
                            intval( $id ),
                            esc_url( $thumb )
                        );
                    }
                }
                ?>
            </ul>
            <button type="button" class="button button-primary" id="abstrengin-add-images">Add Images</button>
        </div>
        <?php
    }

    public static function render_settings_meta_box( $post ) {
        $layout  = get_post_meta( $post->ID, '_abstrengin_gallery_layout', true );
        $columns = get_post_meta( $post->ID, '_abstrengin_gallery_columns', true );
        $gap     = get_post_meta( $post->ID, '_abstrengin_gallery_gap', true );

        if ( ! $layout ) {
            $layout = '16x9';
        }
        if ( ! $columns ) {
            $columns = 3;
        }
        if ( ! $gap ) {
            $gap = 10;
        }
        ?>
        <p>
            <label for="abstrengin-gallery-layout"><strong>Layout</strong></label><br />
            <select name="abstrengin_gallery_layout" id="abstrengin-gallery-layout">
                <option value="16x9" <?php selected( $layout, '16x9' ); ?>>Thumbnails</option>
                <option value="masonry" <?php selected( $layout, 'masonry' ); ?>>Masonry</option>
                <option value="mosaic" <?php selected( $layout, 'mosaic' ); ?>>Mosaic</option>
            </select>
        </p>
        <p>
            <label for="abstrengin-gallery-columns"><strong>Columns</strong></label><br />
            <input type="number" name="abstrengin_gallery_columns" id="abstrengin-gallery-columns" value="<?php echo esc_attr( $columns ); ?>" min="1" max="8" style="width:60px;" />
        </p>
        <p>
            <label for="abstrengin-gallery-gap"><strong>Gap (px)</strong></label><br />
            <input type="number" name="abstrengin_gallery_gap" id="abstrengin-gallery-gap" value="<?php echo esc_attr( $gap ); ?>" min="0" max="50" style="width:60px;" />
        </p>
        <?php
    }

    public static function render_shortcode_meta_box( $post ) {
        if ( 'auto-draft' === $post->post_status ) {
            echo '<p>Save the gallery first to get the shortcode.</p>';
            return;
        }
        ?>
        <p>Copy this shortcode to embed the gallery:</p>
        <code>[abstrengin_gallery id="<?php echo intval( $post->ID ); ?>"]</code>
        <?php
    }

    public static function save_gallery( $post_id ) {
        if ( ! isset( $_POST['abstrengin_gallery_nonce'] ) ||
             ! wp_verify_nonce( $_POST['abstrengin_gallery_nonce'], 'abstrengin_gallery_save' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        // Save image IDs.
        if ( isset( $_POST['abstrengin_gallery_images'] ) ) {
            $raw_ids   = sanitize_text_field( wp_unslash( $_POST['abstrengin_gallery_images'] ) );
            $image_ids = array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) );
            update_post_meta( $post_id, '_abstrengin_gallery_images', $image_ids );
        }

        // Save layout.
        if ( isset( $_POST['abstrengin_gallery_layout'] ) ) {
            $allowed = array( '16x9', 'masonry', 'mosaic' );
            $layout  = sanitize_text_field( wp_unslash( $_POST['abstrengin_gallery_layout'] ) );
            if ( in_array( $layout, $allowed, true ) ) {
                update_post_meta( $post_id, '_abstrengin_gallery_layout', $layout );
            }
        }

        // Save columns.
        if ( isset( $_POST['abstrengin_gallery_columns'] ) ) {
            $columns = absint( $_POST['abstrengin_gallery_columns'] );
            $columns = max( 1, min( 8, $columns ) );
            update_post_meta( $post_id, '_abstrengin_gallery_columns', $columns );
        }

        // Save gap.
        if ( isset( $_POST['abstrengin_gallery_gap'] ) ) {
            $gap = absint( $_POST['abstrengin_gallery_gap'] );
            $gap = min( 50, $gap );
            update_post_meta( $post_id, '_abstrengin_gallery_gap', $gap );
        }
    }
}
