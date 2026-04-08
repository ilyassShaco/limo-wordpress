<?php
/**
 * The template for displaying posts for Rental
 */
?>
	<div class="lte-descr">
		<?php

				$meta = lte_get_meta();

				if ( !empty($meta['rental-rating']) ) {

					echo '<div class="rate">';
					for ($x = 1; $x<= (int)($meta['rental-rating']); $x++) {

						echo '<span class="fa fa-star"></span>';
					}
					echo '</div>';
				}	

				echo '<h4 class="lte-header">'. get_the_title() .'</h4>';

				if ( !empty( $meta['rental-cut'] ) ) {
					echo '<div class="lte-excerpt">'. wp_kses_post( $meta['rental-cut'] ) .'</div>';
				}

				echo lte_button_sc( array(
					'color'  => 'main',
					'hover'  => 'black',
					'size'  => 'md',
					'href'   => get_the_permalink(),
					'header' => __( 'Book now', 'avelux' ),
				) );
		
		?>
	</div>
	<?php 


		if ( !empty( $meta['rental-list'] ) ) {

			echo '<div class="lte-list-info">';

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

			echo '</div>';
		}

	?>
	<div class="lte-image">
		<?php
			echo '<a href="'. esc_url( get_the_permalink() ) .'">';
			echo wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'avelux-rental', false );
			echo '</a>';
		?>
	</div>
