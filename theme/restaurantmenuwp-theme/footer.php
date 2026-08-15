<footer class="rmwp-footer" role="contentinfo">
    <div class="rmwp-footer__inner rmwp-container">

        <div class="rmwp-footer__brand">
            <span class="rmwp-footer__name"><?php bloginfo( 'name' ); ?></span>
            <p class="rmwp-footer__tagline"><?php bloginfo( 'description' ); ?></p>
        </div>

        <?php if ( has_nav_menu( 'footer' ) ) : ?>
        <nav class="rmwp-footer__nav" aria-label="<?php esc_attr_e( 'Footer menu', 'restaurantmenuwp' ); ?>">
            <?php wp_nav_menu( [
                'theme_location' => 'footer',
                'menu_class'     => 'rmwp-footer__list',
                'container'      => false,
                'fallback_cb'    => false,
                'depth'          => 1,
            ] ); ?>
        </nav>
        <?php endif; ?>

        <p class="rmwp-footer__copy">
            &copy; <?php echo esc_html( date( 'Y' ) ); ?>
            <?php bloginfo( 'name' ); ?>.
            <?php esc_html_e( 'All rights reserved.', 'restaurantmenuwp' ); ?>
        </p>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
