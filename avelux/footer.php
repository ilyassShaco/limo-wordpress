<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The template for displaying the footer
 */
    do_action( 'avelux_wrapper_close' );
    do_action('avelux_content_close');
    
    if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) {

        avelux_the_subscribe_block();

        do_action('avelux_footer_open');

            avelux_the_before_footer();

            /* Footer widgets area */
            avelux_the_footer_block();

            /* Copyright */
            avelux_the_copyrights_section();

        do_action('avelux_footer_close');
    }

    if ( function_exists('LTE') AND !empty(lte_get_option('body-cursor')) AND lte_get_option('body-cursor') == 'enabled' ) {

        echo '<div class="lte-hover-cursor lte-hover-cursor-circle"></div>';
        echo '<div class="lte-hover-cursor lte-hover-cursor-dot"></div>';
    }

    wp_footer();
?>
</body>
</html>
