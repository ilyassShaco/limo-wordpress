<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Generating inline css styles for customization
 */

if ( !function_exists('avelux_generate_css') ) {

	function avelux_generate_css() {

		if ( !function_exists( 'LTE' ) ) return;

		global $wp_query;

		include get_template_directory() . '/inc/theme-style/google-fonts.php';		

		// List of attributes
		$css = array(
			'main_color' 			=> true,
			'second_color' 			=> true,			
			'gray_color' 			=> true,
			'gray_light_color' 			=> true,
			'white_color' 			=> true,
			'black_color' 			=> true,			
			'black_dark_color' 			=> true,			
			'red_color' 			=> true,			
			'green_color' 			=> true,			
			'yellow_color' 			=> true,			
			'footer_color' 			=> true,			

			'nav_bg' 				=> true,
			'nav_opacity_top' 		=> true,
			'nav_opacity_scroll'	=> true,

			'border_radius' 		=> true,
		);

		// Escaping all the attributes
		$css_rgb = array();
		foreach ($css as $key => $item) {

			$css[$key] = esc_attr(lte_get_option($key));
			$css_rgb[$key] = sscanf($css[$key], "#%02x%02x%02x");
		}

		// Set different color schemes for the page
		$avelux_color_schemes = lte_get_repeater_array(lte_get_option( 'color-schemes-array' ));

		$current_scheme =  apply_filters('avelux_current_scheme', array());	

		if ($current_scheme == 'default' OR $current_scheme == -1) {

			unset($current_scheme);
		}

		if ( !empty($current_scheme) ) {

			foreach ($css as $k => $v) {

				if ( !empty($avelux_color_schemes[($current_scheme - 1)][$k]) ) {

					$css[$k] = esc_attr($avelux_color_schemes[($current_scheme - 1)][$k]);
					$css_rgb[$k] = sscanf(esc_attr($avelux_color_schemes[($current_scheme - 1)][$k]), "#%02x%02x%02x");
				}
			}
		}

		$css['black_lighter_color'] = avelux_adjust_brightness($css['black_color'], 35);
		$css['black_darker_color'] = avelux_adjust_brightness($css['black_color'], -50);
		$css['main_darker_color'] = avelux_adjust_brightness($css['main_color'], -30);
		$css['main_lighter_color'] = avelux_adjust_brightness($css['main_color'], 30);

		$css = avelux_get_google_fonts($css);	

		$theme_style = "
			:root {
			  --main:   {$css['main_color']} !important;
			  --second:   {$css['second_color']} !important;
			  --gray:   {$css['gray_color']} !important;
			  --gray-light:   {$css['gray_light_color']} !important;
			  --black:  {$css['black_color']} !important;
			  --black-lighter:  {$css['black_lighter_color']} !important;
			  --black-dark:  {$css['black_dark_color']} !important;
			  --white:  {$css['white_color']} !important;
			  --red:   {$css['red_color']} !important;
			  --yellow:   {$css['yellow_color']} !important;
			  --footer-color:   {$css['footer_color']} !important;
			  --green:   {$css['green_color']} !important;";


			foreach ( array('font-main', 'font-headers', 'font-subheaders', 'font-accent') as $font ) {

			  	if ( !empty($css[$font]) ) {  		

				  		$theme_style .= "--".$font.": '{$css[$font]}' !important;";
			  	}


			  	if ( !empty($css[$font.'-letterspacing']) ) {  		

				  		$theme_style .= "--".$font."-letterspacing: {$css[$font.'-letterspacing']} !important;";
			  	}			  	
			}

		$theme_style .= "			  
			}		
		";


		/**
		 * Theme Specific inline styles
		 */

		/**
		  * Pageheader image
		  */ 
		$header_bg = lte_Get_option( 'header_bg' );
		if ( !empty($header_bg) ) {

			$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $header_bg['url'] ) . ') !important; } ';
		}

		$current_background = get_the_post_thumbnail_url( $wp_query->get_queried_object_id(), 'full');
		if ( avelux_is_wc('woocommerce') ) {

			$wc_background = get_the_post_thumbnail_url( wc_get_page_id( 'shop' ), 'full' );

			if ( !empty($wc_background) ) {

				$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $wc_background ) . ') !important; } ';;
			}
		}	

		$featured = lte_get_option( 'featured' );

		if ( !empty($featured) AND is_array($featured) ) {

			foreach ( $featured as $item ) {

				if ( ( $item == 'posts' AND get_post_type() == 'post' AND !empty( $current_background ) ) OR
					 ( $item == 'pages' AND get_post_type() == 'page' AND !empty( $current_background ) ) OR
					 ( $item == 'services' AND get_post_type() == 'services' AND !empty( $current_background ) )
				   ) {

					$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $current_background ) . ') !important; } ';
				}

				if ( $item == 'woocommerce' AND avelux_is_wc('product') AND !empty( $current_background ) ) {


					$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $current_background ) . ') !important; } ';
				}							
	
				if ( $item == 'woocommerce-cat' AND (avelux_is_wc('product_category') OR avelux_is_wc('product_tag')) ) {

					$cat = $wp_query->get_queried_object();
					$thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
					$image = wp_get_attachment_url( $thumbnail_id , 'full' );
					$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $image ) . ') !important; } ';
				}								
			}
		}

		if ( avelux_is_wc('product_category') ) {

			$wc_alt_bg = lte_get_meta( 'product_cat', 'background-image', $wp_query->get_queried_object_id() );
			if ( !empty($wc_alt_bg) ) {

				$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $wc_alt_bg['url'] ) . ') !important; } ';
			}
		}

		if ( avelux_is_wc('product') ) {

			$wc_alt_bg = lte_get_meta( 'header-background-image', $wp_query->get_queried_object_id() );
			if ( !empty($wc_alt_bg) AND !empty($wc_alt_bg['url']) ) {

				$theme_style .= '.lte-page-header { background-image: url(' . esc_url( $wc_alt_bg['url'] ) . ') !important; } ';
			}
		}
		/**
		 * Used for slider edit mode
		 */
		if ( is_singular( 'sliders' ) ) {

			$theme_style .= '.lte-slider-preview .elementor-section-wrap:first-child { background-image: url(' . esc_url( get_the_post_thumbnail_url( $wp_query->get_queried_object_id(), 'full') ) . ') !important; } ';
		}

		$body_bg = lte_get_meta( 'background-image', $wp_query->get_queried_object_id() );
		if (! empty( $body_bg ) ) {

			$theme_style .= '.lte-content-wrapper { background-image: url(' . esc_url( $body_bg['url'] ) . ') !important; background-color: transparent !important; } ';
		}

		$copy_bg = lte_get_option( 'copyrights-pattern' );
		if (! empty( $copy_bg ) ) {

			$theme_style .= '.copyright-block:after { background-image: url(' . esc_url( $copy_bg['url'] ) . ') !important; } ';
		}

		$footer_bg = lte_get_option( 'footer_bg' );
		if (! empty( $footer_bg ) ) {

			$theme_style .= '.lte-footer-wrapper:before { background-image: url(' . esc_url( $footer_bg['url'] ) . ') !important; } ';
		}

		$widgets_bg = lte_get_option( 'widgets_bg' );
		if (! empty( $widgets_bg ) ) {

			$theme_style .= '#content-sidebar .widget_search, #content-sidebar .widget_product_search { background-image: url(' . esc_url( $widgets_bg['url'] ) . ') !important; } ';
		}

		$sidebar_bg = lte_get_option( 'sidebar_bg' );
		if (! empty( $sidebar_bg ) ) {

			$theme_style .= '.woocommerce-MyAccount-navigation, .widget-area { background-image: url(' . esc_url( $sidebar_bg['url'] ) . ') !important; } ';
		}

		$nav_pattern = lte_get_option( 'nav_pattern' );
		if (! empty( $nav_pattern ) ) {

			$theme_style .= '#lte-nav-wrapper.lte-layout-pattern .lte-navbar { background-image: url(' . esc_url( $nav_pattern['url'] ) . ') !important; } ';
		}

		$theme_icon = lte_get_option( 'theme-icon-image' );
		if (! empty( $theme_icon ) ) {

			$theme_style .= '#content-sidebar .lte-sidebar-header .widget-icon { background-image: url(' . esc_url( $theme_icon['url'] ) . ') !important; } ';
		}

		$go_top_img = lte_get_option( 'go_top_img' );
		if (! empty( $go_top_img ) ) {

			$theme_style .= '.go-top:before { background-image: url(' . esc_url( $go_top_img['url'] ) . ') !important; } ';
		}

		$logo_height = lte_get_option('logo_height');
		if ( !empty($logo_height) ) {

			$theme_style .= '.lte-logo img { max-height: '.esc_attr($logo_height).'px !important; } ';
		}

		$logo_big_height = lte_get_option('logo_big_height');
		if ( !empty($logo_big_height) ) {

			$theme_style .= '.lte-layout-desktop-center-transparent .lte-navbar .lte-logo img { max-height: '.esc_attr($logo_big_height).'px !important; } ';
		}			

		$pace = lte_get_option( 'page-loader' );
		if ( !empty($pace) AND !empty($pace['image']) AND !empty($pace['image']['loader_img'])) {

			//wp_add_inline_style( 'avelux-theme-style', '.paceloader-image .pace-image { background-image: url(' . esc_attr( $pace['image']['loader_img']['url'] ) . ') !important; } ' );
		}

		avelux_fa_init();
	
		$theme_style = str_replace( array( "\n", "\r" ), '', $theme_style );

		return $theme_style;
	}
}




