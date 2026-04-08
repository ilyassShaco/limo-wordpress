<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Rentals Archive
 */

get_header();

set_query_var('lte_form_style', 'black-text');
get_template_part( 'tmpl/rental-form' );

$args = array(
    'post_type' => 'lte-rental',
    'posts_per_page' => -1,
);

if (!empty($_GET['date'])) {

    $booked_rentals = get_posts(array(
        'post_type' => 'lte-booking',
        'meta_key' => '_lte_booking_date',
        'meta_value' => sanitize_text_field($_GET['date']),
        'fields' => 'ids',
        'posts_per_page' => -1
    ));
    
    $booked_rental_ids = array();
    foreach ($booked_rentals as $booking_id) {
        $rental_id = get_post_meta($booking_id, '_lte_booking_rental_id', true);
        if (!empty($rental_id)) {
            $booked_rental_ids[] = $rental_id;
        }
    }
    
    if (!empty($booked_rental_ids)) {
        $args['post__not_in'] = $booked_rental_ids;
    }
}

$wp_query = new WP_Query($args);

if ( $wp_query->have_posts() ) :
?>
<div class="lte-rental-list inner-page margin-default">
		<?php
		while ( $wp_query->have_posts() ) : 

			$wp_query->the_post();

			echo '<div class="lte-item">';
				get_template_part( 'tmpl/content', 'lte-rental' );
			echo '</div>';	

		endwhile;
		?>  
	<?php
		avelux_paging_nav();
	?>        
</div>            
<?php
else :
    get_template_part( 'tmpl/content', 'none' );
endif;

get_footer();

