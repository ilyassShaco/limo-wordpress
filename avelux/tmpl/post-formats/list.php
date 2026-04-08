<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The default template for displaying standard post format
 */

$post_class = '';
$display_excerpt = 'hidden';
$display_button = 'hidden';
$showCats = true;

$avelux_layout = get_query_var( 'avelux_layout' );

if ( $avelux_layout != 'posts' ) {

	$display_button = 'hidden';
}


if ( empty( $gallery_files ) AND !has_post_thumbnail() ) {

	$post_class .= 'lte-background-no-img';
}

?>
<article <?php post_class( esc_attr($post_class) ); ?>>
	<?php 

		if ( function_exists( 'LTE' ) AND get_post_format() == 'gallery' ) {

			$gallery_files = lte_get_meta('gallery');
		}	

		if ( !empty( $gallery_files ) AND function_exists('lte_swiper_get_the_container') ) {

			$atts['swiper_arrows'] = 'sides-tiny';
			$atts['swiper_autoplay'] = lte_get_option( 'blog_gallery_autoplay' );
		
			echo lte_swiper_get_the_container('lte-post-gallery', $atts, '', ' id="lte-slide-'.get_the_ID().'" ');
				echo '<div class="swiper-wrapper">';

				foreach ( $gallery_files as $item ) {

					echo '<a href="'.esc_url(get_the_permalink()).'" class="swiper-slide">';
						echo wp_get_attachment_image( $item['attachment_id'], 'full' );
					echo '</a>';
				}

				echo '</div>
				</div>
			</div>';
		}
			else
		if ( has_post_thumbnail() ) {

			$avelux_photo_class = 'lte-photo';
        	
        	$ratio = 'horizontal';

			$avelux_image_src = wp_get_attachment_image_src( get_post_thumbnail_id( get_The_ID()), 'full' );

			if ($avelux_image_src[2] > $avelux_image_src[1]) {

				$avelux_photo_class .= ' vertical';
				$ratio = 'vertical';
			}
			
		    echo '<a href="'.esc_url(get_the_permalink()).'" class="'.esc_attr($avelux_photo_class).'" aria-label="'.esc_attr(get_the_title()).'">';


		    	if ( empty($avelux_layout) OR $avelux_layout == 'classic' OR $avelux_layout == 'posts-large'  ) {

		    		the_post_thumbnail('full');
		    	}
		    		else
		    	if ( $avelux_layout == 'posts-left'  ) {	    	

		    		the_post_thumbnail('avelux-partners');
		    	}	    	
		    		else
		    	if ( $avelux_layout == 'featured'  ) {

		    		the_post_thumbnail('avelux-blog');
		    	}	    	
		    		else {

		    		$thumb_size = get_query_var( 'lte_blog_thumb' );
		    		if ( !empty($thumb_size) ) {

	    				the_post_thumbnail($thumb_size);
		    		}
		    			else {

	    				the_post_thumbnail('avelux-blog-square');
	    			}
	    		}

	    		echo '<span class="lte-photo-overlay"></span>';



		    echo '</a>';
		}
			else {

        	$display_excerpt = 'hidden';
		}

		if ( empty($avelux_layout) OR $avelux_layout == 'classic' OR !has_post_thumbnail() ) {

			$display_excerpt = 'visible';
		}



	?> 	
	<?php 

    ?>  	
    <div class="lte-description"> 
		<?php

			if ( !empty($showCats) ) {

				avelux_get_the_cats_archive();
			}		
		
    	?>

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

			if ( !empty( $display_excerpt ) AND $display_excerpt == 'visible' AND !empty(avelux_get_the_excerpt( get_the_content() )) ) {
	    		
	    		echo '<div class="lte-excerpt">';

					set_query_var( 'avelux_excerpt_activity', 'enable' );

					avelux_the_excerpt( get_the_content() );

				    set_query_var( 'avelux_excerpt_activity', 'disable' );

			    echo '</div>';
			}

			if ( $display_button == 'visible') {

				echo '<div class="lte-more-wrap"><span class="lte-btn-wrap">
						<a href="'. esc_url( get_the_permalink() ) .'" class="lte-more-link">
						'. esc_html__('Read more', 'avelux') .'</a></span></div>';
			}

			
			if ( get_post_type() !== 'product' ) {

				avelux_the_post_info();
			}	

		?>
    </div>    
</article>