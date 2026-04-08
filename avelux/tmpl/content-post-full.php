<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Full blog post
 */

if ( function_exists( 'LTE' ) ) {

	$gallery_files = lte_get_meta( 'gallery', $wp_query->get_queried_object_id());
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="lte-entry-content clearfix">
	<?php
		if ( !empty( $gallery_files ) AND function_exists('lte_swiper_get_the_container') ) {

			$atts['swiper_arrows'] = 'sides';
			$atts['swiper_autoplay'] = lte_get_option( 'blog_gallery_autoplay' );
		
			echo lte_swiper_get_the_container('lte-post-gallery', $atts, '', ' id="lte-slide-'.get_the_ID().'" ');
			echo '<div class="swiper-wrapper">';

			foreach ( $gallery_files as $item ) {

				echo '<a href="'.esc_url(get_the_permalink()).'" class="swiper-slide">';
					echo wp_get_attachment_image( $item['attachment_id'], 'avelux-post' );
				echo '</a>';
			}

			echo '</div>
			</div>
			</div>';
		}
			else	
		if ( has_post_thumbnail() ) {

			echo '<div class="image">';
				
				the_post_thumbnail( 'avelux-post' );

			echo '</div>';
		}
	?>
    <div class="blog-info blog-info-post-top">
		<?php

            echo '<div class="blog-info-left">';

				avelux_get_the_post_headline('inner');

            echo '</div>';

            echo '<div class="blog-info-right">';

            	avelux_the_post_info('inner');

            echo '</div>';

        ?>
    </div>	
    <div class="lte-description">
        <div class="text lte-text-page clearfix">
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
    </div>	    
    <div class="clearfix"></div>
    <?php if ( has_tag() OR shortcode_exists('lte-share-icons') OR (in_array( 'category', get_object_taxonomies( get_post_type() ) ) && avelux_categorized_blog() && sizeof(get_the_category()) > 3 )) : ?>
    <div class="blog-info-post-bottom">
		<?php
			if ( has_tag() OR shortcode_exists('lte-share-icons') ) {

				$tags_many_class = '';
				if ( has_tag() AND sizeof( wp_get_post_tags( get_The_ID() ) ) > 3 ) {

					$tags_many_class = ' tags-many-wrapper';
				}

				echo '<div class="tags-line'.esc_attr($tags_many_class).'">';

					echo '<div class="tags-line-left">';
					
						if ( has_tag() AND sizeof( wp_get_post_tags( get_The_ID() ) ) <= 3 ) {

							echo '<span class="lte-tags">';
								echo '<span class="tags-header">'.esc_html__( 'Tags:', 'avelux' ).'</span>';
								the_tags( '<span class="tags-short">', '', '</span>' );
							echo '</span>';
						}		
							else
						if ( has_tag() AND sizeof( wp_get_post_tags( get_The_ID() ) ) > 3 ) {
							
							echo '<span class="lte-tags tags-many">';
								the_tags( '<span class="tags-short">', '', '</span>' );
							echo '</span>';
						}	

					echo '</div>';
					echo '<div class="tags-line-right">';

						if ( shortcode_exists('lte-share-icons') ) {

							echo do_shortcode( '[lte-share-icons header="'.esc_html__( 'Share', 'avelux' ).'"]' );
						}

					echo '</div>';

				echo '</div>';
			}

			if ( in_array( 'category', get_object_taxonomies( get_post_type() ) ) && avelux_categorized_blog() && sizeof(get_the_category()) > 3 ) {

				echo '<div class="lte-cats cats-many">';
					echo '<span class="cats-many-header">'.esc_html__( 'Categories:', 'avelux' ).'</span>';
					echo get_the_category_list( esc_html_x( ' | ', 'Used between list items, there is a space after the comma.', 'avelux' ) );
				echo '</div>';
			}				

		?>	
    </div>	
	<?php endif; ?>
    <?php 
		avelux_author_bio();

		avelux_related_posts(get_the_ID());
    ?>
    </div>
</article>
