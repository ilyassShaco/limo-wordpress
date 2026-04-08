<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Video Post Format
 */

$post_class = '';
$display_excerpt = 'visible';

$avelux_layout = get_query_var( 'avelux_layout' );

if ( function_exists( 'LTE' ) ) {

	$video_length = lte_get_meta('video-length');
}	

?>
<article <?php post_class( esc_attr($post_class) ); ?>>	
	<?php
	if ( has_post_thumbnail() ) {

		$avelux_photo_class = 'lte-photo lte-video-popup swipebox';

		echo '<div class="lte-wrapper">';
		    echo '<a href="'.esc_url(avelux_find_http(get_the_content())).'" class="'.esc_attr($avelux_photo_class).'">';

				the_post_thumbnail('full');
				
			    echo '<span class="lte-icon-video">';
			    
			    	if ( !empty($video_length) ) {

			    		echo '<span>'.esc_html($video_length).'</span>';
			    	}  

			    echo '</span>';

		    echo '</a>';
		echo '</div>';
	}
		else {

		if ( !empty(wp_oembed_get(avelux_find_http(get_the_content()))) ) {

			echo '<div class="lte-wrapper">';
				echo wp_oembed_get(avelux_find_http(get_the_content()));	
			echo '</div>';
		}
	}

	$display_excerpt_q = get_query_var( 'lte_display_excerpt' );
	if ( isset($display_excerpt_q) AND $display_excerpt_q === true ) {

		$display_excerpt = 'visible';
	}

	?>
    <div class="lte-description"> 
   	
        <a href="<?php echo esc_url( get_the_permalink() ); ?>" class="lte-header"><h3><?php the_title(); ?></h3></a>
		<?php

			$display_excerpt_q = get_query_var( 'lte_display_excerpt' );

			if ( !empty($display_excerpt_q) OR $display_excerpt_q === false ) {

				if ( $display_excerpt_q === true  ) {

					$display_excerpt = 'visible';
				}
					else {

					$display_excerpt = 'hidden';
				}
			}

			if ( !empty( $display_excerpt ) AND $display_excerpt == 'visible' ) {
	    		
	    		echo '<div class="lte-excerpt">';

					set_query_var( 'avelux_excerpt_activity', 'enable' );

					avelux_the_excerpt( get_the_content() );

				    set_query_var( 'avelux_excerpt_activity', 'disable' );

			    echo '</div>';
			}

		?>			
	    <?php 

			if ( get_post_type() !== 'product' ) {

				echo '<span class="lte-date-top">';
					avelux_the_blog_date();
				echo '</span>';
			}

	    ?>    				
    </div>        
</article>