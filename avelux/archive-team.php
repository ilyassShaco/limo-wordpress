<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Team Archive
 */

get_header();

$layout = set_query_var( 'avelux_team_layout', 'static' );

if ( $wp_query->have_posts() ) :
?>
<div class="lte-team-list-wrapper  inner-page margin-default">
	<div class="lte-team-list lte-team-static lte-team-layout-default">
		<div class="row">
			<?php
			while ( $wp_query->have_posts() ) : 

				$wp_query->the_post();

				echo '<div class="lte-item  col-xl-3 col-lg-3 col-md-4 col-sm-6 col-ms-6 col-xs-12">';

				get_template_part( 'tmpl/content', 'team' );

				echo '</div>';

			endwhile;
			?>  
		</div>
		<?php
			avelux_paging_nav();
		?>        
	</div>
</div>            
<?php
else :
	get_template_part( 'tmpl/content', 'none' );
endif;

get_footer();

