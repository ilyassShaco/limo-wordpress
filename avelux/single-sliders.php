<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for displaying sliders preview
 * Slider preview uses full-width page without any elements
 */

add_filter('avelux_navbar_layout', function() { return 'disabled'; } );
add_filter('avelux_pageheader_layout', function() { return 'disabled'; } );
add_filter('avelux_copyright_layout', function() { return 'disabled'; } );

remove_action( 'avelux_wrapper_open', 'avelux_wrapper_open' );
remove_action( 'avelux_wrapper_close', 'avelux_wrapper_close' );

if ( function_exists( 'LTE' ) ) {

	add_filter ('avelux_current_scheme', function() {
		global $wp_query;	

		$current_page_scheme = lte_get_meta( 'color-scheme', $wp_query->get_queried_object_id() );
		if ($current_page_scheme == 'default') {

			$current_page_scheme = 1; 
		}
		return $current_page_scheme; 
	} );
}

get_header();

?>
<div class="lte-text-page lte-slider-preview">
	<?php
	while ( have_posts() ) : 

		the_post();

		get_template_part( 'tmpl/content', 'page' );

	endwhile;
	?>
</div>
<?php

get_footer();
