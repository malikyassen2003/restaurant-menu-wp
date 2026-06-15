<?php
/**
 * Registers the "Menu Item" custom post type and taxonomies.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'rmwp_register_post_type' );
function rmwp_register_post_type(): void {

    /* --- Post Type: rmwp_item ---------------------------------- */
    register_post_type( 'rmwp_item', [
        'labels' => [
            'name'               => __( 'Menu Items',          'restaurantmenuwp' ),
            'singular_name'      => __( 'Menu Item',           'restaurantmenuwp' ),
            'add_new_item'       => __( 'Add New Menu Item',   'restaurantmenuwp' ),
            'edit_item'          => __( 'Edit Menu Item',      'restaurantmenuwp' ),
            'new_item'           => __( 'New Menu Item',       'restaurantmenuwp' ),
            'view_item'          => __( 'View Menu Item',      'restaurantmenuwp' ),
            'search_items'       => __( 'Search Menu Items',   'restaurantmenuwp' ),
            'not_found'          => __( 'No menu items found', 'restaurantmenuwp' ),
            'menu_name'          => __( 'Restaurant Menu',     'restaurantmenuwp' ),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true,
        'menu_icon'           => 'dashicons-food',
        'supports'            => [ 'title', 'editor', 'thumbnail', 'custom-fields' ],
        'taxonomies'          => [ 'rmwp_category', 'rmwp_tag' ],
        'rest_base'           => 'rmwp-items',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
    ] );

    /* --- Taxonomy: rmwp_category ------------------------------- */
    register_taxonomy( 'rmwp_category', 'rmwp_item', [
        'labels' => [
            'name'          => __( 'Menu Categories', 'restaurantmenuwp' ),
            'singular_name' => __( 'Menu Category',  'restaurantmenuwp' ),
            'add_new_item'  => __( 'Add Category',   'restaurantmenuwp' ),
        ],
        'hierarchical'  => true,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'rest_base'     => 'rmwp-categories',
    ] );

    /* --- Taxonomy: rmwp_tag ------------------------------------ */
    register_taxonomy( 'rmwp_tag', 'rmwp_item', [
        'labels' => [
            'name'          => __( 'Menu Tags', 'restaurantmenuwp' ),
            'singular_name' => __( 'Menu Tag',  'restaurantmenuwp' ),
        ],
        'hierarchical'  => false,
        'show_ui'       => true,
        'show_in_rest'  => true,
        'rest_base'     => 'rmwp-tags',
    ] );

    /* --- Register custom meta fields --------------------------- */
    $meta_fields = [
        'rmwp_price'       => [ 'type' => 'string',  'description' => 'Item price'           ],
        'rmwp_badge'       => [ 'type' => 'string',  'description' => 'Badge label (e.g. New, Spicy)' ],
        'rmwp_calories'    => [ 'type' => 'integer', 'description' => 'Calorie count'         ],
        'rmwp_is_featured' => [ 'type' => 'boolean', 'description' => 'Featured item flag'   ],
        'rmwp_allergens'   => [ 'type' => 'string',  'description' => 'Comma-separated allergens' ],
        'rmwp_sort_order'  => [ 'type' => 'integer', 'description' => 'Manual sort order'    ],
    ];

    foreach ( $meta_fields as $key => $args ) {
        register_post_meta( 'rmwp_item', $key, array_merge( [
            'single'        => true,
            'show_in_rest'  => true,
            'auth_callback' => fn() => current_user_can( 'edit_posts' ),
        ], $args ) );
    }
}
