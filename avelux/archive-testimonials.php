<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Testimonials page
 */

remove_action( 'avelux_wrapper_open', 'avelux_wrapper_open' );
remove_action( 'avelux_wrapper_close', 'avelux_wrapper_close' );

get_header();


?>
<div class="inner-page margin-default">
<?php

while ( have_posts() ) {

	the_post();
	the_content();

}
?>
<div class="container">
	<div class="lte-testimonials-list lte-testimonials-inner row masonry">
		<?php

		if ( get_query_var( 'paged' ) ) {
			$paged = get_query_var( 'paged' );
		}
			elseif ( get_query_var( 'page' ) ) { $paged = get_query_var( 'page' );
		}
			else {

			$paged = 1;
		}

		$wp_query = new WP_Query( array(
			'post_type' => 'testimonials',
			'paged' => (int) $paged,
		) );

		if ( $wp_query->have_posts() ) :
			while ( $wp_query->have_posts() ) : $wp_query->the_post();

				echo '<div class="col-lg-6 item">';
					get_template_part( 'tmpl/content', 'testimonials' );
				echo '</div>';

			endwhile;
		else :
			// If no content, include the "No posts found" template.
			get_template_part( 'tmpl/content', 'none' );
		endif;
		?>        
	</div>  
	<?php
	if ( have_posts() ) {

		avelux_paging_nav();
	}

	?>     
</div>
</div>

<?php get_footer(); ?>
