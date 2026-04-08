<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Portfolio Archive
 */

get_header();

if ( $wp_query->have_posts() ) :
?>
<div class="lte-portfolio-sc-wrapper lte-portfolio-sc margin-default">
	<div class="row">
		<?php
		while ( $wp_query->have_posts() ) {

			$wp_query->the_post();

			$meta = lte_get_meta();

			$link = get_the_permalink();
			if ( !empty($meta['external_url']) ) {

				$link = $meta['portfolio-url'];
			}


			?>
			<div class="lte-item col-xl-3 col-lg-3 col-md-6 col-sm-6 col-ms-12 col-xs-12">
				<div class="lte-item-inner">
					<?php

		            if ( has_post_thumbnail() ) {

		                echo '<a href="'.esc_url( $link ).'" class="lte-photo-wrapper">';

	                        the_post_thumbnail( 'avelux-services' );

		                echo '</a>';
		            }

			        ?>
			        <span class="lte-info">
			            <a href="<?php echo esc_url( $link ); ?>" class="lte-header">
			            	<?php 

			            	if ( !empty($meta['portfolio-sex'])) {

			            		echo '<span class="lte-sex lte-sex-'.esc_attr($meta['portfolio-sex']).'"></span>';
			            	}

			            	the_title();

			            	if ( !empty($meta['portfolio-age'])) {

			            		echo '<span class="lte-age">'.esc_attr($meta['portfolio-age']).'</span>';
			            	}
			            	?>
			            </a>
			            <span class="lte-excerpt">
			                <?php if ( !empty($meta['portfolio-excerpt']) ) echo wp_kses_post($meta['portfolio-excerpt']); ?>
			            </span>
			        </span>
				</div>
			</div>
			<?php
		}
		?>  
	</div>
	<?php
		avelux_paging_nav();
	?>        
</div>
<?php
else :
	get_template_part( 'tmpl/content', 'none' );
endif;

get_footer();

