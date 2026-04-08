<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The template for displaying Archive pages
 *
 * Used to display archive-type pages if nothing more specific matches a query.
 * For example, puts together date-based pages if no date.php file exists.
 *
 * If you'd like to further customize these archive views, you may create a
 * new template file for each specific one.
 *
 * @link http://codex.wordpress.org/Template_Hierarchy
 */

$avelux_sidebar_hidden = false;
$avelux_layout = 'classic';
$avelux_sidebar = $blog_class = '';

if ( function_exists('LTE') ) {

	$avelux_layout = lte_get_option( 'blog_layout' );

	$avelux_sidebar = lte_get_option( 'blog_list_sidebar' );

	if ( $avelux_layout != 'classic' ) {

		$blog_class = 'masonry';
	}
}

if ( !avelux_check_active_sidebar() ) {

	$avelux_sidebar_hidden = true;	
}

get_header();


?>
<div class="inner-page margin-default">
	<div class="row lte-sidebar-position-<?php echo esc_attr($avelux_sidebar); ?> centered">
        <div class="col-xl-8 col-lg-8 col-md-12 col-xs-12 lte-blog-wrap">
            <div class="blog blog-block layout-<?php echo esc_attr($avelux_layout); ?>">
				<?php

				if ( $wp_query->have_posts() ) :

	            	echo '<div class="row '.esc_attr($blog_class).'">';
					while ( $wp_query->have_posts() ) : the_post();

						// Showing classic blog without framework
						if ( !function_exists( 'LTE' ) ) {

							set_query_var( 'lte_display_excerpt', true );
							get_template_part( 'tmpl/content-post-one-col' );
						}
							else {

							set_query_var( 'avelux_layout', $avelux_layout );

							if ($avelux_layout == 'three-cols') {

								get_template_part( 'tmpl/content-post-three-cols' );
							}
								else
							if ($avelux_layout == 'two-cols') {

								get_template_part( 'tmpl/content-post-two-cols' );
							}
								else {

								set_query_var( 'lte_display_excerpt', true );
								get_template_part( 'tmpl/content-post-one-col' );
							}
						}

					endwhile;
					echo '</div>';
				else :
					// If no content, include the "No posts found" template.
					get_template_part( 'tmpl/content', 'none' );

				endif;

				?>
				<?php
				if ( have_posts() ) {

					avelux_paging_nav();
				}
	            ?>
	        </div>
	    </div>
	    <?php
	    if ( !$avelux_sidebar_hidden ) {

            	get_sidebar();
	    }
	    ?>
	</div>
</div>
<?php

get_footer();

