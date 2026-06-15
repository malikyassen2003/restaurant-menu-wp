<?php
/**
 * RestaurantMenuWP — functions.php
 *
 * Handles:
 *  - Theme setup (menus, thumbnails, title tag, etc.)
 *  - Asset enqueueing (Google Fonts, main CSS/JS)
 *  - Custom post type: rmwp_item
 *  - Custom taxonomy: rmwp_category
 *  - Custom meta fields (price, badge, calories, allergens, featured, sort_order)
 *  - Meta box UI in the admin
 *  - Page template loader for menu page template
 */

defined( 'ABSPATH' ) || exit;

define( 'RMWP_VERSION', '1.0.0' );
define( 'RMWP_DIR',     get_template_directory() );
define( 'RMWP_URI',     get_template_directory_uri() );

/* ===============================================================
   1. THEME SETUP
=============================================================== */
add_action( 'after_setup_theme', function () {

    load_theme_textdomain( 'restaurantmenuwp', RMWP_DIR . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 280,
        'flex-width'  => true,
        'flex-height' => true,
    ] );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-color-palette', [
        [ 'name' => __( 'Violet',        'restaurantmenuwp' ), 'slug' => 'rmwp-violet',  'color' => '#8E29FF' ],
        [ 'name' => __( 'Magenta',       'restaurantmenuwp' ), 'slug' => 'rmwp-magenta', 'color' => '#F929FF' ],
        [ 'name' => __( 'Electric Blue', 'restaurantmenuwp' ), 'slug' => 'rmwp-blue',    'color' => '#292FFF' ],
    ] );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'restaurantmenuwp' ),
        'footer'  => __( 'Footer Navigation',  'restaurantmenuwp' ),
    ] );

    add_image_size( 'rmwp-card',  640, 440, true );
    add_image_size( 'rmwp-thumb', 320, 220, true );
    add_image_size( 'rmwp-hero',  1600, 900, true );
} );


/* ===============================================================
   2. ENQUEUE ASSETS
=============================================================== */
add_action( 'wp_enqueue_scripts', function () {

    // Google Fonts
    wp_enqueue_style(
        'rmwp-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'rmwp-style',
        get_stylesheet_uri(),
        [ 'rmwp-fonts' ],
        RMWP_VERSION
    );

    // Component styles
    wp_enqueue_style(
        'rmwp-components',
        RMWP_URI . '/assets/css/components.css',
        [ 'rmwp-style' ],
        RMWP_VERSION
    );

    // Menu styles
    wp_enqueue_style(
        'rmwp-menu',
        RMWP_URI . '/assets/css/menu.css',
        [ 'rmwp-style' ],
        RMWP_VERSION
    );

    // Main JS
    wp_enqueue_script(
        'rmwp-main',
        RMWP_URI . '/assets/js/main.js',
        [],
        RMWP_VERSION,
        true
    );

    // Pass data to JS
    wp_localize_script( 'rmwp-main', 'rmwpData', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'rmwp_nonce' ),
        'restUrl' => esc_url_raw( rest_url( 'rmwp/v1/' ) ),
    ] );
} );

// Admin editor styles
add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( in_array( $hook, [ 'post.php', 'post-new.php' ] ) ) {
        wp_enqueue_style( 'rmwp-admin', RMWP_URI . '/assets/css/admin.css', [], RMWP_VERSION );
    }
} );


/* ===============================================================
   3. CUSTOM POST TYPE — rmwp_item
=============================================================== */
add_action( 'init', 'rmwp_register_post_type' );
function rmwp_register_post_type(): void {

    register_post_type( 'rmwp_item', [
        'labels' => [
            'name'               => __( 'Menu Items',        'restaurantmenuwp' ),
            'singular_name'      => __( 'Menu Item',         'restaurantmenuwp' ),
            'add_new_item'       => __( 'Add New Dish',      'restaurantmenuwp' ),
            'edit_item'          => __( 'Edit Dish',         'restaurantmenuwp' ),
            'new_item'           => __( 'New Dish',          'restaurantmenuwp' ),
            'view_item'          => __( 'View Dish',         'restaurantmenuwp' ),
            'search_items'       => __( 'Search Menu',       'restaurantmenuwp' ),
            'not_found'          => __( 'No dishes found.',  'restaurantmenuwp' ),
            'not_found_in_trash' => __( 'Nothing in trash.', 'restaurantmenuwp' ),
            'menu_name'          => __( 'Restaurant Menu',   'restaurantmenuwp' ),
            'all_items'          => __( 'All Dishes',        'restaurantmenuwp' ),
        ],
        'public'              => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-food',
        'menu_position'       => 5,
        'supports'            => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
        'taxonomies'          => [ 'rmwp_category', 'rmwp_tag' ],
        'has_archive'         => false,
        'rewrite'             => [ 'slug' => 'menu-item' ],
        'rest_base'           => 'rmwp-items',
    ] );

    /* --- Taxonomy: rmwp_category --- */
    register_taxonomy( 'rmwp_category', 'rmwp_item', [
        'labels' => [
            'name'              => __( 'Menu Sections',    'restaurantmenuwp' ),
            'singular_name'     => __( 'Menu Section',     'restaurantmenuwp' ),
            'add_new_item'      => __( 'Add New Section',  'restaurantmenuwp' ),
            'edit_item'         => __( 'Edit Section',     'restaurantmenuwp' ),
            'new_item_name'     => __( 'New Section Name', 'restaurantmenuwp' ),
            'search_items'      => __( 'Search Sections',  'restaurantmenuwp' ),
            'all_items'         => __( 'All Sections',     'restaurantmenuwp' ),
        ],
        'hierarchical'  => true,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'rewrite'       => [ 'slug' => 'menu-section' ],
        'rest_base'     => 'rmwp-categories',
    ] );

    /* --- Register meta fields --- */
    $fields = [
        'rmwp_price'       => [ 'type' => 'string',  'label' => 'Price (e.g. $12.50)'         ],
        'rmwp_badge'       => [ 'type' => 'string',  'label' => 'Badge (e.g. Spicy, New)'     ],
        'rmwp_calories'    => [ 'type' => 'integer', 'label' => 'Calories'                    ],
        'rmwp_allergens'   => [ 'type' => 'string',  'label' => 'Allergens (comma-separated)' ],
        'rmwp_is_featured' => [ 'type' => 'boolean', 'label' => 'Featured item'               ],
        'rmwp_sort_order'  => [ 'type' => 'integer', 'label' => 'Sort order (lower = first)'  ],
    ];

    foreach ( $fields as $key => $cfg ) {
        register_post_meta( 'rmwp_item', $key, [
            'type'          => $cfg['type'],
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => fn() => current_user_can( 'edit_posts' ),
        ] );
    }
}


/* ===============================================================
   4. META BOX — dish details in the admin
=============================================================== */
add_action( 'add_meta_boxes', function () {
    add_meta_box(
        'rmwp_dish_details',
        __( 'Dish Details', 'restaurantmenuwp' ),
        'rmwp_dish_meta_box',
        'rmwp_item',
        'side',
        'high'
    );
} );

function rmwp_dish_meta_box( WP_Post $post ): void {
    wp_nonce_field( 'rmwp_save_meta', 'rmwp_meta_nonce' );

    $fields = [
        'rmwp_price'     => [ 'label' => __( 'Price',       'restaurantmenuwp' ), 'type' => 'text',     'placeholder' => '$0.00' ],
        'rmwp_badge'     => [ 'label' => __( 'Badge',       'restaurantmenuwp' ), 'type' => 'text',     'placeholder' => 'e.g. Spicy, New, Vegan' ],
        'rmwp_calories'  => [ 'label' => __( 'Calories',    'restaurantmenuwp' ), 'type' => 'number',   'placeholder' => '0' ],
        'rmwp_allergens' => [ 'label' => __( 'Allergens',   'restaurantmenuwp' ), 'type' => 'text',     'placeholder' => 'Gluten, Dairy…' ],
        'rmwp_sort_order'=> [ 'label' => __( 'Sort Order',  'restaurantmenuwp' ), 'type' => 'number',   'placeholder' => '0' ],
    ];

    echo '<div class="rmwp-meta-fields">';
    foreach ( $fields as $key => $cfg ) {
        $value = esc_attr( get_post_meta( $post->ID, $key, true ) );
        printf(
            '<p><label for="%1$s"><strong>%2$s</strong></label>
            <input type="%3$s" id="%1$s" name="%1$s" value="%4$s" placeholder="%5$s" class="widefat" /></p>',
            esc_attr( $key ),
            esc_html( $cfg['label'] ),
            esc_attr( $cfg['type'] ),
            $value,
            esc_attr( $cfg['placeholder'] )
        );
    }

    // Featured checkbox
    $featured = get_post_meta( $post->ID, 'rmwp_is_featured', true );
    printf(
        '<p><label><input type="checkbox" name="rmwp_is_featured" value="1" %s /> <strong>%s</strong></label></p>',
        checked( $featured, '1', false ),
        esc_html__( 'Featured item', 'restaurantmenuwp' )
    );
    echo '</div>';
}

add_action( 'save_post_rmwp_item', function ( int $post_id ): void {

    if (
        ! isset( $_POST['rmwp_meta_nonce'] ) ||
        ! wp_verify_nonce( $_POST['rmwp_meta_nonce'], 'rmwp_save_meta' ) ||
        ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ||
        ! current_user_can( 'edit_post', $post_id )
    ) return;

    $string_fields = [ 'rmwp_price', 'rmwp_badge', 'rmwp_allergens' ];
    foreach ( $string_fields as $key ) {
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, sanitize_text_field( $_POST[ $key ] ) );
        }
    }

    $int_fields = [ 'rmwp_calories', 'rmwp_sort_order' ];
    foreach ( $int_fields as $key ) {
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, absint( $_POST[ $key ] ) );
        }
    }

    update_post_meta( $post_id, 'rmwp_is_featured', isset( $_POST['rmwp_is_featured'] ) ? '1' : '0' );
} );


/* ===============================================================
   5. PAGE TEMPLATE LOADER
   Loads template-parts/menu-page.php when the "Menu" page template
   is selected, regardless of the page slug.
=============================================================== */
add_filter( 'template_include', function ( string $template ): string {

    if ( is_page() ) {
        $tpl = get_post_meta( get_the_ID(), '_wp_page_template', true );
        if ( 'templates/menu-page.php' === $tpl ) {
            $custom = RMWP_DIR . '/templates/menu-page.php';
            if ( file_exists( $custom ) ) return $custom;
        }
    }

    return $template;
} );


/* ===============================================================
   6. HELPER — query menu items
=============================================================== */
function rmwp_get_items( array $args = [] ): array {

    $defaults = [
        'post_type'      => 'rmwp_item',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => [ 'meta_value_num' => 'ASC', 'title' => 'ASC' ],
        'meta_key'       => 'rmwp_sort_order',
    ];

    if ( ! empty( $args['category'] ) ) {
        $defaults['tax_query'] = [ [
            'taxonomy' => 'rmwp_category',
            'field'    => 'slug',
            'terms'    => (array) $args['category'],
        ] ];
        unset( $args['category'] );
    }

    return get_posts( wp_parse_args( $args, $defaults ) );
}


/* ===============================================================
   7. HELPER — get all menu sections (categories) in order
=============================================================== */
function rmwp_get_sections(): array {
    return get_terms( [
        'taxonomy'   => 'rmwp_category',
        'hide_empty' => true,
        'orderby'    => 'term_order',
    ] ) ?: [];
}


/* ===============================================================
   8. FLUSH REWRITE RULES on activation
=============================================================== */
add_action( 'after_switch_theme', function () {
    rmwp_register_post_type();
    flush_rewrite_rules();
} );
