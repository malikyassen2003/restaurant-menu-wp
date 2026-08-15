<?php
/**
 * [restaurant_menu] shortcode + shared render function used by both
 * the shortcode and the Gutenberg block render callback.
 *
 * Usage:
 *   [restaurant_menu category="starters" columns="2" layout="grid" show_image="true"]
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'restaurant_menu', 'rmwp_shortcode_handler' );

function rmwp_shortcode_handler( array $atts ): string {
    $atts = shortcode_atts( [
        'category'     => '',
        'category_id'  => 0,
        'columns'      => 2,
        'layout'       => 'grid',       // grid | list | compact
        'show_image'   => 'true',
        'show_badge'   => 'true',
        'show_calories'=> 'false',
        'accent_color' => '#8E29FF',
        'title'        => '',
    ], $atts, 'restaurant_menu' );

    // Resolve category slug → ID if needed
    if ( ! empty( $atts['category'] ) && empty( $atts['category_id'] ) ) {
        $term = get_term_by( 'slug', sanitize_title( $atts['category'] ), 'rmwp_category' );
        if ( $term ) {
            $atts['category_id'] = $term->term_id;
        }
    }

    return rmwp_render_menu( [
        'categoryId'   => (int) $atts['category_id'],
        'columns'      => (int) $atts['columns'],
        'layout'       => sanitize_key( $atts['layout'] ),
        'showImage'    => filter_var( $atts['show_image'],    FILTER_VALIDATE_BOOLEAN ),
        'showBadge'    => filter_var( $atts['show_badge'],    FILTER_VALIDATE_BOOLEAN ),
        'showCalories' => filter_var( $atts['show_calories'], FILTER_VALIDATE_BOOLEAN ),
        'accentColor'  => sanitize_hex_color( $atts['accent_color'] ) ?: '#8E29FF',
        'title'        => sanitize_text_field( $atts['title'] ),
    ] );
}

/**
 * Core render function — shared by block + shortcode.
 *
 * @param array $args Normalised attribute array.
 * @return string  HTML output.
 */
function rmwp_render_menu( array $args ): string {

    $defaults = [
        'categoryId'   => 0,
        'columns'      => 2,
        'layout'       => 'grid',
        'showImage'    => true,
        'showBadge'    => true,
        'showCalories' => false,
        'accentColor'  => '#8E29FF',
        'title'        => '',
    ];
    $args = wp_parse_args( $args, $defaults );

    /* --- Query ------------------------------------------------- */
    $query_args = [
        'post_type'      => 'rmwp_item',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'rmwp_sort_order',
        'order'          => 'ASC',
    ];

    if ( ! empty( $args['categoryId'] ) ) {
        $query_args['tax_query'] = [ [
            'taxonomy' => 'rmwp_category',
            'field'    => 'term_id',
            'terms'    => (int) $args['categoryId'],
        ] ];
    }

    $items = get_posts( $query_args );

    if ( empty( $items ) ) {
        return '<p class="rmwp-empty">' . esc_html__( 'No menu items found.', 'restaurantmenuwp' ) . '</p>';
    }

    /* --- CSS custom properties ---------------------------------- */
    $accent   = esc_attr( $args['accentColor'] );
    $cols     = (int) $args['columns'];
    $layout   = esc_attr( $args['layout'] );

    ob_start();
    ?>
    <div class="rmwp-menu rmwp-layout-<?php echo $layout; ?>"
         style="--rmwp-accent:<?php echo $accent; ?>; --rmwp-cols:<?php echo $cols; ?>;"
         role="region"
         aria-label="<?php echo $args['title'] ? esc_attr( $args['title'] ) : esc_attr__( 'Restaurant Menu', 'restaurantmenuwp' ); ?>">

        <?php if ( $args['title'] ) : ?>
            <h2 class="rmwp-menu__title"><?php echo esc_html( $args['title'] ); ?></h2>
        <?php endif; ?>

        <ul class="rmwp-menu__list" role="list">
        <?php foreach ( $items as $item ) :
            $price     = get_post_meta( $item->ID, 'rmwp_price',       true );
            $badge     = get_post_meta( $item->ID, 'rmwp_badge',       true );
            $calories  = get_post_meta( $item->ID, 'rmwp_calories',    true );
            $featured  = get_post_meta( $item->ID, 'rmwp_is_featured', true );
            $allergens = get_post_meta( $item->ID, 'rmwp_allergens',   true );
            $img_id    = get_post_thumbnail_id( $item->ID );
            $img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : '';
        ?>
            <li class="rmwp-item<?php echo $featured ? ' rmwp-item--featured' : ''; ?>" role="listitem">

                <?php if ( $args['showImage'] && $img_url ) : ?>
                <div class="rmwp-item__image">
                    <img src="<?php echo esc_url( $img_url ); ?>"
                         alt="<?php echo esc_attr( get_the_title( $item ) ); ?>"
                         loading="lazy" width="320" height="220">
                </div>
                <?php endif; ?>

                <div class="rmwp-item__body">

                    <div class="rmwp-item__header">
                        <h3 class="rmwp-item__name"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
                        <?php if ( $price ) : ?>
                            <span class="rmwp-item__price"><?php echo esc_html( $price ); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ( $args['showBadge'] && $badge ) : ?>
                        <span class="rmwp-item__badge"><?php echo esc_html( $badge ); ?></span>
                    <?php endif; ?>

                    <p class="rmwp-item__desc"><?php echo wp_kses_post( get_the_excerpt( $item ) ?: wp_trim_words( get_the_content( null, false, $item ), 20 ) ); ?></p>

                    <?php if ( $args['showCalories'] && $calories ) : ?>
                        <span class="rmwp-item__calories"><?php printf( esc_html__( '%d kcal', 'restaurantmenuwp' ), (int) $calories ); ?></span>
                    <?php endif; ?>

                    <?php if ( $allergens ) : ?>
                        <p class="rmwp-item__allergens">
                            <strong><?php esc_html_e( 'Allergens:', 'restaurantmenuwp' ); ?></strong>
                            <?php echo esc_html( $allergens ); ?>
                        </p>
                    <?php endif; ?>

                </div><!-- .rmwp-item__body -->
            </li>
        <?php endforeach; ?>
        </ul><!-- .rmwp-menu__list -->

    </div><!-- .rmwp-menu -->
    <?php
    return ob_get_clean();
}
