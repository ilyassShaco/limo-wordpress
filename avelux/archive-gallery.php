<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Gallery page
 */

// Getting gallery layout
if ( function_exists( 'LTE' ) ) {

	$avelux_layout = lte_get_meta( 'gallery-layout', $wp_query->get_queried_object_id() );
	if ( empty($avelux_layout) ) $avelux_layout = lte_get_option( 'gallery_layout' );
}
?>
<?php get_header(); ?>

<div class="gallery-page inner-page masonry_ margin-default gallery-<?php echo esc_attr( $avelux_layout ); ?>">
	<div class="row">

		<?php
			if ( get_query_var( 'paged' ) ) {

				$paged = get_query_var( 'paged' );
			} elseif ( get_query_var( 'page' ) ) {

				$paged = get_query_var( 'page' );
			} else {

				$paged = 1;
			}

			$wp_query = new WP_Query( array(
				'post_type' => 'gallery',
				'paged' => (int) $paged,
			) );


			if ( ! empty($avelux_layout) && $avelux_layout == 'col-3' ) {

				$avelux_grid = 3;  
			}
				elseif ( ! empty($avelux_layout) && $avelux_layout == 'col-4' ) {

				$avelux_grid = 4;
			}
				else {

				$avelux_grid = 2;
			}

			set_query_var( 'avelux_gallery_grid', $avelux_grid );

			if ( $wp_query->have_posts() ) :
				while ( $wp_query->have_posts() ) : 

					$wp_query->the_post();

					get_template_part( 'tmpl/content', 'lte-gallery' );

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
<?php get_footer(); ?>
