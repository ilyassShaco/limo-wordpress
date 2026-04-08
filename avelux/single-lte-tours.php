<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The Template for tours inner
 */

get_header();

$meta = lte_get_meta();

while ( have_posts() ) : 

	the_post();


?>
	<div class="lte-tours-full lte-tours">
		<?php
			if ( has_post_thumbnail() ) {

				echo '<div class="lte-image">';
				the_post_thumbnail( 'full' );
				echo '</div>';
			}
		?>
	    <div class="lte-description">

			<div class="lte-content">

				<?php the_content(); ?>

			</div>

	    </div>

	    <?php

			$tours_form_id = lte_get_option( 'tours_single_cf7_form', '' );

			if ( !empty( $tours_form_id ) ) {
				$tours_form_heading = lte_get_option( 'tours_single_cf7_heading', '' );
				echo '<div class="lte-tours-form-wrap lte-contact-form-7">';
				if ( !empty( $tours_form_heading ) ) {
					echo '<h3 class="lte-tours-form-heading">'. esc_html( $tours_form_heading ) .'</h3>';
				}
				echo do_shortcode( '[contact-form-7 id="'. esc_attr( $tours_form_id ) .'"]' );
				echo '</div>';
			}
	    ?>

	</div>

<?php

endwhile;

get_footer();

