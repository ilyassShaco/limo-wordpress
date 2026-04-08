<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for rentals inner
 */
get_header();

if ( function_exists( 'LTE' ) ) {
	
	$item = lte_get_meta();
	$params = lte_get_repeater_array(lte_get_meta('params'));

	$meta = lte_get_meta();
}

?>
<div class="lte-rentals-full lte-rentals inner-page margin-default">
	<div class="row">
		<div class="col-lg-6 lte-div-images">
		<?php

			echo '<a class="swipebox lte-photo" href="'.esc_url(wp_get_attachment_image_url( get_post_thumbnail_id( get_the_ID() ), 'full', false )).'">'.wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'avelux-rental', false ).'</a>';

			if ( !empty($item['price']) ) {

				echo '<span class="lte-price">
					<span class="lte-wrapper">';

					echo lte_string_parse($item['price']);

					if ( !empty($item['price_suffix']) ) {

						echo '<span class="suffix">'.esc_html($item['price_suffix']).'</span>';
					}

					echo '</span>
				</span>';
			}			


			if ( !empty($item['cars-images']) ) {

				echo '<div class="lte-gallery">';

				foreach ( $item['cars-images'] as $img_id => $image ) {


					echo '<a class="swipebox lte-photo" href="'.esc_url($image).'">'.wp_get_attachment_image( $img_id , 'avelux-blog', false ).'</a>';
				} 

				echo '</div>';
			}

		?>
		</div>
		<div class="col-lg-6 lte-div-content">
		<?php

			if ( !empty( $item['rating'] ) ){

				echo '<div class="star-rating"><span style="width:'.(int)(20 * $item['rating']).'%"></span></div>';
			}

			echo '<a href="'.esc_url( get_the_permalink() ).'"><h4 class="lte-header">'. get_the_title().'</h4></a>';


			if ( ! empty( $meta['cars-price'] ) ) {

				echo '<div class="lte-cars-meta">';
					echo '<span class="lte-price">' . esc_html( $meta['cars-price'] ) . '</span>';

					if ( ! empty( $meta['cars-mileage'] ) ) {

						echo '<span class="lte-km"><span>' . esc_html__( 'Mileage:', 'avelux' ) . '</span> ' . esc_html( $meta['cars-mileage'] ) . '</span>';
					}

				echo '</div>';
			}

			if ( !empty($item['excerpt']) ) {

				echo '<div class="lte-excerpt">'. esc_html($item['excerpt']) .'</div>';
			}

			if ( !empty( $meta['rental-list'] ) ) {
				$rental_list = lte_get_repeater_array( $meta['rental-list'] );
				if ( !empty( $rental_list ) ) {
					echo '<div class="lte-params">';
					foreach ( $rental_list as $row ) {
						$title = $row['title'] ?? '';
						$value = $row['value'] ?? '';
						if ( $title === '' && $value === '' ) {
							continue;
						}
						echo '<div class="lte-row"><span class="lte-key">'. esc_html( $title ) .'</span><span class="lte-value">'. esc_html( $value ) .'</span></div>';
					}
					echo '</div>';
				}
			}



			if ( $wp_query->have_posts() ) :
				while ( $wp_query->have_posts() ) : $wp_query->the_post();

					the_content();

				endwhile;
			endif;

			$cars_form_heading = lte_get_option( 'cars_single_cf7_heading', '' );


			$cars_form_id = lte_get_option( 'cars_single_cf7_form', '' );

			if ( !empty( $cars_form_id ) ) {

				if ( !empty( $cars_form_heading ) ) {
					echo '<h3 class="lte-rental-form-heading">'. esc_html( $cars_form_heading ) .'</h3>';
				}
				
				echo '<div class="lte-rental-form-wrap lte-contact-form-7">';
					echo do_shortcode( '[contact-form-7 id="'. esc_attr( $cars_form_id ) .'"]' );
				echo '</div>';
			}



		?>
		</div>
	</div>
</div>
<?php

get_footer();

