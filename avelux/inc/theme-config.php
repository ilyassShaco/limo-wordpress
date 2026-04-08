<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Theme Configuration and Custom CSS initializtion
 */

/**
 * Global theme config for header/footer/sections/colors/fonts
 */
if ( !function_exists('avelux_theme_config') ) {

	add_filter( 'lte_get_theme_config', 'avelux_theme_config', 10, 1 );
	function avelux_theme_config() {

	    return array(
	    	/**
	    	 * Format of navbar
	    	 * layout-navbar-class-color
	    	 * color represents the text/links/icons color (black/white)
	    	 */
	    	'navbar'	=>	array(
				'default-black'  						=> esc_html__( 'Classic Light', 'avelux' ),
				'default-white'  						=> esc_html__( 'Classic Dark', 'avelux' ),
				'shadow-black'  					=> esc_html__( 'Shadow Light', 'avelux' ),
				'transparent-black'  					=> esc_html__( 'Classic Semi-Transparent on Light', 'avelux' ),
				'transparent-white'  					=> esc_html__( 'Classic Semi-Transparent on Dark', 'avelux' ),
				'transparent-full-black'  				=> esc_html__( 'Classic Transparent on Light', 'avelux' ),
				'transparent-full-white'  				=> esc_html__( 'Classic Transparent on Dark', 'avelux' ),
				'desktop-center-transparent-black'  	=> esc_html__( 'Logo Center Transparent on Light', 'avelux' ),				
				'desktop-center-transparent-white'  	=> esc_html__( 'Logo Center Transparent on Dark', 'avelux' ),

			),
			'navbar-default' => 'default-black',

			'footer' => array(
				'default'  => esc_html__( 'Default', 'avelux' ),		
				'copyright'  => esc_html__( 'Copyright Only', 'avelux' ),
				'copyright-transparent'  => esc_html__( 'Copyright Transparent', 'avelux' ),						
			),
			'footer-default' => 'copyright-transparent',

			'color_main'	=>	'#ccc2a2',
			'color_second'	=>	'#ccc2a2',
			'color_gray'	=>	'#f3f3ee',
			'color_gray_light'	=>	'#eeeee5',
			'color_black'	=>	'#141617',
			'color_black_dark'	=>	'#152527',			
			'color_white'	=>	'#ffffff',
			'color_red'		=>	'#b34325',
			'color_green'	=>	'#2a3f33',
			'color_yellow'	=>	'#c7b98d',
			
			'color_main_header'	=>	esc_html__( 'Yellow', 'avelux' ),

			'logo_height'		=>	32,
			'navbar_dark'		=>	'rgba(0,0,0,0.75)',

			'font_main'					=>	'Google Sans',
			'font_main_var'				=>	'regular',
			'font_main_weights'			=>	'300,300i,400,400i,700,700i',
			'font_headers'				=>	'Google Sans',
			'font_headers_var'			=>	'500',
			'font_headers_weights'		=>	'',
			'font_subheaders_system'	=>	'',
			'font_subheaders'			=>	'Newsreader',
			'font_subheaders_var'		=>	'',
			'font_subheaders_weights'	=>	'',
		);
	}
}

/**
 *  Editor Settings
 */
function avelux_editor_settings() {

	$cfg = avelux_theme_config();

    add_theme_support( 'editor-color-palette', array(
        array(
            'name' => esc_html__( 'Main', 'avelux' ),
            'slug' => 'main-theme',
            'color' => $cfg['color_main'],
        ),
        array(
            'name' => esc_html__( 'Gray', 'avelux' ),
            'slug' => 'gray',
            'color' => $cfg['color_gray'],
        ),
        array(
            'name' => esc_html__( 'Black', 'avelux' ),
            'slug' => 'black',
            'color' => $cfg['color_black'],
        ),    
        array(
            'name' => esc_html__( 'Pale Pink', 'avelux' ),
            'slug' => 'pale-pink',
            'color' => '#f78da7',
        ),                
    ) );

	add_theme_support( 'editor-font-sizes', array(
		array(
			'name'      => esc_html__( 'small', 'avelux' ),
			'shortName' => esc_html__( 'S', 'avelux' ),
			'size'      => 14,
			'slug'      => 'small'
		),
		array(
			'name'      => esc_html__( 'regular', 'avelux' ),
			'shortName' => esc_html__( 'M', 'avelux' ),
			'size'      => 16,
			'slug'      => 'regular'
		),
		array(
			'name'      => esc_html__( 'large', 'avelux' ),
			'shortName' => esc_html__( 'L', 'avelux' ),
			'size'      => 24,
			'slug'      => 'large'
		),
	) );    
}
add_action( 'after_setup_theme', 'avelux_editor_settings', 10 );

/**
 * Get Google default font url
 */
if ( !function_exists('avelux_font_url') ) {

	function avelux_font_url() {

		$cfg = avelux_theme_config();
		$q = array();
		foreach ( array('font_main', 'font_headers', 'font_subheaders') as $item ) {

			if ( !empty($cfg[$item]) ) {

				$w = '';
				if ( !empty($cfg[$item.'_weights']) ) {

					$w .= ':'.$cfg[$item.'_weights'];
				}
				$q[] = $cfg[$item].$w;
			}
		}

		$query_args = array( 'family' => implode('%7C', $q), 'subset' => 'latin' );

		$font_url = add_query_arg( $query_args, '//fonts.googleapis.com/css' );

		return esc_url( $font_url );
	}
}

/**
 * Config used for lt-ext plugin to set Visual Composer configuration
 */
if ( !function_exists('avelux_vc_config') ) {

	add_filter( 'lte_elementor_config', 'avelux_elementor_config', 10, 1 );
	function avelux_elementor_config( $value ) {

	    return array(
	    	'sections'	=>	array(
			),
			'background' => array(
				"main" 		=>	esc_html__( "Main", 'avelux' ),	
				"second"	=>	esc_html__( "Second", 'avelux' ),	
				"black"		=>	esc_html__( "Black", 'avelux' ),
				"black-dark"		=>	esc_html__( "Black Dark", 'avelux' ),
				"gray"		=>	esc_html__( "Gray", 'avelux' ),
				"gray-light"		=>	esc_html__( "Gray Light", 'avelux' ),
				"white"		=>	esc_html__( "White", 'avelux' ),
			),
			'overlay'	=> array(
				"semi-black"	=>	esc_html__( "Semi-Black Overlay (20%)", 'avelux' ),
				"dark"			=>	esc_html__( "Dark Overlay (30%)", 'avelux' ),
				"black"			=>	esc_html__( "Black Overlay (50%)", 'avelux' ),
				"gradient"		=>	esc_html__( "Radial Black", 'avelux' ),
				"gradient-vertical"		=>	esc_html__( "Vertical Gradient", 'avelux' ),
				"blur"			=>	esc_html__( "Blured", 'avelux' ),
			),
		);
	}
}


/*
* Adding additional TinyMCE options
*/
if ( !function_exists('avelux_mce_before_init_insert_formats') ) {

	add_filter('mce_buttons_2', 'avelux_wpb_mce_buttons_2');
	function avelux_wpb_mce_buttons_2( $buttons ) {

	    array_unshift($buttons, 'styleselect');
	    return $buttons;
	}

	add_filter( 'tiny_mce_before_init', 'avelux_mce_before_init_insert_formats' );
	function avelux_mce_before_init_insert_formats( $init_array ) {  

	    $style_formats = array(

	        array(  
	            'title' => esc_html__('Main Color', 'avelux'),
	            'block' => 'span',  
	            'classes' => 'color-main',
	            'wrapper' => true,
	        ),  
	        array(  
	            'title' => esc_html__('White Color', 'avelux'),
	            'block' => 'span',  
	            'classes' => 'color-white',
	            'wrapper' => true,   
	        ),        
	        array(  
	            'title' => esc_html__('Small Text', 'avelux'),
	            'block' => 'span',  
	            'classes' => 'text-sm',
	            'wrapper' => true,   
	        ),	        
	        array(  
	            'title' => esc_html__('Medium Text', 'avelux'),
	            'block' => 'span',  
	            'classes' => 'text-md',
	            'wrapper' => true,   
	        ),
	        array(  
	            'title' => esc_html__('Large Text', 'avelux'),
	            'block' => 'span',  
	            'classes' => 'text-lg',
	            'wrapper' => true,   
	        ),	  	        
	        array(  
	            'title' => esc_html__('Checkbox List', 'avelux'),
	            'selector' => 'ul',  
	            'classes' => 'check',
	        ),		       
	        array(  
	            'title' => esc_html__('Two Cols List', 'avelux'),
	            'selector' => 'ul',  
	            'classes' => 'two-cols',
	        ),		                 
	    );  
	    $init_array['style_formats'] = json_encode( $style_formats );  
	     
	    return $init_array;  
	} 
}


/**
 * Register widget areas.
 *
 */
if ( !function_exists('avelux_action_theme_widgets_init') ) {

	add_action( 'widgets_init', 'avelux_action_theme_widgets_init' );
	function avelux_action_theme_widgets_init() {

		$span_class = 'widget-icon';

		$header_class = $theme_icon = $widget_img_escaped = '';
		if ( function_exists('LTE') ) {

			$theme_icon = lte_get_option( 'theme-icon-main' );
			if ( !empty($theme_icon) ) {

				$header_class = 'hasIcon';
				$span_class .=  ' ' . $theme_icon;
			}
				else {

				$span_class = '';
			}

			$theme_img = lte_get_option( 'widgets_header_img' );
			if ( !empty($theme_img['id']) ) {

				$header_class = 'hasImg';
				$widget_img_escaped =  wp_get_attachment_image($theme_img['id'], 'avelux-product-tiny');
			}			
		}
			else {

			$span_class = '';
		}

		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar Default', 'avelux' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Displayed in the right/left section of the site.', 'avelux' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<div class="lte-sidebar-header"><h3 class="lte-header-widget '.esc_attr($header_class).'"><span class="'.esc_attr($span_class).'"></span>'.$widget_img_escaped.'<span class="lte-title">',
			'after_title'   => '</span><i></i></h3></div>',
		) );

		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar WooCommerce', 'avelux' ),
			'id'            => 'sidebar-wc',
			'description'   => esc_html__( 'Displayed in the right/left section of the site.', 'avelux' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<div class="lte-sidebar-header"><h3 class="lte-header-widget '.esc_attr($header_class).'"><span class="'.esc_attr($span_class).'"></span>'.$widget_img_escaped.'<span class="lte-title">',
			'after_title'   => '</span><i></i></h3></div>',
		) );

		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar Services', 'avelux' ),
			'id'            => 'sidebar-services',
			'description'   => esc_html__( 'Displayed in the right/left section of the site.', 'avelux' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<div class="lte-sidebar-header"><h3 class="lte-header-widget '.esc_attr($header_class).'">'.$widget_img_escaped.'<span class="lte-title">',
			'after_title'   => '</span><i></i><span class="'.esc_attr($span_class).'"></span></h3></div>',
		) );		
	}
}



/**
 * Additional styles init
 */
if ( !function_exists('avelux_css_style') ) {

	add_action( 'wp_enqueue_scripts', 'avelux_css_style', 10 );
	function avelux_css_style() {

		global $wp_query;

		wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap-grid.css', array(), '1.0' );

		wp_enqueue_style( 'avelux-theme-style', get_stylesheet_uri(), array( 'bootstrap' ), wp_get_theme()->get('Version') );
	}
}



/**
 * Wp-admin styles and scripts
 */
if ( !function_exists('avelux_admin_init') ) {

	add_action( 'after_setup_theme', 'avelux_admin_init' );
	function avelux_admin_init() {

		add_action("admin_enqueue_scripts", 'avelux_admin_scripts');
	}

	function avelux_admin_scripts() {

		if ( function_exists('LTE') ) {

			avelux_get_fontello_generate(true);
		}
	}
}



