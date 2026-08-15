<?php
/**
 * Template Part: Menu Item Card
 *
 * Args passed via get_template_part( ..., $args ):
 *   $args['item']    WP_Post  — the rmwp_item post
 *   $args['section'] string   — parent section slug (for data attr)
 */

defined( 'ABSPATH' ) || exit;

$item    = $args['item']    ?? null;
$section = $args['section'] ?? '';

if ( ! $item instanceof WP_Post ) return;

$price     = get_post_meta( $item->ID, 'rmwp_price',       true );
$badge     = get_post_meta( $item->ID, 'rmwp_badge',       true );
$calories  = get_post_meta( $item->ID, 'rmwp_calories',    true );
$featured  = get_post_meta( $item->ID, 'rmwp_is_featured', true );
$allergens = get_post_meta( $item->ID, 'rmwp_allergens',   true );
$img_id    = get_post_thumbnail_id( $item->ID );
$img_url   = $img_id ? wp_get_attachment_image_url( $img_id, 'rmwp-card' ) : '';
$img_alt   = $img_id ? get_post_meta( $img_id, '_wp_attachment_image_alt', true ) : get_the_title( $item );

$classes   = [ 'rmwp-item' ];
if ( $featured ) $classes[] = 'rmwp-item--featured';
if ( ! $img_url ) $classes[] = 'rmwp-item--no-image';
?>

<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
    data-section="<?php echo esc_attr( $section ); ?>"
    role="listitem">

    <?php if ( $img_url ) : ?>
    <div class="rmwp-item__image" aria-hidden="true">
        <img
            src="<?php echo esc_url( $img_url ); ?>"
            alt="<?php echo esc_attr( $img_alt ); ?>"
            loading="lazy"
            width="640"
            height="440"
        >
    </div>
    <?php endif; ?>

    <div class="rmwp-item__body">

        <?php if ( $badge ) : ?>
            <span class="rmwp-item__badge"><?php echo esc_html( $badge ); ?></span>
        <?php endif; ?>

        <div class="rmwp-item__header">
            <h3 class="rmwp-item__name"><?php echo esc_html( get_the_title( $item ) ); ?></h3>
            <?php if ( $price ) : ?>
                <span class="rmwp-item__price" aria-label="<?php printf( esc_attr__( 'Price: %s', 'restaurantmenuwp' ), esc_attr( $price ) ); ?>">
                    <?php echo esc_html( $price ); ?>
                </span>
            <?php endif; ?>
        </div>

        <?php
        $excerpt = $item->post_excerpt
            ?: wp_trim_words( wp_strip_all_tags( $item->post_content ), 22, '…' );
        if ( $excerpt ) : ?>
            <p class="rmwp-item__desc"><?php echo esc_html( $excerpt ); ?></p>
        <?php endif; ?>

        <?php if ( $calories || $allergens ) : ?>
        <footer class="rmwp-item__meta">
            <?php if ( $calories ) : ?>
                <span class="rmwp-item__calories">
                    <?php printf( esc_html__( '%d kcal', 'restaurantmenuwp' ), absint( $calories ) ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $allergens ) : ?>
                <span class="rmwp-item__allergens">
                    <span class="rmwp-item__allergens-label"><?php esc_html_e( 'Contains:', 'restaurantmenuwp' ); ?></span>
                    <?php echo esc_html( $allergens ); ?>
                </span>
            <?php endif; ?>
        </footer>
        <?php endif; ?>

    </div><!-- .rmwp-item__body -->

</li>
