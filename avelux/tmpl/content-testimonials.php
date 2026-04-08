<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
	Testimonials Single Item
 */

$rate_display = true;
$subheader_display = true;
$photo_display = false;


$class = '';
if ( function_exists( 'LTE' ) ) {

	$subheader = lte_get_meta('testimonials-subheader');
	$rate = lte_get_meta('testimonials-rating');	
	$short = lte_get_meta('short');	
	$link = lte_get_meta('link');

	$sc = get_query_var( 'lte-testimonials-sc' );
	$sc_cut = get_query_var( 'lte-testimonials-sc-cut' );
	$rate_display = get_query_var( 'lte-testimonials-rating' );

	$subheader_switch = get_query_var( 'lte-testimonials-subheader' );
	if ( !empty($subheader_switch) AND $subheader_switch == 1 ) {

		$subheader_display = true;
	}

	$readmore = get_query_var( 'lte-testimonials-readmore' );

	$photo_switch = get_query_var( 'lte-testimonials-photo' );
	
	if ( !empty($photo_switch) AND $photo_switch == 1 ) {

		$photo_display = true;
	}

	if ( !empty($short) AND empty($sc) ) {

		$class = ' lte-short';
	}


	if ( empty($link) ) {

	    $link = get_the_permalink();
	}   	

	if ( !$sc ) {

		$photo_display = false;
		$class .= ' showHeader';

		$sc_cut = lte_get_option('testimonials_excerpt');
	}
}

$photo_display = false;

if ( !empty($photo_display)) $class .= ' lte-photo-'.var_export($photo_display, true); else $class .= ' lte-photo-no';

?>
<div class="lte-inner <?php echo esc_attr($class); ?>">
	<?php

		echo '<div class="lte-author-wrap">';

			if ( has_post_thumbnail() AND !empty($photo_display) ) {

				echo '<div class="lte-image">';
					the_post_thumbnail('avelux-partners');
				echo '</div>';
			}	

			echo '<div class="lte-name">';

				echo '<div class="lte-header">'. get_the_title() .'</div>';


				if ( !empty($subheader_display) AND !empty($subheader) ) {

					echo '<div class="lte-subheader">'. wp_kses($subheader, 'header') .'</div>';
				}
			echo '</div>';

			if ( !empty($rate_display) ) {

				echo '<div class="rate">';
				for ($x = 1; $x<= (int)($rate); $x++) {

					echo '<span class="fa fa-star"></span>';
				}
				echo '</div>';
			}		
			
		echo '</div>';
		
		echo '<div class="lte-descr">';

			if ( !empty($sc_cut) ) {

				echo '<p>'. avelux_cut_words(get_the_content(), $sc_cut, '') .'</p>';
			}
				else {

				echo '<p>'. get_the_content() .'</p>';
			}

		echo '<span class="lte-triangle"></span></div>';




		if ( !empty($readmore) ) {

			echo '<a class="lte-more-link" href="'.esc_url($link).'">'.esc_html($readmore).'</a>';
		} 
	?>
</div>
