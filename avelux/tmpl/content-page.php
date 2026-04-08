<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The template used for displaying page content
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="lte-entry-content clearfix">
		<?php

			the_content();
			
			wp_link_pages( array(
				'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'avelux' ) . '</span>',
				'after'       => '</div>',
				'link_before' => '<span>',
				'link_after'  => '</span>',
			) );
			
		?>
	</div>
</article>
