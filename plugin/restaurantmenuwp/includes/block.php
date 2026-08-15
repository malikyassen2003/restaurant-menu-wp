<?php
/**
 * Registers the RestaurantMenuWP Gutenberg block (server-side rendered).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'rmwp_register_block' );
function rmwp_register_block(): void {

    if ( ! function_exists( 'register_block_type' ) ) {
        return;
    }

    wp_register_script(
        'rmwp-block-editor',
        RMWP_PLUGIN_URL . 'build/block.js',
        [ 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n', 'wp-block-editor' ],
        RMWP_VERSION,
        true
    );

    register_block_type( 'restaurantmenuwp/menu', [
        'editor_script'   => 'rmwp-block-editor',
        'render_callback' => 'rmwp_render_block',
        'attributes'      => rmwp_block_attributes(),
    ] );
}

/**
 * Block attribute schema — synced with block.js InspectorControls.
 */
function rmwp_block_attributes(): array {
    return [
        'categoryId'   => [ 'type' => 'integer', 'default' => 0      ],
        'columns'      => [ 'type' => 'integer', 'default' => 2       ],
        'showImage'    => [ 'type' => 'boolean', 'default' => true     ],
        'showBadge'    => [ 'type' => 'boolean', 'default' => true     ],
        'showCalories' => [ 'type' => 'boolean', 'default' => false    ],
        'accentColor'  => [ 'type' => 'string',  'default' => '#8E29FF'],
        'layout'       => [ 'type' => 'string',  'default' => 'grid'   ],
        'title'        => [ 'type' => 'string',  'default' => ''       ],
    ];
}

/**
 * Server-side render callback — outputs the same HTML as the shortcode.
 */
function rmwp_render_block( array $attrs ): string {
    return rmwp_render_menu( $attrs );
}
