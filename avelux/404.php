<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The template for displaying 404 pages (Not Found)
 */

add_filter ('avelux_copyright_layout', function() { return 'default'; });
add_filter ('avelux_pageheader_layout', function() { return 'narrow'; } );


get_header();


?>
<section class="page-404 page-404-default">
	<div class="container">
		<div class="center">				
			<?php
				if ( function_exists('LTE') ) {

					$image = lte_get_option( '404-img' );
					if ( !empty($image))  {

						echo wp_get_attachment_image($image['id'], 'full');
					}
				}
			?>
			<div class="heading heading-large color-main">
				<h4><?php echo esc_html__( 'Oops! This page does not exist or has been removed.', 'avelux' ) ?></h4>
			</div>
			
			<div class="lte-empty-space"></div>
			<a href="<?php echo esc_url( home_url( '/' ) ) ?>" class="lte-btn btn-lg btn-main color-hover-black align-center"><span class="lte-btn-inner"><span class="lte-btn-before"></span><?php echo esc_html__( 'Home Page', 'avelux' ) ?><span class="lte-btn-after"></span></span></a>
		</div>
	</div>
</section>				
<?php

get_footer();

