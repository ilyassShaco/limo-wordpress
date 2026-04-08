<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Woocommerce Hooks
 */

/**
 * Changing WooCommerce archive wrapper
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20, 0 );
add_action('woocommerce_before_main_content', 'avelux_wc_wrapper_start', 10);

if ( !function_exists( 'avelux_wc_wrapper_start' ) ) {

	function avelux_wc_wrapper_start() {

		$avelux_sidebar = avelux_get_wc_sidebar_pos();

		$cols = 3;
		$classes = [];
		$page_width = 'narrow';

		if ( function_exists('LTE') ) {
			
			foreach ( array('xl', 'lg', 'md', 'sm', 'ms', 'xs') as $bp ) {

				if ( !empty( lte_get_option('wc_columns_' . $bp) ) ) {

					$cols = lte_get_option('wc_columns_' . $bp);
				}

				$classes[] = 'lte-cols-'.$bp.'-' . esc_attr( $cols );
			}

			$page_width = lte_get_option( 'shop_page_width' );
		}

		if ( is_active_sidebar( 'sidebar-wc' ) AND !empty( $avelux_sidebar ) ) {

	  		echo '<div class="lte-wc-wrapper margin-default '.implode(' ', $classes).'">
	  				<div class="row lte-sidebar-position-'.esc_attr($avelux_sidebar).'">';
	  		
	  		if ( $avelux_sidebar == 'left' ) {

		  		echo '<div class="col-xl-9 col-lg-8 col-md-12 col-xs-12 lte-text-page products-column-with-sidebar">';
	  		}
	  			else {

	  			echo '<div class="col-xl-9 col-lg-8 col-md-12 col-xs-12 lte-text-page products-column-with-sidebar" >';
  			}
		}
			else {

	  		echo '<div class="lte-wc-wrapper margin-default '.implode(' ', $classes).'">
	  		
	  				<div class="row centered">';
	  					
	  			if ( $page_width == 'narrow' ) {

		  			echo '<div class="col-xl-9 col-lg-12 col-ms-12 col-xs-12">';
	  			}
	  				else {

		  			echo '<div class="col-xl-12 col-lg-12 col-ms-12 col-xs-12">';
  				}
		}	  
	}
}

remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
add_action('woocommerce_after_main_content', 'avelux_wc_wrapper_end', 10);

if ( !function_exists( 'avelux_wc_wrapper_end' ) ) {

	function avelux_wc_wrapper_end() {

		echo '</div>';
	}
}

/**
 * Ordering Wrapper
 */

add_action( 'woocommerce_before_shop_loop',	'avelux_woocommerce_ordering_wrapper_start', 15 );

if ( !function_exists( 'avelux_woocommerce_ordering_wrapper_start' ) ) {

	function avelux_woocommerce_ordering_wrapper_start() {

		echo '<div class="lte-wc-order">';
	}
}

add_action( 'woocommerce_before_shop_loop',	'avelux_woocommerce_ordering_wrapper_end', 35 );

if ( !function_exists( 'avelux_woocommerce_ordering_wrapper_end' ) ) {

	function avelux_woocommerce_ordering_wrapper_end() {

		echo '</div>';
	}
}

/**
 * Archive Products and Catagories Wrapper
 */
add_action( 'woocommerce_before_subcategory',	'avelux_woocommerce_product_wrapper_start', 5 );
add_action( 'woocommerce_before_shop_loop_item', 'avelux_woocommerce_product_wrapper_start', 5 );

if ( !function_exists( 'avelux_woocommerce_product_wrapper_start' ) ) {

	function avelux_woocommerce_product_wrapper_start() {

		echo '<div class="lte-item">';
	}
}


/**
 * Displays Thumbnail with opened link hook
 */
add_action( 'woocommerce_before_subcategory', 'avelux_woocommerce_image_wrapper_start', 7 );
add_action( 'woocommerce_before_shop_loop_item', 'avelux_woocommerce_image_wrapper_start', 7 );
if ( !function_exists( 'avelux_woocommerce_image_wrapper_start' ) ) {

	function avelux_woocommerce_image_wrapper_start() {

		echo '<div class="lte-image">';
		
			// Additional button in image wrapper
			echo '<div class="lte-buttons-wrapper">';
			
				echo avelux_woocommerce_get_add_to_cart();
				echo avelux_woocommerce_get_view_product();

			echo '</div>';
	}
}


remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'avelux_woocommerce_archive_image', 10);
if ( !function_exists( 'avelux_wc_archive_image' ) ) {

	function avelux_woocommerce_archive_image() {

		global $product;

		$wc_id = $product->get_id();

		$style = '';
		if ( function_exists('LTE') ) {

			$featured = lte_get_meta('featured', $wc_id);
		}

		if ( !empty($featured) ) {

			echo woocommerce_get_product_thumbnail('avelux-wc-featured');
		}	
			else {

			echo woocommerce_get_product_thumbnail();

			// Adding alternative images on hover			
			if ( function_exists('LTE') ) {

				$wc_hover = lte_get_option( 'wc_hover_gallery' );
				if ( !empty($product) AND $wc_hover == 'enabled' ) {

					$item = new WC_product($wc_id);
					$attachment_ids = $item->get_gallery_image_ids();

					if ( !empty($attachment_ids) AND !empty($attachment_ids[0]) ) {

						$image_size = apply_filters( 'single_product_archive_thumbnail_size', 'woocommerce_thumbnail' );

						echo '<span class="lte-wc-photo-alt">' . wp_get_attachment_image($attachment_ids[0], $image_size) . '</span>';
					}
				}
			}
			
		}
	}
}

/**
 * Image link closing
 */
add_action( 'woocommerce_before_subcategory_title', 'woocommerce_template_loop_category_link_close', 12 );
add_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_link_close', 12 );

add_action( 'woocommerce_before_subcategory_title', 'avelux_woocommerce_image_wrapper_end', 15 );
add_action( 'woocommerce_before_shop_loop_item_title', 'avelux_woocommerce_image_wrapper_end', 15 );
if ( !function_exists( 'avelux_woocommerce_image_wrapper_end' ) ) {

	function avelux_woocommerce_image_wrapper_end() {

		echo '</div>';
	}
}


/**
 * Archive Products and Categories title wrapper
 */
add_action( 'woocommerce_before_subcategory_title',	'woocommerce_template_loop_category_link_open', 20 );

add_action( 'woocommerce_before_shop_loop_item_title', 'avelux_woocommerce_product_title_wrapper_start', 20 );

add_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_link_open', 22 );

if ( !function_exists( 'avelux_woocommerce_product_title_wrapper_start' ) ) {

	function avelux_woocommerce_product_title_wrapper_start($cat='') {

	    global $product;

	    $product_id = $product->get_id();
	    $cat_ = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'names')); // disabled

		echo '<div class="lte-item-descr">';


		if ( function_exists('LTE') ) {

			$style_query = get_query_var('wc_prod_style');
			if ( empty($style_query) OR $style_query != 'promo' ) avelux_get_wc_attribute();
		    $subheader = lte_get_meta('subheader');
		}

	    if ( !empty($subheader) ) {

	    	echo '<h6 class="lte-subheader">'.esc_html($subheader).'</h6>';
	    }		

	    if ( !empty($cat[0]) ){

	       echo '<span class="lte-cat-prod">'.$cat[0].'</span>';
	    }

	}
}


/**
 * Displaying excerpt
 */
add_action( 'woocommerce_after_shop_loop_item_title', 'avelux_woocommerce_title_wrapper_end', 7);
if ( !function_exists( 'avelux_woocommerce_title_wrapper_end' ) ) {

	function avelux_woocommerce_title_wrapper_end() {

		global $product;

		woocommerce_template_loop_product_link_close();
	

	    $cut = 10;
		$display_excerpt = 'enabled';
		if ( function_exists('LTE') ) {

			$display_excerpt = lte_get_option( 'wc_show_list_excerpt' );
			$cut = (int) lte_get_option( 'excerpt_wc_auto' );
		}

		$display_excerpt = apply_filters('lte_wc_display_excerpt', $display_excerpt);

		if ( $display_excerpt != 'disabled' ) {

			$cut = apply_filters('lte_wc_excerpt_size', $cut);

			echo '<div class="lte-excerpt">';

			if ( $cut == -1 ) {

				echo apply_filters('the_excerpt', get_the_excerpt());
			}
				else {

				echo nl2br(avelux_cut_words(apply_filters('the_excerpt', get_the_excerpt()), $cut, ''));
			}
			echo '</div>';
		}		
	}
}

add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );


/**
 * Product and Category wrapper end
 */
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5);
add_action( 'woocommerce_after_shop_loop_item',	'avelux_woocommerce_product_wrapper_end', 20 );
if ( !function_exists( 'avelux_woocommerce_product_wrapper_end' ) ) {

	function avelux_woocommerce_product_wrapper_end($cat='') {

		global $product;


		$wc_show_more = 'disabled';
		if ( function_exists('LTE') )  {

			$wc_show_more = lte_get_option( 'wc_show_more' );
			$more_query = get_query_var('wc_show_more');
			if ( $wc_show_more == 'enabled'  OR !empty($more_query) ) {

				echo '<a href="'.get_permalink( $product->get_id() ).'" class="lte-btn-more lte-btn">'.
						esc_html__('More Info', 'avelux').
				'</a>';
			}
		}
		
		echo '</div>';
	}
}

remove_action( 'woocommerce_after_subcategory',	'woocommerce_template_loop_category_link_close', 10);
add_action( 'woocommerce_after_subcategory', 'avelux_woocommerce_category_wrapper_end', 20 );
if ( !function_exists( 'avelux_woocommerce_category_wrapper_end' ) ) {

	function avelux_woocommerce_category_wrapper_end($cat='') {

		echo '</a></div>';
	}
}

/**
 * Changing order of archive star reviews
 */
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
add_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_rating', 35 );
add_action( 'woocommerce_before_shop_loop_item_title', 'avelux_woocommerce_template_loop_rating', 35 );

if ( !function_exists( 'avelux_woocommerce_template_loop_rating' ) ) {

	function avelux_woocommerce_template_loop_rating() {

		global $product;

		if ( empty($product->get_average_rating()) AND !empty(get_query_var('wc_force_stars')) ) {

			echo wc_get_rating_html( mt_rand(4,5) );
		}
	}
}



/**
 * Getting default WooCommerce button
 * We are using buffering method to support correct WooCommerce hooks without changing templates
 */
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
add_action( 'woocommerce_after_shop_loop_item', 'avelux_woocommerce_template_loop_add_to_cart', 35 );
if ( !function_exists( 'avelux_woocommerce_get_add_to_cart' ) ) {

	function avelux_woocommerce_get_add_to_cart( $args = array() ) {

		ob_start();
		woocommerce_template_loop_add_to_cart();
		$add_to_cart_escaped = explode('</a>', ob_get_contents());
		ob_end_clean();

		$add_to_cart_escaped[0] .= '</a>';
		$add_to_cart_escaped[0] = str_replace(array('"button', ' button', '">', '</a>'), array('"lte-btn btn-xs btn-main color-hover-black', ' lte-btn btn-xs btn-main btn color-hover-black', '"><span class="lte-btn-inner"><span class="lte-btn-before"></span>', '<span class="lte-btn-after"></span></span></a>'), $add_to_cart_escaped[0]);

		$add_to_cart_escaped[0] = str_replace('role="lte-btn btn-xs btn-main color-hover-black"', 'role="button"', $add_to_cart_escaped[0]);

		$add_to_cart_escaped[0] = preg_replace( '/<span[^>]*class="[^"]*screen-reader-text[^"]*"[^>]*>[\s\S]*?<\/span>/i', '', $add_to_cart_escaped[0] );

		unset($add_to_cart_escaped[1]);

		return implode($add_to_cart_escaped);
	}
}

add_filter( 'woocommerce_loop_add_to_cart_link', function( $html ) {
    $html = preg_replace( '/\saria-describedby="[^"]*"/i', '', $html );
    return $html;
}, 20 );


if ( !function_exists( 'avelux_woocommerce_template_loop_add_to_cart' ) ) {

	function avelux_woocommerce_template_loop_add_to_cart() {

		echo '<div class="lte-wc-bottom-btns">';

			echo avelux_woocommerce_get_add_to_cart();

		echo '</div>';
	}
}

if ( !function_exists( 'avelux_woocommerce_get_view_product' ) ) {

	function avelux_woocommerce_get_view_product() {

		global $product;

		if ( !empty($product) ) return '<a href="'.get_permalink( $product->get_id() ).'" class="lte-wc-view"></a>';
	}
}



add_action( 'woocommerce_after_shop_loop_item',	'avelux_woocommerce_product_wrapper_whole_close', 50 );

if ( !function_exists( 'avelux_woocommerce_product_wrapper_whole_close' ) ) {

	function avelux_woocommerce_product_wrapper_whole_close() {

		echo '</div>';
	}
}

/**
 * Replaces image size for featured products and adds alternative image
 */
add_filter( 'post_class', 'avelux_filter_product_post_class', 10, 3 );
if ( !function_exists( 'avelux_filter_product_post_class' ) ) {

	function avelux_filter_product_post_class( $classes, $class, $post_id ){

		global $product;

	    if ( !empty(get_The_ID()) AND get_post_type(get_The_ID()) == 'product' AND function_exists('LTE')) {

			$featured = lte_get_option(get_The_ID(), 'featured');
			if ( !empty($featured) ) {

			    $classes[] = 'lte-featured-product';
			}

			$wc_hover = lte_get_option( 'wc_hover_gallery' );
			$item = new WC_product($product->get_id());
			$attachment_ids = $item->get_gallery_image_ids();
			if ( $wc_hover == 'enabled' AND !empty($attachment_ids) ) {

				$classes[] = 'lte-product-hover-gallery';
			}
	    }

		return $classes;
		
	}
}

function avelux_wc_select2() {

     if ( avelux_is_wc('shop') OR  avelux_is_wc('product') ) {

        wp_enqueue_script( 'select2' );
        wp_enqueue_style( 'select2' );
    }
}
add_action( 'wp_enqueue_scripts', 'avelux_wc_select2' );

/**
 * Adding New label
 */
add_action( 'woocommerce_before_shop_loop_item_title', 'avelux_woocommerce_product_loop_new_label', 9 );
if ( !function_exists('avelux_woocommerce_product_loop_new_label') ) {

	function avelux_woocommerce_product_loop_new_label() {

		$product_date = strtotime( get_the_time( 'Y-m-d' ) );

		if ( function_exists('LTE') ) {

			$new_days = lte_get_option( 'wc_new_days' );
		}
		
		$item = wc_get_product( get_the_ID() );
		if ( empty($new_days)) {

			$new_days = 0;
		}

		if ( !$item->is_on_sale() AND ( time() - ( 60 * 60 * 24 * $new_days ) ) < $product_date ) {

			echo '<span class="lte-wc-new">' . esc_html__( 'New', 'avelux' ) . '</span>';
		}
	}
}

/**
 * Changing Sale label
 */
add_filter('woocommerce_sale_flash', 'avelux_custom_sale_text', 10, 3);
if ( ! function_exists('avelux_custom_sale_text')) {
    function avelux_custom_sale_text($text, $post, $_product) {

        if ( $_product->is_type('variable') ) {
            $percentage = 0;
            foreach ( $_product->get_children() as $child_id ) {
                $variation = wc_get_product( $child_id );
                $regular_price = (float) $variation->get_regular_price();
                $sale_price    = (float) $variation->get_sale_price();

                if ( $regular_price > 0 && $sale_price > 0 ) {
                    $discount = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
                    if ( $discount > $percentage ) {
                        $percentage = $discount;
                    }
                }
            }
        } else {
            $regular_price = (float) $_product->get_regular_price();
            $sale_price    = (float) $_product->get_sale_price();

            $percentage = 0;
            if ( $regular_price > 0 && $sale_price > 0 ) {
                $percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
            }
        }

        if ( $percentage > 0 ) {
            return '<span class="onsale">-' . $percentage . '%</span>';
        } else {
            return $text;
        }
    }
}

/**
 * Removing default H1 title for products
 */

remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10);
add_action('woocommerce_single_product_summary', 'woocommerce_show_product_sale_flash', 3);

remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 3);
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Changing default WooCommerce columns to custom with support of responsive values from theme settings
 */
add_filter('loop_shop_columns', 'avelux_wc_loop_columns');
if (!function_exists('avelux_wc_loop_columns')) {

	function avelux_wc_loop_columns() {

	    if ( function_exists('LTE') ){

			return 128; // Used for custom number columns
	    }		
	    	else {

			return 3;
    	}
	}
}

add_filter( 'loop_shop_per_page', 'avelux_wc_loop_shop_per_page', 20 );
if (!function_exists('avelux_wc_loop_shop_per_page')) {

	function avelux_wc_loop_shop_per_page( $cols ) {

	    if ( function_exists('LTE') ){

			$rows = lte_get_option( 'wc_per_page' );
			return $rows;
	    }		
	    	else {

			return 6;
    	}
	}
}

add_filter( 'woocommerce_get_related_product_tag_terms', function( $term_ids, $product_id ){
    return array();
}, 10, 2 );

add_filter( 'woocommerce_output_related_products_args', 'avelux_related_products_args', 20 );
if ( !function_exists('avelux_related_products_args') ) {

	function avelux_related_products_args( $args ) {

	    if ( function_exists('LTE') ){

			$args['posts_per_page'] = lte_get_option( 'wc_related_total' );
			$args['columns'] = lte_get_option( 'wc_related_columns' );
	    }		
	    	else {

			$args['posts_per_page'] = 3;
			$args['columns'] = 3;
    	}

		return $args;
	}
}

add_filter('woocommerce_cross_sells_total', 'avelux_crossell_total');
if ( !function_exists('avelux_crossell_total') ) {

	function avelux_crossell_total($total) {

	    if ( function_exists('LTE') ){

			return lte_get_option( 'wc_cross_sells_total' );
	    }		
	    	else {

			return 2;
    	}
	}
}

if ( function_exists('LTE') ) {

	$wc_cross_sell = lte_get_option( 'wc_cross_sell' );
	if ( $wc_cross_sell == 'disabled' ) {

		remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
	}

	$wc_related = lte_get_option( 'wc_related' );
	if ( $wc_related == 'disabled' ) {
	
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
	}
}


add_filter( 'woocommerce_add_to_cart_fragments', 'avelux_refresh_mini_cart_count');
if ( !function_exists('avelux_refresh_mini_cart_count') ) {

	function avelux_refresh_mini_cart_count($fragments){
	    
		$fragments['.lte-count'] = avelux_get_mini_cart_count();

	    return $fragments;
	}
}

if ( !function_exists('avelux_get_mini_cart_count') ) {

	function avelux_get_mini_cart_count(){

		$count = 0;
		if ( !is_null(WC()->cart) ) {

			$count = WC()->cart->get_cart_contents_count();
		}
	    
	    $out = '<span class="lte-count lte-items-'.esc_attr($count).'">'.esc_html($count).'</span>';

	    return $out;
	}
}


add_action( 'woocommerce_product_meta_end', 'avelux_single_product_meta_add', 15 );
if ( !function_exists('avelux_single_product_meta_add') ) {

	function avelux_single_product_meta_add(){
	   
		if ( function_exists('LTE') ) {

			lte_wc_single_info();
		}
	}
}

add_filter('woocommerce_shortcode_products_wrapper_classes', 'avelux_wc_class_to_products_wrapper', 10, 2);
if ( !function_exists('avelux_wc_class_to_products_wrapper') ) {
	function avelux_wc_class_to_products_wrapper($classes, $attributes) {

	    $classes[] = 'lte-product-style-' . esc_attr(lte_get_option( 'wc_product_style' ));

	    return $classes;
	}			
}

if ( !function_exists('avelux_wc_get_attributes') ) {

	function avelux_wc_get_attributes() {

	    $attributes = [];
	    $taxonomies = wc_get_attribute_taxonomies();

	    if (!empty($taxonomies)) {

	        foreach ($taxonomies as $taxonomy) {

	            $attribute_taxonomy = wc_attribute_taxonomy_name($taxonomy->attribute_name);
	            $attribute_id = $taxonomy->attribute_id;

	            $show_in_archive = get_option( "wc_attribute_lte_show_in_archive-$attribute_id" );

	            if ($show_in_archive === '1') {
	                $attributes[] = $taxonomy->attribute_name;
	            }
	        }
	    }

	    return $attributes;
	}
}

if ( !function_exists('avelux_get_wc_attribute') ) {

	function avelux_get_wc_attribute() {

	    global $product;

	    $attributes_to_show = avelux_wc_get_attributes();

	    if (!empty($attributes_to_show)) {
	        echo '<div class="lte-product-attributes">';

	        foreach ($attributes_to_show as $attribute) {
	            
	            $attribute_taxonomy = 'pa_' . $attribute;
	            $terms = wc_get_product_terms($product->get_id(), $attribute_taxonomy, ['fields' => 'names']);

	            if (!empty($terms)) {

	                echo '<span>' . implode(', ', $terms) . '</span>';
	            }
	        }

	        echo '</div>';
	    }
	}
}


