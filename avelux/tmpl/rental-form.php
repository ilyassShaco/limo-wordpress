<?php

/**
 * Rental form
 */

if ( function_exists('LTE')) {

    wp_enqueue_script('jquery-ui-datepicker');

	if ( defined( 'LTE_PLUGIN_URL' ) && defined( 'LTE_PLUGIN_VER' ) ) {
		wp_register_style(
			'jquery-ui',
			LTE_PLUGIN_URL . 'inc/lte-booking/assets/css/jquery-ui.css',
			array(),
			LTE_PLUGIN_VER
		);
		wp_enqueue_style( 'jquery-ui' );
	}
}

$style = get_query_var('lte_form_style');

if ( empty($style) ) $style = 'black-text';

$classes_ = get_terms(array(
    'taxonomy'   => 'lte-rental-class',
    'hide_empty' => false,
    'parent'     => 0,
    'orderby'    => 'term_id',
    'order'      => 'DESC',
));

$class_escaped = [];
$class_escaped[] = '<option value="">'.__('Limousine Class', 'avelux').'</option>';
if ( ! empty( $classes_ ) && ! is_wp_error( $classes_ ) ) {

	foreach ( $classes_ as $item ) {

		$sel = '';
		if ( ! empty( $_GET['class'] ) && (int) $_GET['class'] === (int) $item->term_id ) {

			$sel = ' selected';
		}
		$class_escaped[] = '<option value="'.esc_attr($item->term_id).'"'.$sel.'>'.esc_html($item->name).'</option>';
	}
}

$selected_class = ! empty( $_GET['class'] ) ? (int) $_GET['class'] : 0;
$selected_model = ! empty( $_GET['model'] ) ? (int) $_GET['model'] : 0;

$models_args = array(
	'post_type'      => 'lte-rental',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'orderby'        => 'title',
	'order'          => 'ASC',
);

$models_ = get_posts( $models_args );

$model_escaped = [];
$model_escaped[] = '<option value="">'.__('Limousine Model', 'avelux').'</option>';
if ( ! empty( $models_ ) ) {

	foreach ( $models_ as $item ) {

		$model_classes = wp_get_post_terms( $item->ID, 'lte-rental-class', array( 'fields' => 'ids' ) );
		if ( is_wp_error( $model_classes ) ) {
			$model_classes = array();
		}
		$data_classes = implode( ',', array_map( 'intval', $model_classes ) );

		$sel = '';
		if ( $selected_model === (int) $item->ID ) {
			$sel = ' selected';
		}

		$model_escaped[] = '<option value="'.esc_attr($item->ID).'" data-class="'.esc_attr($data_classes).'"'.$sel.'>'.esc_html($item->post_title).'</option>';
	}
}

$date = '';
if ( !empty($_GET['date']) ) $date = $_GET['date'];


?>
<form role="search" action="<?php echo esc_url( get_post_type_archive_link( 'lte-rental' ) ); ?>" method="get" class="lte-rental-search lte-style-<?php echo esc_attr($style); ?>">
	<div class="row">
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<span class="lte-form-icon fa fa-car"></span>
			<select name="class" class="lte-select">
				<?php echo implode('', $class_escaped); ?>
			</select>
		</div>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<span class="lte-form-icon fa fa-car"></span>
			<select name="model" class="lte-select">
				<?php echo implode('', $model_escaped); ?>
			</select>
		</div>
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<span class="lte-form-group half">
				<span class="lte-form-icon fa fa-calendar"></span>
				<input type="text" id="lte-rental-date" placeholder="<?php echo esc_attr__( 'Select Date', 'avelux' ); ?>" name="date" class="lte-datepicker" value="<?php echo esc_attr($date); ?>" readonly>
			</span>
		</div>		
		<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
			<input type="submit" value="<?php echo esc_html__("Find Limousine", 'avelux'); ?>" class="lte-btn btn-lg btn-main color-hover-white" />
		</div>	
	</div>
</form>

