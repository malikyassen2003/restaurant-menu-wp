<?php
/**
 * Template Name: Restaurant Menu Page
 * Template Post Type: page
 *
 * Full-page restaurant menu. Renders all rmwp_category sections
 * with their items, with a sticky tab navigation at the top.
 *
 * To use:
 *   1. Create a new Page in WordPress admin
 *   2. In the Page Attributes panel → Template → select "Restaurant Menu Page"
 *   3. Publish. Done.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$sections = rmwp_get_sections();
?>

<main id="main" class="rmwp-menu-page" role="main">

    <!-- ─── Hero ────────────────────────────────────────────────── -->
    <section class="rmwp-menu-hero">
        <div class="rmwp-container">
            <p class="rmwp-menu-hero__eyebrow"><?php esc_html_e( 'RestaurantMenuWP', 'restaurantmenuwp' ); ?></p>
            <h1 class="rmwp-menu-hero__title">
                <?php echo esc_html( get_the_title() ?: __( 'Our Menu', 'restaurantmenuwp' ) ); ?>
            </h1>
            <?php if ( $desc = get_the_excerpt() ) : ?>
                <p class="rmwp-menu-hero__desc"><?php echo esc_html( $desc ); ?></p>
            <?php endif; ?>
        </div>

        <!-- Decorative blobs -->
        <div class="rmwp-blob rmwp-blob--violet" aria-hidden="true"></div>
        <div class="rmwp-blob rmwp-blob--blue"   aria-hidden="true"></div>
    </section>

    <?php if ( ! empty( $sections ) ) : ?>

    <!-- ─── Sticky Section Tabs ─────────────────────────────────── -->
    <nav class="rmwp-section-tabs" aria-label="<?php esc_attr_e( 'Menu sections', 'restaurantmenuwp' ); ?>" id="rmwp-tabs">
        <div class="rmwp-container">
            <ul class="rmwp-section-tabs__list" role="list">
                <li>
                    <a class="rmwp-section-tab rmwp-section-tab--active"
                       href="#section-all"
                       data-target="all">
                        <?php esc_html_e( 'All', 'restaurantmenuwp' ); ?>
                    </a>
                </li>
                <?php foreach ( $sections as $section ) : ?>
                <li>
                    <a class="rmwp-section-tab"
                       href="#section-<?php echo esc_attr( $section->slug ); ?>"
                       data-target="<?php echo esc_attr( $section->slug ); ?>">
                        <?php echo esc_html( $section->name ); ?>
                        <span class="rmwp-section-tab__count"><?php echo esc_html( $section->count ); ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </nav>

    <!-- ─── Menu Sections ───────────────────────────────────────── -->
    <div class="rmwp-menu-body rmwp-container">

        <?php foreach ( $sections as $section ) :
            $items = rmwp_get_items( [ 'category' => $section->slug ] );
            if ( empty( $items ) ) continue;
        ?>

        <section
            class="rmwp-menu-section"
            id="section-<?php echo esc_attr( $section->slug ); ?>"
            data-section="<?php echo esc_attr( $section->slug ); ?>"
            aria-labelledby="heading-<?php echo esc_attr( $section->slug ); ?>">

            <header class="rmwp-menu-section__header">
                <h2 class="rmwp-menu-section__title" id="heading-<?php echo esc_attr( $section->slug ); ?>">
                    <?php echo esc_html( $section->name ); ?>
                </h2>
                <?php if ( $section->description ) : ?>
                    <p class="rmwp-menu-section__desc"><?php echo esc_html( $section->description ); ?></p>
                <?php endif; ?>
            </header>

            <ul class="rmwp-items-grid" role="list">
                <?php foreach ( $items as $item ) :
                    get_template_part( 'template-parts/menu-item', null, [
                        'item'    => $item,
                        'section' => $section->slug,
                    ] );
                endforeach; ?>
            </ul>

        </section>

        <?php endforeach; ?>

        <!-- Empty state (shown when JS filter finds nothing) -->
        <div class="rmwp-empty" id="rmwp-empty" hidden aria-live="polite">
            <p><?php esc_html_e( 'No dishes in this section yet.', 'restaurantmenuwp' ); ?></p>
        </div>

    </div><!-- .rmwp-menu-body -->

    <?php else : ?>

    <div class="rmwp-container rmwp-section">
        <p class="rmwp-empty-notice">
            <?php esc_html_e( 'No menu sections found. Go to Restaurant Menu → Menu Sections to add your first category, then add dishes to it.', 'restaurantmenuwp' ); ?>
        </p>
    </div>

    <?php endif; ?>

</main>

<?php get_footer();
