<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }

/**
 * Including google fonts
 */
if ( !function_exists('avelux_get_google_fonts') ) {

	function avelux_get_google_fonts($css = array()) {

		$query_args_ = $query_args = $google_subsets = $google_fonts = [];
		foreach ( array('font_main', 'font_headers', 'font_subheaders', 'font_accent') as $type ) {

			$font = lte_get_option( $type );

			if ( empty($font) ) continue;
			if ( $font['font-family'] != 'quentin' ) {

				$google_fonts[] = $font['font-family'];
				$args = '';

				if ( !empty($font['font-weight']) ) $args = ':wght@'.$font['font-weight'];
				$custom_args = lte_get_option( $type .'_args' );
				if ( !empty($custom_args) ) $args = $custom_args;

				$query_args_[] = 'family='.str_replace(' ', '+', $font['font-family']).$args;
				$css[str_replace('_', '-', $type)] = esc_attr($font['font-family']);

				$css[str_replace('_', '-', $type).'-letterspacing'] = esc_attr($font['letter-spacing']);

			}	
				else {

				$css[str_replace('_', '-', $type)] = esc_attr($font['font-family']);
			}
		}

		if ( !empty($query_args) ) {

			$query_args[] = 'display=swap';
			wp_enqueue_style( 'avelux-google-fonts-v2', esc_url( 'https://fonts.googleapis.com/css2?' . implode('&', $query_args)  ), array(), null );
		}

		return $css;
	}
}


