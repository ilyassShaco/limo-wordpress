<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for displaying sections preview
 * Peview uses full-width page without any elements
 */

add_filter('avelux_navbar_layout', function() { return 'disabled'; } );
add_filter('avelux_pageheader_layout', function() { return 'disabled'; } );
add_filter('avelux_footer_cols_num', function() { return 0; } );
add_filter('avelux_copyright_layout', function() { return 'disabled'; } );

remove_action( 'avelux_wrapper_open', 'avelux_wrapper_open' );
remove_action( 'avelux_wrapper_close', 'avelux_wrapper_close' );

get_header();

?>
<div class="lte-text-page lte-sections-block">
	<?php
	while ( have_posts() ) : 

		the_post();

		get_template_part( 'tmpl/content', 'page' );

	endwhile;
	?>
</div>
<?php

get_footer();