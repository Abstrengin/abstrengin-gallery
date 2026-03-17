<?php
/**
 * Shortcode: [abstrengin_gallery id="123"]
 *
 * Optional overrides: layout, columns, gap.
 * Example: [abstrengin_gallery id="123" layout="masonry" columns="4" gap="8"]
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Abstrengin_Gallery_Shortcode {

    public static function init() {
        add_shortcode( 'abstrengin_gallery', array( __CLASS__, 'render' ) );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts(
            array(
                'id'      => 0,
                'layout'  => '',
                'columns' => '',
                'gap'     => '',
            ),
            $atts,
            'abstrengin_gallery'
        );

        $gallery_id = absint( $atts['id'] );
        if ( ! $gallery_id || 'abstrengin_gallery' !== get_post_type( $gallery_id ) ) {
            return '';
        }

        $image_ids = get_post_meta( $gallery_id, '_abstrengin_gallery_images', true );
        if ( empty( $image_ids ) || ! is_array( $image_ids ) ) {
            return '';
        }

        // Determine settings — shortcode overrides post meta.
        $allowed_layouts = array( '16x9', 'masonry', 'mosaic' );
        $layout  = $atts['layout'] && in_array( $atts['layout'], $allowed_layouts, true )
            ? $atts['layout']
            : get_post_meta( $gallery_id, '_abstrengin_gallery_layout', true );
        $columns = $atts['columns'] ? absint( $atts['columns'] ) : absint( get_post_meta( $gallery_id, '_abstrengin_gallery_columns', true ) );
        $gap     = $atts['gap'] !== '' ? absint( $atts['gap'] ) : absint( get_post_meta( $gallery_id, '_abstrengin_gallery_gap', true ) );

        if ( ! $layout ) {
            $layout = '16x9';
        }
        if ( ! $columns ) {
            $columns = 3;
        }

        // Enqueue assets.
        wp_enqueue_style( 'abstrengin-gallery-frontend' );
        wp_enqueue_script( 'abstrengin-gallery-frontend' );

        return self::build_html( $image_ids, $layout, $columns, $gap, $gallery_id );
    }

    /**
     * Build the gallery HTML. Also used by the block renderer.
     */
    public static function build_html( $image_ids, $layout, $columns, $gap, $gallery_id ) {
        $layout_class = 'abstrengin-gallery--' . esc_attr( $layout );

        $style = sprintf(
            '--abstrengin-columns:%d;--abstrengin-gap:%dpx;',
            $columns,
            $gap
        );

        $zoom_svg = '<span class="abstrengin-gallery-zoom"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">'
            . '<path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 '
            . '4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 '
            . '7.01 14 9.5 11.99 14 9.5 14z"/></svg></span>';

        ob_start();
        ?>
        <div class="abstrengin-gallery <?php echo esc_attr( $layout_class ); ?>"
             data-gallery-id="<?php echo intval( $gallery_id ); ?>"
             style="<?php echo esc_attr( $style ); ?>">
            <?php
            foreach ( $image_ids as $id ) {
                $full  = wp_get_attachment_image_url( $id, 'full' );
                $large = wp_get_attachment_image_url( $id, 'large' );
                $alt   = get_post_meta( $id, '_wp_attachment_image_alt', true );

                if ( ! $large ) {
                    continue;
                }
                ?>
                <div class="abstrengin-gallery-item" data-full="<?php echo esc_url( $full ); ?>">
                    <img src="<?php echo esc_url( $large ); ?>"
                         alt="<?php echo esc_attr( $alt ); ?>"
                         loading="lazy" />
                    <?php echo $zoom_svg; ?>
                </div>
                <?php
            }
            ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
