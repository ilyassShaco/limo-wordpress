	<?php
/**
 * The template for displaying posts for Team
 */

$layout = get_query_var( 'ellemed_team_layout' );
$bg = get_query_var( 'ellemed_team_bg' );
if ( !empty($bg)) $bg = $bg['url']; else $bg = '';

?>
<div class="lte-team-item">
	<a class="lte-image"  href="<?php echo esc_url( get_the_permalink() ); ?>">
        <?php

	        echo wp_get_attachment_image( get_post_thumbnail_id( get_the_ID() ), 'avelux-blog-square', false  );
        ?>  			
	</a>
	<?php

		if ( function_exists( 'LTE' ) ) {
			
			$subheader = lte_get_meta( 'subheader' );
			$age = lte_get_meta( 'age' );
			$social_icons = lte_get_repeater_array(lte_get_meta('social-icons'));
			$cut = lte_get_meta('cut');
			$num = lte_get_meta('num');
		}

		if ( !empty($social_icons) ) {

			echo '<div class="lte-social-wrapper">';
				echo '<span class="lte-social-icon"></span>';
				echo '<ul class="lte-social">';
				foreach ($social_icons as $item) {

					if ( !empty($item['icon']) ) {

						echo '<li><a href="'.esc_url( $item['href'] ).'" class="'.esc_attr( $item['icon'] ) .'"></a></li>';
					}
						else
					if ( !empty($item['header']) ) {

						echo '<li><a href="'.esc_url( $item['href'] ).'" class="lte-icon-header">'.esc_html($item['header']).'</a></li>';
					}
				}
				echo '</ul>';
			echo '</div>';
		}		
	?>
	<div class="lte-descr">
	<?php

		$item_cats = wp_get_post_terms( get_the_ID(), 'team-category' );
		$item_term = '';
		if ( $item_cats && !is_wp_error ( $item_cats ) ) {
			
			foreach ($item_cats as $cat) {

				$item_term = $cat->name;
			}
		}

		if ( $layout == 'static' ) {

			echo '<div class="lte-descr-wrapper">';
		}

			echo '<a href="'.esc_url( get_the_permalink() ).'"><h4 class="lte-header">'. get_the_title().'</h4></a>';


			if (!empty($subheader)) {

				echo '<p class="lte-subheader"><span>'. wp_kses($subheader, 'header') .'</span></p>';
			}
				else
			if ( !empty($item_term) ) {

				echo '<p class="lte-subheader"><span>'. wp_kses($item_term, 'header') .'</span></p>';
			}

		if ( $layout == 'static' ) {
			
			echo '</div>';
		}


		if ( $layout != 'static' ) {

			if ( !empty($cut) ) {

				echo '<div class="lte-excerpt">'. esc_html($cut) .'</div>';
			}

		}
		
	?>
	</div>
</div>
