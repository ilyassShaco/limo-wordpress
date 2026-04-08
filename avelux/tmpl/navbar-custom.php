<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Navigation Bar from Elementor
 */

$navbar_affix = lte_get_option( 'navbar-affix' );
$topbar_offset = 0;

if ( avelux_the_topbar_block() ) {

	$topbar_offset = 50;
} 

$nav_class = [];
$wrapper_class = [];
$nav_class[] = 'lte-navbar-custom';
$navbar_layout = '';

if ( function_exists('LTE')) {

	$navbar_id = lte_get_option( 'navbar-custom' );
	if ( !empty($wp_query->get_queried_object_id()) ) $navbar_layout = lte_get_meta( 'navbar-layout', $wp_query->get_queried_object_id() );

	if ( !empty($navbar_layout) AND is_numeric($navbar_layout) AND $navbar_layout != 'default' AND $navbar_layout != 'hidden' ) {

		$navbar_id = $navbar_layout;
	}

	$wrapper_class[] = 'lte-navbar-'.$navbar_id;

	if ( empty( $navbar_id) ) {

		get_template_part( 'tmpl/navbar' );
	}

	$navbar_bg = lte_get_meta( 'background', $navbar_id );
	if ( !empty($navbar_bg) ) $nav_class[] = 'lte-navbar-bg-' . $navbar_bg; else $nav_class[] = 'lte-navbar-bg-empty';

}

if ( !empty($navbar_affix) AND $navbar_affix == 'affix' ) {
	
	$nav_class[] = 'lte-affix';
	$wrapper_class[] = 'lte-affix';
}


if ( !empty($navbar_id) AND $navbar_layout != 'hidden' ):

?>
<div id="lte-nav-affix-wrapper" class="<?php echo esc_attr(implode(' ', $wrapper_class)) ?>">
	<div id="lte-nav-wrapper" class="<?php echo esc_attr(implode(' ', $nav_class)) ?>" data-spy="<?php echo esc_attr($navbar_affix); ?>" data-offset-top="<?php echo esc_attr($topbar_offset); ?>">
	<?php
    	echo avelux_get_the_navbar_block($navbar_id);
	?>
	</div>
</div>
<?php

endif;

echo avelux_search_popup_html();

/**
 * Generates elementor view ready for navbar
 */
function avelux_get_the_navbar_block($navbar_id) {

    if ( class_exists("\\Elementor\\Plugin") ) {

            $pluginElementor = \Elementor\Plugin::instance();
            return $pluginElementor->frontend->get_builder_content_for_display($navbar_id);
    }	  		
}

?>
