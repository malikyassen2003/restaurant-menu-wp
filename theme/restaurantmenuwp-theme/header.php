<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'restaurantmenuwp' ); ?></a>

<header class="rmwp-header" role="banner">
    <div class="rmwp-header__inner rmwp-container">

        <!-- Logo / Site name -->
        <div class="rmwp-header__brand">
            <?php if ( has_custom_logo() ) :
                the_custom_logo();
            else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="rmwp-header__site-name" rel="home">
                    <?php bloginfo( 'name' ); ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Primary navigation -->
        <nav class="rmwp-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'restaurantmenuwp' ); ?>">
            <?php wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_class'     => 'rmwp-nav__list',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 2,
            ] ); ?>
        </nav>

        <!-- Mobile hamburger -->
        <button class="rmwp-hamburger" aria-controls="site-navigation" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'restaurantmenuwp' ); ?>">
            <span class="rmwp-hamburger__bar"></span>
            <span class="rmwp-hamburger__bar"></span>
            <span class="rmwp-hamburger__bar"></span>
        </button>

    </div>
</header>
