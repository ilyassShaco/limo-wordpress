<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Include static files
 * Some theme-specific frontend styles are also included in theme-config.php
 */

if ( is_admin() ) {

	return;
}

/**
 * Importing icon packs
 */
wp_deregister_style( 'font-awesome' );	
if ( !class_exists( 'Redux' ) ) {

	wp_enqueue_style( 'font-awesome', get_template_directory_uri().'/assets/fonts/font-awesome/css/all.min.css', array(), wp_get_theme()->get('Version') );
	wp_enqueue_style( 'font-awesome-shims', get_template_directory_uri().'/assets/fonts/font-awesome/css/v4-shims.min.css', array(), wp_get_theme()->get('Version') );	
}


/**
 * Loading javascript plugins and custom avelux js scripts
 */
wp_enqueue_script('jquery-masonry');

wp_enqueue_script('matchheight', get_template_directory_uri() . '/assets/js/jquery.matchHeight.js', array( 'jquery' ), '', true );
wp_enqueue_script('nicescroll', get_template_directory_uri() . '/assets/js/jquery.nicescroll.js', array( 'jquery' ), '3.7.6.0', true );
wp_enqueue_script('headroom', get_template_directory_uri() . '/assets/js/headroom.min.js', array(), '0.12.0', true );

if ( function_exists('LTE') AND !empty(lte_get_option('lenis')) AND lte_get_option('lenis') == 'enabled' ) {

	wp_enqueue_script('lenis', get_template_directory_uri() . '/assets/js/lenis.min.js', array( 'jquery' ), '1.11.14', true );
}

wp_enqueue_script('scrollreveal', get_template_directory_uri() . '/assets/js/scrollreveal.js', array( 'jquery' ), '3.3.4', true );
wp_enqueue_script('modernizr', get_template_directory_uri() . '/assets/js/modernizr-2.6.2.min.js', array( 'jquery' ), '2.6.2', false );
wp_enqueue_script('waypoint', get_template_directory_uri() . '/assets/js/waypoint.js', array( 'jquery' ), '1.6.2', true );
wp_enqueue_script('parallax', get_template_directory_uri() . '/assets/js/parallax.min.js', array(), '1.1.3', true );
wp_enqueue_script('paroller', get_template_directory_uri() . '/assets/js/jquery.paroller.min.js', array(), '3.1.1', true );
wp_enqueue_script('parallax-js', get_template_directory_uri() . '/assets/js/parallax-js.js', array(), '3.1.0', true );

wp_enqueue_script('avelux-scripts', get_template_directory_uri() . '/assets/js/scripts.js', array( 'jquery' ), wp_get_theme()->get('Version'), true );

wp_enqueue_script('magnific-popup', get_template_directory_uri() . '/assets/js/jquery.magnific-popup.js', array( 'jquery' ), '1.1.0', true );
wp_enqueue_style( 'magnific-popup', get_template_directory_uri() . '/assets/css/magnific-popup.css', array(), '1.1.0' );

if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {

	wp_enqueue_script( 'comment-reply' );
}

/**
 * Loading Pace Page Loader if enabled
 */
if ( function_exists( 'LTE' ) ) {

	$avelux_pace['loader'] = lte_get_option( 'page-loader' );
	if ( !empty($avelux_pace) AND ((!empty($avelux_pace['loader']) AND $avelux_pace['loader'] != 'disabled') OR 
	( !empty($avelux_pace) AND $avelux_pace['loader'] != 'disabled') ) ) {

		wp_enqueue_script('pace', get_template_directory_uri() . '/assets/js/pace.js', array( 'jquery' ), wp_get_theme()->get('Version'), true );
	}

}

/**
 * Font Awesome Init
 */
if ( !function_exists('avelux_fa_init')) {

	function avelux_fa_init() {

		wp_deregister_style( 'font-awesome' );	
		if ( !class_exists( 'Redux' ) ) {

			wp_enqueue_style( 'font-awesome', get_template_directory_uri().'/assets/fonts/font-awesome/css/all.min.css', array(), wp_get_theme()->get('Version') );
			wp_enqueue_style( 'font-awesome-shims', get_template_directory_uri().'/assets/fonts/font-awesome/css/v4-shims.min.css', array(), wp_get_theme()->get('Version') );	
		}

		avelux_get_fontello_generate();
	}
}

/**
 * Customization
 */
if ( function_exists( 'LTE' ) ) {

	require_once get_template_directory() . '/inc/theme-style/theme-style.php';
	wp_add_inline_style( 'avelux-theme-style', avelux_generate_css() );
	wp_add_inline_style( 'avelux-parent-style', avelux_generate_css() );
}
	else {

	wp_enqueue_style( 'avelux-google-fonts', avelux_font_url(), array(), null );
}



