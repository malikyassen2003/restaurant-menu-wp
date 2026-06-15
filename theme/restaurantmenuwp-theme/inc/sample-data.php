<?php
/**
 * RestaurantMenuWP — Sample Data Seeder
 *
 * Run via WP-CLI:
 *   wp eval-file wp-content/themes/restaurantmenuwp/inc/sample-data.php
 *
 * This creates demo menu sections + dishes so you can see the
 * menu page template working immediately after theme activation.
 */

defined( 'ABSPATH' ) || exit;

$sections = [
    'starters' => [
        'name'  => 'Starters',
        'items' => [
            [
                'title'    => 'Bruschetta al Pomodoro',
                'excerpt'  => 'Toasted sourdough, heirloom tomato, fresh basil, extra-virgin olive oil.',
                'price'    => '$9.50',
                'badge'    => 'Vegan',
                'calories' => 210,
                'order'    => 1,
                'featured' => false,
            ],
            [
                'title'    => 'Burrata & Prosciutto',
                'excerpt'  => 'Creamy burrata, aged prosciutto di Parma, truffle honey, fig jam, toasted pine nuts.',
                'price'    => '$14.00',
                'badge'    => "Chef's Pick",
                'calories' => 380,
                'order'    => 2,
                'featured' => true,
            ],
            [
                'title'    => 'Zuppa del Giorno',
                'excerpt'  => "Chef's daily soup served with warm artisan bread and cultured butter.",
                'price'    => '$7.50',
                'badge'    => '',
                'calories' => 190,
                'order'    => 3,
                'featured' => false,
            ],
            [
                'title'    => 'Salmone Gravlax',
                'excerpt'  => 'House-cured salmon, crème fraîche, capers, pickled shallots, dill, rye cracker.',
                'price'    => '$13.00',
                'badge'    => 'New',
                'calories' => 295,
                'order'    => 4,
                'featured' => false,
            ],
        ],
    ],
    'mains' => [
        'name'  => 'Mains',
        'items' => [
            [
                'title'    => 'Tagliatelle al Ragù',
                'excerpt'  => 'Slow-braised beef ragù, fresh egg pasta, Parmigiano Reggiano, fresh basil oil.',
                'price'    => '$19.50',
                'badge'    => '',
                'calories' => 640,
                'order'    => 1,
                'featured' => true,
            ],
            [
                'title'    => 'Branzino al Forno',
                'excerpt'  => 'Whole roasted sea bass, lemon, capers, cherry tomatoes, Taggiasca olives, caperberries.',
                'price'    => '$28.00',
                'badge'    => 'Seasonal',
                'calories' => 480,
                'order'    => 2,
                'featured' => false,
            ],
            [
                'title'    => 'Risotto ai Funghi Porcini',
                'excerpt'  => 'Wild porcini mushroom risotto, aged Parmigiano, white truffle oil, crispy sage.',
                'price'    => '$22.00',
                'badge'    => 'Vegetarian',
                'calories' => 560,
                'order'    => 3,
                'featured' => false,
            ],
            [
                'title'    => 'Bistecca alla Fiorentina',
                'excerpt'  => '400g T-bone, wood-fired, rosemary roasted potatoes, salsa verde, rocket.',
                'price'    => '$44.00',
                'badge'    => 'Signature',
                'calories' => 820,
                'order'    => 4,
                'featured' => true,
            ],
        ],
    ],
    'desserts' => [
        'name'  => 'Desserts',
        'items' => [
            [
                'title'    => 'Tiramisù Classico',
                'excerpt'  => 'Mascarpone, Savoiardi, double espresso, dark cocoa. Made fresh every morning.',
                'price'    => '$8.50',
                'badge'    => 'House Fave',
                'calories' => 410,
                'order'    => 1,
                'featured' => false,
            ],
            [
                'title'    => 'Panna Cotta al Limone',
                'excerpt'  => 'Silky lemon panna cotta, raspberry coulis, candied lemon zest, mint.',
                'price'    => '$7.00',
                'badge'    => '',
                'calories' => 290,
                'order'    => 2,
                'featured' => false,
            ],
            [
                'title'    => 'Tortino al Cioccolato',
                'excerpt'  => 'Warm dark chocolate fondant, salted caramel, vanilla bean gelato.',
                'price'    => '$9.00',
                'badge'    => 'New',
                'calories' => 520,
                'order'    => 3,
                'featured' => true,
            ],
        ],
    ],
    'drinks' => [
        'name'  => 'Drinks',
        'items' => [
            [
                'title'    => 'Aperol Spritz',
                'excerpt'  => 'Aperol, Prosecco, soda water, orange slice.',
                'price'    => '$11.00',
                'badge'    => '',
                'calories' => 175,
                'order'    => 1,
                'featured' => false,
            ],
            [
                'title'    => 'Limonata Artigianale',
                'excerpt'  => 'Fresh-pressed Amalfi lemon, sparkling water, mint, elderflower syrup.',
                'price'    => '$6.50',
                'badge'    => 'Non-alcoholic',
                'calories' => 95,
                'order'    => 2,
                'featured' => false,
            ],
        ],
    ],
];

$created_sections = 0;
$created_items    = 0;

foreach ( $sections as $slug => $section ) {

    // Create or retrieve the taxonomy term
    $term = term_exists( $slug, 'rmwp_category' );
    if ( ! $term ) {
        $term = wp_insert_term( $section['name'], 'rmwp_category', [ 'slug' => $slug ] );
    }
    if ( is_wp_error( $term ) ) {
        WP_CLI::warning( "Could not create section '{$section['name']}': " . $term->get_error_message() );
        continue;
    }

    $term_id = is_array( $term ) ? $term['term_id'] : $term;
    $created_sections++;

    foreach ( $section['items'] as $dish ) {

        // Skip if already exists (by title)
        $existing = get_page_by_title( $dish['title'], OBJECT, 'rmwp_item' );
        if ( $existing ) {
            WP_CLI::log( "  ↳ Skipping (exists): {$dish['title']}" );
            continue;
        }

        $post_id = wp_insert_post( [
            'post_type'    => 'rmwp_item',
            'post_status'  => 'publish',
            'post_title'   => $dish['title'],
            'post_excerpt' => $dish['excerpt'],
        ], true );

        if ( is_wp_error( $post_id ) ) {
            WP_CLI::warning( "  ✗ Failed: {$dish['title']}" );
            continue;
        }

        wp_set_object_terms( $post_id, $term_id, 'rmwp_category' );
        update_post_meta( $post_id, 'rmwp_price',       $dish['price'] );
        update_post_meta( $post_id, 'rmwp_badge',       $dish['badge'] );
        update_post_meta( $post_id, 'rmwp_calories',    $dish['calories'] );
        update_post_meta( $post_id, 'rmwp_is_featured', $dish['featured'] ? '1' : '0' );
        update_post_meta( $post_id, 'rmwp_sort_order',  $dish['order'] );

        $created_items++;
        WP_CLI::success( "  ✓ Created: {$dish['title']}" );
    }
}

WP_CLI::success( "Done. Created {$created_sections} sections and {$created_items} menu items." );
