<?php
/**
 * Custom REST API endpoints for RestaurantMenuWP.
 *
 * GET /wp-json/rmwp/v1/menu          — all published items
 * GET /wp-json/rmwp/v1/menu?category=starters — filtered by category slug
 * GET /wp-json/rmwp/v1/categories    — all menu categories
 */

defined( 'ABSPATH' ) || exit;

add_action( 'rest_api_init', 'rmwp_register_rest_routes' );
function rmwp_register_rest_routes(): void {

    register_rest_route( 'rmwp/v1', '/menu', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'rmwp_rest_get_menu',
        'permission_callback' => '__return_true',
        'args'                => [
            'category' => [
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_title',
            ],
            'category_id' => [
                'type'              => 'integer',
                'sanitize_callback' => 'absint',
            ],
            'per_page' => [
                'type'    => 'integer',
                'default' => 100,
            ],
        ],
    ] );

    register_rest_route( 'rmwp/v1', '/categories', [
        'methods'             => WP_REST_Server::READABLE,
        'callback'            => 'rmwp_rest_get_categories',
        'permission_callback' => '__return_true',
    ] );
}

function rmwp_rest_get_menu( WP_REST_Request $request ): WP_REST_Response|WP_Error {

    $query_args = [
        'post_type'      => 'rmwp_item',
        'posts_per_page' => $request->get_param( 'per_page' ),
        'post_status'    => 'publish',
        'orderby'        => 'meta_value_num',
        'meta_key'       => 'rmwp_sort_order',
        'order'          => 'ASC',
    ];

    $cat_id   = $request->get_param( 'category_id' );
    $cat_slug = $request->get_param( 'category' );

    if ( $cat_id ) {
        $query_args['tax_query'] = [ [
            'taxonomy' => 'rmwp_category',
            'field'    => 'term_id',
            'terms'    => $cat_id,
        ] ];
    } elseif ( $cat_slug ) {
        $query_args['tax_query'] = [ [
            'taxonomy' => 'rmwp_category',
            'field'    => 'slug',
            'terms'    => $cat_slug,
        ] ];
    }

    $posts = get_posts( $query_args );
    $data  = [];

    foreach ( $posts as $post ) {
        $img_id  = get_post_thumbnail_id( $post->ID );
        $data[]  = [
            'id'          => $post->ID,
            'name'        => get_the_title( $post ),
            'description' => wp_trim_words( get_the_content( null, false, $post ), 30 ),
            'price'       => get_post_meta( $post->ID, 'rmwp_price',       true ),
            'badge'       => get_post_meta( $post->ID, 'rmwp_badge',       true ),
            'calories'    => (int) get_post_meta( $post->ID, 'rmwp_calories', true ),
            'featured'    => (bool) get_post_meta( $post->ID, 'rmwp_is_featured', true ),
            'allergens'   => get_post_meta( $post->ID, 'rmwp_allergens',   true ),
            'sort_order'  => (int) get_post_meta( $post->ID, 'rmwp_sort_order', true ),
            'image'       => $img_id ? wp_get_attachment_image_url( $img_id, 'medium' ) : null,
            'categories'  => wp_get_object_terms( $post->ID, 'rmwp_category', [ 'fields' => 'slugs' ] ),
        ];
    }

    return new WP_REST_Response( $data, 200 );
}

function rmwp_rest_get_categories(): WP_REST_Response {
    $terms = get_terms( [
        'taxonomy'   => 'rmwp_category',
        'hide_empty' => true,
        'orderby'    => 'term_order',
    ] );

    $data = [];
    foreach ( $terms as $term ) {
        $data[] = [
            'id'    => $term->term_id,
            'name'  => $term->name,
            'slug'  => $term->slug,
            'count' => $term->count,
        ];
    }

    return new WP_REST_Response( $data, 200 );
}
