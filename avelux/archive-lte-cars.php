<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Archive: lte-cars
 */

get_header();
?>

<div class="lte-cars lte-cars-archive inner-page margin-default">
	<div class="row centered">
		<div class="col-lg-12">
			<div class="lte-cars-archive-list row">
				<?php
				if ( have_posts() ) :

					while ( have_posts() ) :

						the_post();

						echo '<div class="col-lg-4 lte-item">';
							echo '<div class="lte-item-inner">';
								get_template_part( 'tmpl/lte-cars' );
							echo '</div>';
						echo '</div>';

					endwhile;

					avelux_paging_nav();

				else :

					get_template_part( 'tmpl/content', 'none' );

				endif;
				?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
