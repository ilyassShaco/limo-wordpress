<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for team inner
 */

remove_action( 'avelux_wrapper_open', 'avelux_wrapper_open' );
remove_action( 'avelux_wrapper_close', 'avelux_wrapper_close' );

get_header();


?>
<div class="lte-team-full lte-text-page inner-page margin-default">
	<?php
		if ( $wp_query->have_posts() ) :
			while ( $wp_query->have_posts() ) : $wp_query->the_post();

				the_content();

			endwhile;
		else :
			// If no content, include the "No posts found" template.
			get_template_part( 'tmpl/content', 'none' );
		endif;
	?>
</div>
<?php

get_footer();

