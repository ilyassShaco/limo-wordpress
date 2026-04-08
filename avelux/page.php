<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The template for displaying all text pages
 *
 * This is the template that displays all pages by default.
 *
 */

$sidebar_layout = 'hidden';
$margin_layout = 'margin-default';
$wrapper_class = 'col-xl-12 col-xs-12';

if ( function_exists( 'LTE' ) ) {

	$sidebar_layout = lte_get_meta( 'sidebar-layout', $wp_query->get_queried_object_id() );
	$margin_layout = lte_get_meta( 'margin-layout', $wp_query->get_queried_object_id() );

	add_filter ('avelux_current_scheme', function() {

		global $wp_query;	

		$current_scheme = lte_get_meta( 'color-scheme', $wp_query->get_queried_object_id() );

		if ($current_scheme == 'default') {

			$current_scheme = -1; 
		}

		return $current_scheme; 
	} );

	$current_page_template = get_page_template_slug();

	if ( !empty($current_page_template) ) {

		$current_page_template = explode('/', $current_page_template);
		if ( !empty( $current_page_template ) AND $current_page_template[1] == 'full-width.php' ) {

			$wrapper_class = 'col-xl-12 col-xs-12';
			remove_action( 'avelux_wrapper_open', 'avelux_wrapper_open' );
			remove_action( 'avelux_wrapper_close', 'avelux_wrapper_close' );

			$sidebar_layout = 'hidden';
		}
	}
}

if ( !avelux_check_active_sidebar() OR avelux_is_wc('cart') OR avelux_is_wc('checkout') ) {

	$sidebar_layout = 'hidden';	
}

if ( empty($margin_layout) OR $margin_layout == 'margin-' OR $margin_layout == 'default' ) {

	$margin_layout = 'margin-default';
}

$wrapper_parent_class = [];
if ( $sidebar_layout != 'hidden' ) $wrapper_parent_class[] = 'hasSidebar';
$wrapper_parent_class[] = $margin_layout;

get_header(); ?>

	<!-- Content -->
	<div class="lte-text-page <?php echo esc_attr(implode(' ',$wrapper_parent_class)); ?>">
        <div class="row centered">
        	<?php if ( $sidebar_layout == 'left' ): ?>
        		<?php get_sidebar(); ?>
			<?php endif; ?>
            <div class="<?php if ( empty($sidebar_layout) OR $sidebar_layout == 'hidden' OR $sidebar_layout == 'disabled' ) { echo 'col-xl-12 col-xs-12'; } else { echo 'col-xl-9 col-lg-8 col-md-12'; } ?>">
				<?php
				while ( have_posts() ) : 

					the_post();

					get_template_part( 'tmpl/content', 'page' );

					if ( comments_open() || get_comments_number() ) {
						
						comments_template();
					}
				endwhile;
				?>
            </div>
        	<?php if ( $sidebar_layout == 'right' ): ?>
        		<?php get_sidebar(); ?>
			<?php endif; ?>        
        </div>
	</div>

<?php

get_footer();
