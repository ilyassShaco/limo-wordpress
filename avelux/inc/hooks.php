<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Filters and Actions
 */

/**
 * Enqueue Admin Styles
*/
if ( !function_exists( 'avelux_action_theme_admin_styles' ) ) {

	function avelux_action_theme_admin_styles() {

		wp_enqueue_style( 'avelux-theme-admin-font', avelux_font_url(), array(), '1.0' );
		wp_enqueue_style( 'avelux-admin', get_template_directory_uri() . '/assets/css/admin.css', false, '1.0.1' );
	}
}
add_action( 'admin_enqueue_scripts', 'avelux_action_theme_admin_styles' );


/**
 * Theme setup.
 *
 * Set up theme defaults and registers support for various WordPress features.
 * @internal
 */
if ( !function_exists( 'avelux_theme_setup' ) ) {

	function avelux_theme_setup() {

		load_theme_textdomain( 'avelux', get_template_directory() . '/languages' );

		add_editor_style( array( 'assets/css/editor-style.css', avelux_font_url() ) );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );
		set_post_thumbnail_size( 1150, 770, true );

		add_image_size( 'avelux-blog', 500, 350, true );	
		add_image_size( 'avelux-blog-square', 500, 500, false );	
		add_image_size( 'avelux-services', 500, 720, false );
		add_image_size( 'avelux-portfolio', 500, 600, false );
		add_image_size( 'avelux-event', 300, 180, true );
		add_image_size( 'avelux-link', 200, 100, true );
		add_image_size( 'avelux-wc-cat', 365, 430, true );
		add_image_size( 'avelux-rental', 770, 530, false );
		add_image_size( 'avelux-team', 360, 500, true );
		add_image_size( 'avelux-square', 360, 320, array('left', 'top') );
		add_image_size( 'avelux-product-tiny', 100, 100, false );	
		add_image_size( 'avelux-partners', 140, 140, true );	
		add_image_size( 'avelux-gallery-thumb', 480, 300, false );	
		add_image_size( 'avelux-gallery', 800, 800, false );	

		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		/*
		 * Enable support for Post Formats.
		 * See http://codex.wordpress.org/Post_Formats
		 */
		add_theme_support( 'post-formats', array(
			'video',
			'audio',
			'quote',
			'link',
			'gallery',
		) );

		// This theme uses its own gallery styles.
		add_filter( 'use_default_gallery_style', '__return_false' );
		add_filter( 'widget_text', 'do_shortcode' );

		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'align-wide' );

		$GLOBALS['content_width'] = apply_filters( 'avelux_content_width', 1140 );

		/**
		 * WooCommerce Support
		 */
	    add_theme_support( 'woocommerce' );

	    if ( function_exists( 'LTE' ) ) {

	    	$wc_zoom = lte_get_option( 'wc_zoom' );
			if ( !empty($wc_zoom) AND $wc_zoom == 'enabled') {

				add_theme_support( 'wc-product-gallery-zoom' );
			}

			$widgets_block = lte_get_option( 'widgets_block' );
			if ( $widgets_block == 1 ) {

				add_theme_support( 'widgets-block-editor' );
			}
				else {

				remove_theme_support( 'widgets-block-editor' );
			}
	    }

		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );   
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 540 ) );	

		delete_transient( 'elementor_activation_redirect' );
		update_option( 'elementor_onboarded', true );
		add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );

	}
}
add_action( 'after_setup_theme', 'avelux_theme_setup' );

function avelux_theme_init() {

    if ( function_exists( 'LTE' ) ) {

		$widgets_block = lte_get_option( 'widgets_block' );
		if ( $widgets_block == 1 ) {

			add_theme_support( 'widgets-block-editor' );
		}
	}
}
add_action( 'init', 'avelux_theme_init', 50 );

/**
 * Load Gutenberg stylesheet.
 */
if ( !function_exists( 'avelux_block_assets' ) ) {

	function avelux_block_assets() {

		wp_enqueue_style( 'avelux-block-assets', get_theme_file_uri( '/assets/css/block-editor-style.css' ), false );
	}
}
add_action( 'enqueue_block_editor_assets', 'avelux_block_assets' );

/**
 * Extend the default WordPress body classes.
 */
if ( !function_exists( 'avelux_filter_theme_body_classes' ) ) {

	function avelux_filter_theme_body_classes( $classes ) {

		global $wp_query, $wp_locale, $wp_styles;
		
		$classes[] = 'full-width';

		if ( is_singular() && ! is_front_page() ) {
			$classes[] = 'singular';
		}

		$sidebar_layout = 'hidden';
		$avelux_pace = 'disabled';
		$body_color = 'white';

		if ( function_exists( 'LTE' ) ) {

			$classes[] = 'lte-plugin-loaded';

			$avelux_pace = lte_get_option( 'page-loader' );
			if ( !empty($avelux_pace) AND !empty($avelux_pace['loader'])) {

				$avelux_pace = $avelux_pace;
			}

			$body_color = lte_get_option( 'global-body-bg' );
			$body_color_page = lte_get_meta( 'body-bg', $wp_query->get_queried_object_id() );
			if ( !empty($body_color_page) AND $body_color_page != 'default' ) {

				$body_color = $body_color_page;
			}

			$body_border = lte_get_meta( 'margin-layout', $wp_query->get_queried_object_id() );
			if ( !empty($body_border) AND $body_border == 'body-border' ) {

				$classes[] = "lte-body-border";
			}

			$currency_super = lte_get_option( 'currency_super' );
			if ( !empty($currency_super) ) $classes[] = 'lte-currency-super';


			$sidebar_layout = lte_get_meta( 'sidebar-layout', $wp_query->get_queried_object_id() );

			$bg_404 = lte_get_option( '404_bg' );
			if (! empty( $bg_404 ) ) {		

				$classes[] = 'lte-bg-404';
			}

			$current_scheme = lte_get_meta( 'color-scheme', $wp_query->get_queried_object_id() );
			if ( !empty( $current_scheme) ) {

				$classes[] = 'lte-color-scheme-'.esc_attr($current_scheme);

				$color_schemes = lte_get_option( 'color-schemes' );

				if ( !empty($color_schemes) ) {

					foreach ( $color_schemes as $scheme ) {

						if ( $scheme['slug'] == $current_scheme AND !empty($scheme['invert-button']) ) {

							$classes[] = 'lte-invert-color-main';
						}
					}
				}
			}

			if ( avelux_is_wc('woocommerce') ) {

				$classes[] = 'lte-product-style-' . esc_attr(lte_get_option( 'wc_product_style' ));
			}
		}
			else {

			if ( avelux_is_wc('woocommerce') ) {

				$classes[] = 'lte-product-style-default';
			}				
		}

		if ( !empty($body_color) AND $body_color != 'default' ) {

			$classes[] = "lte-body-".esc_attr($body_color)." lte-background-".esc_attr($body_color);
		}

		$classes[] = 'paceloader-'.esc_attr($avelux_pace);


		$sidebar_active = avelux_check_active_sidebar();
		if ( $sidebar_active === true ) {

			$sidebar_layout = 'visible';
		}

		if ( empty($sidebar_layout) OR $sidebar_layout == 'hidden' OR is_page_template( 'page-templates/full-width.php' ) OR !function_exists('LTE') ) {

			$classes[] = 'full-width';
			$classes[] = 'no-sidebar';
		}

		return $classes;
	}
}
add_filter( 'body_class', 'avelux_filter_theme_body_classes' );

/**
 * Extend the default WordPress post classes.
 */
if ( !function_exists( 'avelux_filter_theme_post_classes' ) ) {

	function avelux_filter_theme_post_classes( $classes ) {

		if ( ! post_password_required() && ! is_attachment() && has_post_thumbnail() ) {

			$classes[] = 'has-post-thumbnail';
		}

		return $classes;
	}
}
add_filter( 'post_class', 'avelux_filter_theme_post_classes' );

/**
 * Adds wp_kses allowed html tags
 */
if ( !function_exists( 'avelux_kses_allowed_html' ) ) {

	function avelux_kses_allowed_html($tags, $context) {

		switch($context) {

			case 'header': 
			  $tags = array( 
			    'br' => [],
			    'span' => [],
			    'em' => [],
			    'b' => [],
			    'p' => [],
			    'sup' => [],
			    'a' => array('href' => [], 'target' => []),
			  );
			  return $tags;
			case 'links': 
			  $tags = array( 
			    'span' => array('class' => []),
			    'a' => array('class' => [], 'href' => [], 'target' => []),
			  );
			  return $tags;
			case 'bio': 
			  $tags = array( 
			    'section' => array( 'class' => [] ),
			    'div' => array( 'class' => [] ),
			    'span' => array( 'class' => [] ),
			    'h1' => array( 'class' => [] ),
			    'h2' => array( 'class' => [] ),
			    'h3' => array( 'class' => [] ),
			    'h4' => array( 'class' => [] ),
			    'h5' => array( 'class' => [] ),
			    'h6' => array( 'class' => [] ),
			    'img' => array( 'class' => [], 'src' => [], 'alt' => [], 'width' => [], 'height' => [] ),
			    'b' => [],
			    'p' => array( 'class' => [] ),
			    'sup' => [],
			    'a' => array('class' => [], 'href' => [], 'target' => []),
			  );
			  return $tags;				  
			default: 
			  return $tags;
		}
	}
}
add_filter( 'wp_kses_allowed_html', 'avelux_kses_allowed_html', 10, 2);


/**
 * Changes text direction for certain page. In most cases used only for demo.
 */
if ( !function_exists( 'avelux_custom_text_direction' ) ) {

	function avelux_custom_text_direction() {

		global $wp_query, $wp_locale, $wp_styles;

		if ( function_exists('LTE') ) {

			$direction = lte_get_meta( 'direction', $wp_query->get_queried_object_id() );

			if ( !empty($direction) AND $direction != 'default' ) {

				if ( ! is_a( $wp_styles, 'WP_Styles' ) ) {
					$wp_styles = new WP_Styles();
				}
				if ( $direction == 'rtl') {

					$wp_locale->text_direction = $wp_styles->text_direction = 'rtl';
				}
					else {

					$wp_locale->text_direction = $wp_styles->text_direction = 'ltr';
				}
			}
		}
	}
}
add_action( 'get_header', 'avelux_custom_text_direction' );



/**
 * Flush out the transients used in avelux_categorized_blog.
 */
if ( !function_exists( 'avelux_action_theme_category_transient_flusher' ) ) {

	function avelux_action_theme_category_transient_flusher() {

		delete_transient( 'avelux_category_count' );
	}
}

add_action( 'edit_category', 'avelux_action_theme_category_transient_flusher' );
add_action( 'save_post', 'avelux_action_theme_category_transient_flusher' );



