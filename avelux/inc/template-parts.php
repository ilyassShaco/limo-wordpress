<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * Functions which displays html parts of theme on output
 */

/**
 * Opening and close wrappers
 */
if ( !function_exists('avelux_wrapper_open') ) {

	function avelux_wrapper_open() {

		echo '<div class="container main-wrapper">';
	}
	add_action( 'avelux_wrapper_open', 'avelux_wrapper_open' );

	function avelux_wrapper_close() {

		echo '</div>';
	}	
	add_action( 'avelux_wrapper_close', 'avelux_wrapper_close' );

	function avelux_content_open() {

		$header_wrapper = avelux_get_pageheader_wrapper();
		$navbar_layout = avelux_get_navbar_layout();

		if ( empty($navbar_layout[1]) ) {

			$navbar_layout = [];
			$navbar_layout[1] = 'transparent-full';
		}

		echo '<div class="lte-content-wrapper '.esc_attr($header_wrapper.' lte-layout-'.$navbar_layout[1]).'">';
	}
	add_action( 'avelux_content_open', 'avelux_content_open' );

	function avelux_content_close() {

		echo '</div>';
	}
	add_action( 'avelux_content_close', 'avelux_content_close' );

	function avelux_footer_open() {

		global $wp_query;

		$footer_layout = $default = 'default';

	    if ( function_exists( 'LTE' ) ) {

	        $footer_layout = lte_get_meta( 'footer-layout', $wp_query->get_queried_object_id() );   
	    }

	    if ( is_null($footer_layout) ) {

	    	$footer_layout = $default;
	    }

	    $footer_layout = apply_filters ('avelux_copyright_layout', $footer_layout);

		echo '<div class="lte-footer-wrapper lte-footer-layout-'.esc_attr($footer_layout).'">';
	}
	add_action( 'avelux_footer_open', 'avelux_footer_open' );

	function avelux_footer_close() {

		echo '</div>';
	}
	add_action( 'avelux_footer_close', 'avelux_footer_close' );	
}


/**
 * Display html code with topbar section
 */
if ( !function_exists( 'avelux_the_topbar_block' ) ) {

	function avelux_the_topbar_block() {

		global $wp_query;

	    if ( function_exists( 'LTE' ) ) {

	    	$topbar_layout = 'hidden';
	        $topbar_layout = lte_get_option( 'topbar' );

	        if ( $topbar_layout != 'hidden' ) {

	        	$topbar_id = lte_get_option( 'topbar-section' );
	        }

        	$topbar_layout_page = lte_get_meta( 'topbar-layout', $wp_query->get_queried_object_id() );    	
	        if ( $topbar_layout_page == 'hidden' AND $topbar_layout_page != 'default' ) {

	        	unset($topbar_id);
	        }
	        	else
	        if ( !empty($topbar_layout_page) && $topbar_layout_page != 'default' ) {

	        	$topbar_id = $topbar_layout_page;
        	}

	        if ( !empty($topbar_id) && $topbar_id != 'disabled' ) {

				if ( function_exists('pll_get_post') ) {

					if ( !empty(pll_get_post($topbar_id)) ) $topbar_id = pll_get_post($topbar_id);
				}
					else
				if ( has_filter('wpml_object_id') ) {

					$topbar_id = apply_filters( 'wpml_object_id', $topbar_id, 'sections' );
				}

	        	if ($topbar_layout == 'desktop') {

	        		$topbar_class = ' hidden-ms hidden-xs hidden-sm';
	        	}
	        		else
	        	if ($topbar_layout == 'desktop-tablet') {

	        		$topbar_class = ' hidden-ms hidden-xs';
	        	}	    
	        		else
	        	if ($topbar_layout == 'mobile') {

	        		$topbar_class = ' visible-ms visible-xs';
	        	}	    	        	    	
	        		else {

	        		$topbar_class = '';
	        	}

	            echo '<div class="lte-topbar-block'.esc_attr($topbar_class).'">';

          			echo avelux_get_the_topbar_block($topbar_id);

	            echo '</div>';

	            return true;
	        }

	        return false;
	    }

	    return false;
	}

	/**
	 * Generates elementor view ready for display
	 */
	function avelux_get_the_topbar_block($topbar_id) {

        if ( class_exists("\\Elementor\\Plugin") ) {

                $pluginElementor = \Elementor\Plugin::instance();
                return $pluginElementor->frontend->get_builder_content_for_display($topbar_id);
        }	  		
	}
}

/**
 * Display html code of "before footer" section
 */
if ( !function_exists( 'avelux_the_before_footer' ) ) {

	function avelux_the_before_footer() {

		global $wp_query;

		if ( is_404() ) {

			return false;
		}

	    if ( function_exists( 'LTE' ) ) {

	    	$layout_page = lte_get_meta( 'before-footer-layout', $wp_query->get_queried_object_id() );

	    	// Getting global settings
        	if ( !empty( $layout_page ) AND $layout_page != 'default' ) {

        		$id = $layout_page;
        	}
        		else
        	if ( $layout_page !== '' ) {

        		$id = lte_get_option( 'before-footer-section' );
       		}

        	if ( !empty( $id ) ) {

				if ( function_exists('pll_get_post') ) {

					$page_id = pll_get_post($id);
				}
					else
				if ( has_filter('wpml_object_id') ) {

					$page_id = apply_filters( 'wpml_object_id', $id, 'sections' );
				}

        		if ( empty($page_id) ) $page_id = $id;
        	}
        	
	        if ( !empty($page_id) && $page_id != 'disabled' ) {

	            echo '<div class="lte-before-footer-wrapper"><div class="lte-before-footer"><div class="lte-container">';
	            echo avelux_get_the_before_footer($page_id);
	            echo '</div></div></div>';
	        }        	
	    }

	    return true;
	}


	/**
	 * Generates elementor view ready for display
	 */
	function avelux_get_the_before_footer($section_id) {

        if ( class_exists("\\Elementor\\Plugin") ) {

                $pluginElementor = \Elementor\Plugin::instance();
                return $pluginElementor->frontend->get_builder_content_for_display($section_id);
        }	  		
	}		

}

/**
 * Display html code with footer subscribe section
 */
if ( !function_exists( 'avelux_the_subscribe_block' ) ) {
	
	function avelux_the_subscribe_block() {

		global $wp_query, $avelux_sections_list;

	    if ( function_exists( 'LTE' ) ) {

	        $copyright_layout = lte_get_meta( 'footer-layout', $wp_query->get_queried_object_id() );
	        if ( $copyright_layout == 'simple' OR $copyright_layout == 'copyright' OR $copyright_layout == 'copyright-transparent' ) {

	        	return false;	
	        }    	

	        if ( is_404() ) {

	        	return false;
	        }

	    	$subscribe_layout = 'visible';

	        $subscribe_id = $subscribe_layout_global = lte_get_option( 'subscribe-section' );

        	$subscribe_layout_page = lte_get_meta( 'subscribe-layout', $wp_query->get_queried_object_id() );

        	$subscribe_layout_page = apply_filters('subscribe_layout_page', $subscribe_layout_page);

        	if ( $subscribe_layout_page == 'force' ) {

        		$avelux_sections_list = avelux_get_sections();
        		$subscribe_id = array_key_first($avelux_sections_list['subscribe']);
        		$subscribe_layout_global = $subscribe_layout = 'visible';
        	}

	        if ( !empty($subscribe_id) ) {

		        if ( !empty($subscribe_layout_global) ) {

		        	$subscribe_layout = 'visible';
		        }
		            else
		        if ( $subscribe_layout_global == 'hidden' OR empty($subscribe_layout_global) ) {

		        	$subscribe_layout = 'disabled';
		        }

		        if ( $subscribe_layout != 'disabled' ) {

		        	$subscribe_layout_page = lte_get_meta( 'subscribe-layout', $wp_query->get_queried_object_id() );
			        if ( $subscribe_layout_global == 'default' OR $subscribe_layout_page == 'disabled' ) {

			        	$subscribe_layout = $subscribe_layout_page;
			        }

		        	if ( !empty( $subscribe_id ) ) {

						if ( function_exists('pll_get_post') ) {

							$page_id = pll_get_post($subscribe_id);
						}
							else
						if ( has_filter('wpml_object_id') ) {

							$page_id = apply_filters( 'wpml_object_id', $subscribe_id, 'sections' );
						}
							

		        		if (empty($page_id)) $page_id = $subscribe_id;
		        	}
		        }

		        if ( !empty($page_id) AND !empty($subscribe_layout) AND $subscribe_layout != 'disabled' ) {


		            echo '<div class="subscribe-wrapper"><div class="container"><div class="subscribe-block">';
		            echo avelux_get_the_subscribe_block($page_id);
		            echo '</div></div></div>';
		        }
		        
		    }
	    }

	    return true;
	}

	/**
	 * Generates elementor view ready for display
	 */
	function avelux_get_the_subscribe_block($subscribe_id) {

        if ( class_exists("\\Elementor\\Plugin") ) {

            $pluginElementor = \Elementor\Plugin::instance();
            return $pluginElementor->frontend->get_builder_content_for_display($subscribe_id);
        }
	}	
}

/**
 * Displays Footer widgets block
 */
if ( !function_exists( 'avelux_the_footer_elementor' ) ) {

	function avelux_the_footer_block() {

		global $wp_query;

	    if ( function_exists( 'LTE' ) ) {

	    	$copyright_layout = lte_get_meta( 'footer-layout', $wp_query->get_queried_object_id() );

	    	if ( empty($copyright_layout) )	$copyright_layout = 'default';


	    	if ( $copyright_layout == 'simple' OR $copyright_layout == 'copyright' OR $copyright_layout == 'copyright-transparent' ) {

	    		return false;
	    	}

	        if ( is_404() ) {

	        	return false;
	        }

	    	$layout = 'visible';

	        $layout_global = lte_get_option( 'footer-section' );
        	$section_id = lte_get_option( 'footer-section' );

	        if ( !empty($section_id) ) {

		        if ( !empty($layout_global) ) {

		        	$layout = 'visible';
		        }
		            else
		        if ( $layout_global == 'hidden' OR empty($layout_global) ) {

		        	$layout = 'disabled';
		        }

		        if ( $layout != 'disabled' ) {

		        	$layout_page = lte_get_meta( 'footer-layout', $wp_query->get_queried_object_id() );
			        if ( $layout_global == 'default' OR $layout_page == 'disabled' ) {

			        	$layout = $layout_page;
			        }

		        	if ( !empty( $section_id ) ) {

						if ( function_exists('pll_get_post') ) {

							$page_id = pll_get_post($section_id);
						}
							else
						if ( has_filter('wpml_object_id') ) {

							$page_id = apply_filters( 'wpml_object_id', $section_id, 'sections' );
						}

		        		if ( empty($page_id) ) $page_id = $section_id;
		        	}
		        }


		        if ( !empty($page_id) AND !empty($layout) AND $layout != 'disabled' ) {

		            echo '<div class="footer-wrapper"><div class="lte-container"><div class="footer-block lte-footer-widget-area">';
		            echo avelux_get_the_footer_block($page_id);
		            echo '</div></div></div>';
		        }	    

		    }
	    }

	    return true;
	}
	/**
	 * Generates elementor view ready for display
	 */
	function avelux_get_the_footer_block($section_id) {

        if ( class_exists("\\Elementor\\Plugin") ) {

        	$content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($section_id);
        	$content = apply_filters( 'lte_filter_section', $content, $section_id );
            return $content;
        }
	}		
}



/**
 * Display logo
 */
if ( !function_exists( 'avelux_get_the_logo' ) ) {

	function avelux_get_the_logo( $layout = null ) {
	
		$srcset = '';
		$logo_width = '';
		$logo_height = '';

		$html = '';
		$html .= '<a class="lte-logo" href="'. esc_url( home_url( '/' ) ) .'">';

		if ( function_exists('LTE') ) {

			$logo_hide = lte_get_option( 'logo_hide' );	
			if ( !empty($logo_hide) ) {

				return; // Empty logo
			}

			$current_scheme =  apply_filters ('avelux_current_scheme', array());

			if ($current_scheme == 'default') {

				$current_scheme = 1;
			}

			$color_schemes = array();
			$color_schemes_ = lte_get_option( 'color-schemes' );
			if ( !empty($color_schemes_) ) {

				foreach ($color_schemes_ as $v) {

					$color_schemes[$v['slug']] = $v;
				}			
			}

			if ( !empty($current_scheme) AND $current_scheme != 'default' ) {

				if (!empty( $color_schemes[$current_scheme]['logo'])) {

					if ( empty($layout) OR $layout == 'black' ) {

						$logo = $color_schemes[$current_scheme]['logo'];
						$logo_2x = $color_schemes[$current_scheme]['logo_2x'];
					}
						else
					if ( $layout == 'white' ) {

						$logo = $color_schemes[$current_scheme]['logo_white'];
						$logo_2x = $color_schemes[$current_scheme]['logo_white_2x'];
					}

				}
			}
		
			if ( empty($logo) ) {

				if ( empty($layout) OR $layout == 'black' OR $layout == 'default' ) {

					$logo = lte_get_option( 'logo' );
					$logo_2x = lte_get_option( 'logo_2x' );
				}
					else
				if ( $layout == 'white' ) {

					$logo = lte_get_option( 'logo_white' );
					$logo_2x = lte_get_option( 'logo_white_2x' );					
				}
			}



			if ( !empty($logo) ) {

				if ( is_array( $logo ) ) {
					if ( !empty( $logo['width'] ) && !empty( $logo['height'] ) ) {
						$logo_width  = (int) $logo['width'];
						$logo_height = (int) $logo['height'];
					} elseif ( !empty( $logo['attachment_id'] ) ) {
						$meta = wp_get_attachment_metadata( $logo['attachment_id'] );
						if ( !empty( $meta['width'] ) && !empty( $meta['height'] ) ) {
							$logo_width  = (int) $meta['width'];
							$logo_height = (int) $meta['height'];
						}
					}
				}
				$logo = $logo['url'];
			}

			if ( !empty($logo_2x) ) {

				$logo_2x = $logo_2x['url'];
			}

			if ( !empty($logo) AND !empty($logo_2x) ) {

				$srcset = array();
				$srcset[] = $logo .' 1x';
				$srcset[] = $logo_2x .' 2x';

				$srcset = implode(',', $srcset);
			}

		}

		if ( empty( $logo ) ) {

			if ( !empty($layout) AND $layout == 'white' ) {

				$logo = get_template_directory_uri() . '/assets/images/logo-white.png';
			}
				else {

				$logo = get_template_directory_uri() . '/assets/images/logo.png';
			}
		}

		if ( !empty($srcset) ) {

			$html .= '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( get_bloginfo( 'title' ) ) . '" srcset="' . esc_attr( $srcset ) . '">';
		}
			else {

			$html .= '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( get_bloginfo( 'title' ) ) . '"' . ( $logo_width && $logo_height ? ' width="' . esc_attr( $logo_width ) . '" height="' . esc_attr( $logo_height ) . '"' : '' ) . '>';
		}

		$html .= '</a>';

		return $html;
	}

	function avelux_the_logo( $layout = null ) {

		echo avelux_get_the_logo($layout);
	}
}

/**
 * Display H1 header
*/
if ( !function_exists( 'avelux_the_h1' ) ) {

	function avelux_the_h1() {

		$title = avelux_get_the_h1();
		if ( !empty($title) ) {

			$len = 0;
			$class = '';

			if ( function_exists('mb_strlen') ) {

				$len = mb_strlen($title);
			}

			if ( $len > 30 ) {

				$class = ' long';
			}

			echo '<div class="lte-header-h1-wrapper"><h1 class="lte-header'.esc_attr($class).'">' . wp_kses( $title, 'header' ) . '</h1></div>';
		}
	}
}

/**
 * Displays shape in a page header
 */
if ( !function_exists( 'avelux_the_header_shape' ) ) {

	function avelux_the_header_shape() {

		if ( function_exists( 'LTE' ) ) {

			if ( !empty(lte_get_option( 'pageheader-shape' )) AND lte_get_option( 'pageheader-shape' ) != 'disabled' ) {

				echo '<div class="lte-header-shape lte-header-shape-bottom" aria-hidden="true" data-negative="false">
	<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 40.5" preserveAspectRatio="none">
<path class="lte-shape-fill" d="M0,0.1v38.4c103.7-0.4,192.3-25,339.3-25c148.2,0,345.2,41.6,488.4,17.1C971,6,1044.8-5,1168.2,13.8
	c123.1,18.8,222.6,25.4,431.8,11.3v-25C1600,0.1,0,0.1,0,0.1z"></path>
	</svg>		
</div>';
			}
		}
	}
}


/**
 * Displays shape in a page header
 */
if ( !function_exists( 'avelux_the_footer_shape' ) ) {

	function avelux_the_footer_shape() {

		if ( function_exists( 'LTE' ) ) {

			if ( lte_get_option( 'pageheader-shape' ) ) {

				echo '<div class="lte-footer-wave" aria-hidden="true">
    <svg viewBox="0 0 1600 200" preserveAspectRatio="none">
      <path d="M0,60 C200,110 450,0 700,80 C950,160 1250,120 1600,70 L1600,200 L0,200 Z"></path>
    </svg>
  </div>
';
			}
		}
	}
}



/**
 * Displays page overlay, if enabled
 * also adds theme page loader code
 */
if ( !function_exists( 'avelux_the_pageloader_overlay' ) ) {

	function avelux_the_pageloader_overlay() {

		if ( function_exists( 'LTE' ) && empty($_GET['action']) && empty($_GET['elementor-preview']) ) {

			$pace['loader'] = lte_get_option( 'page-loader' );

			if ( !empty($pace) AND ((!empty($pace['loader']) AND $pace['loader'] != 'disabled') OR 
			   ( !empty($pace) AND $pace['loader'] != 'disabled') ) ) {

				$preloader_attr = '';
				if ( !empty( $pace['loader'] ) && $pace['loader'] === 'icon' ) {
					$page_loader_icon = lte_get_option( 'page-loader-icon' );
					if ( !empty( $page_loader_icon ) ) {
						$preloader_attr = ' data-pace-icon="' . esc_attr( $page_loader_icon ) . '"';
					}
				}
				echo '<div id="lte-preloader"' . $preloader_attr . '></div>';
			}
		}
	}

	add_action( 'wp_body_open', 'avelux_the_pageloader_overlay' );
}

/**
 * Print copyrights in footer
 */
if ( !function_exists( 'avelux_the_copyrights' ) ) {

	function avelux_the_copyrights() {

		if ( function_exists( 'LTE' ) ) {

			$avelux_copyrights = lte_get_option( 'copyrights' );

			if ( !empty($avelux_copyrights) ) {

				echo do_shortcode(wp_kses_post( $avelux_copyrights));
			}
		}

		if ( empty($avelux_copyrights) ) {

			echo '<p>'. esc_html__( 'Like-themes &copy; All Rights Reserved - 2026', 'avelux' ) .'</p>';
		}
	}
	
}


/**
 * Footer copyright block
 */
if ( !function_exists( 'avelux_the_copyrights_section' ) ) {

	function avelux_the_copyrights_section() {

		global $wp_query;

		$default = 'default';
	    $copyright_layout = $default;
	    if ( function_exists( 'LTE' ) ) {

	        $copyright_layout = lte_get_meta( 'footer-layout', $wp_query->get_queried_object_id() );

	        $avelux_logo = lte_get_option( 'logo' );

		    if ( is_null($copyright_layout) ) {

		    	$copyright_layout = $default;
		    }

	        if ( $copyright_layout == 'default' ) {
		    
		    	$copyright_layout = lte_get_option( 'footer-layout-default' );
		    }
	    }

	    $copyright_layout = apply_filters ('avelux_copyright_layout', $copyright_layout);

	    if ( is_null($copyright_layout) ) {

	    	$copyright_layout = $default;
	    }

	    if ( $copyright_layout != 'disabled'):

		?>
		<footer class="copyright-block <?php echo 'copyright-layout-'.esc_attr($copyright_layout); ?>">
			<div class="container">
	            <?php

					if ( !empty($copyright_layout) AND $copyright_layout == 'simple' ) {

						if ( !empty($avelux_logo) ) {

							echo '<span class="logo-footer">'.wp_get_attachment_image( $avelux_logo['attachment_id'], 'full' ).'</span>';
						}

						avelux_the_social_footer();
					}

	                avelux_the_copyrights();
	            ?>
			</div>
		</footer>
		<?php
		endif;
	}
}

/**
 * Displays go top icon
 */
if ( !function_exists( 'avelux_the_go_top' ) ) {

	function avelux_the_go_top() {

		if ( function_exists( 'LTE' ) ) {

           	$class = array();
    		$go_top = lte_get_option( 'go_top_visibility');
	        $go_top_pos = lte_get_option( 'go_top_pos');
	        $go_top_img = lte_get_option( 'go_top_img');
	        $go_top_icon = lte_get_option( 'go_top_icon');
	        $go_top_bg_icon = lte_get_option( 'go_top_bg_icon');
	        $go_top_text = lte_get_option( 'go_top_text');
	        $go_top_rotate = lte_get_option( 'go_top_rotate');

			if ( $go_top != 'hidden' ) {

				$class[] = $go_top_pos;

        		if ( $go_top == 'desktop' ) {

        			$class[] = 'hidden-xs hidden-ms';
        		}	
        			else
        		if ( $go_top == 'mobile' ) {

        			$class[] = 'visbile-xs visible-ms';
       			}

	            if ( !empty($go_top_img) ) {
	                
	                $class[] = 'lte-go-top-img';
	            }

	            if ( !empty($go_top_icon) ) {
	                
	                $class[] = 'lte-go-top-icon';
	            }

	            if ( !empty($go_top_rotate) ) {
	                
	                $class[] = 'lte-go-top-rotate';
	            }	

	            if ( !empty($go_top_bg_icon) ) {

	            	$class[] = 'lte-go-top-animated';
	            }            

            	echo '<a href="#" class="lte-go-top '.esc_attr(implode(' ', $class)).'">';

            		if ( !empty($go_top_img['id']) ) {

                		echo wp_get_attachment_image( $go_top_img['id'], 'full' );
                	}

                	if ( !empty($go_top_bg_icon) ) {

            			echo '<span class="go-top-rotate-icon '.esc_attr($go_top_bg_icon).'"></span>';
            			echo '<span class="go-top-center-icon  '.esc_attr($go_top_icon).'"></span>';
            		}
            			else
                	if ( !empty($go_top_icon) ) {

            			echo '<span class="go-top-icon-v2 '.esc_attr($go_top_icon).'"></span>';
            		}

            		if ( !empty( $go_top_text ) ) {

                		echo '<span class="go-top-header">'.esc_html($go_top_text).'</span>';
                	}

            	echo '</a>';
			}
		}
	}

	add_action( 'wp_footer', 'avelux_the_go_top' );
}

/**
 * Blog related posts
 */
if ( !function_exists( 'avelux_related_posts' ) ) {

	function avelux_related_posts($id) {

		if ( !function_exists('LTE') ) {

			return false;
		}

		$tags = wp_get_post_tags($id);

		if ( !empty( $tags ) ) {

			$tags_in = array();
			foreach ( $tags as $t ) {

				$tags_in[] = $t->term_id;
			}

			$args = array(

				'tag__in' => $tags_in,
				'post__not_in' => array($id),
				'posts_per_page' => 3,
				'meta_query' => array(array('key' => '_thumbnail_id')),
				'ignore_sticky_posts' => 1
			);

			set_query_var( 'avelux_layout', 'three-cols' );

			$my_query = new WP_Query($args);
			if ( $my_query->have_posts() ) {

				set_query_var( 'avelux_featured_disabled', true );
				echo '<div class="lte-related blog blog-block layout-two-cols">';
				echo '<div class="lte-heading">';
					echo sprintf(
 					'<h2 class="lte-header">%1$s<span>%2$s</span></h2>',
 					esc_html__( 'Related ', 'avelux' ),
 					esc_html__( 'posts', 'avelux' )
 				);
				echo '</div>';

				echo '<div class="row">';

				$class = $class_add = '';	
				if ( $my_query->found_posts == 3 ) {

					$class = 'col-xl-4 col-lg-4 col-md-6';
				}
					else {

					$class = 'col-xl-4 col-lg-6 col-md-6';
				}

				set_query_var( 'lte_sc_excerpt_size', 14 );
				
				$x = 0;
				while ($my_query->have_posts()) {

					$x++;
					$my_query->the_post();

					$class_add = '';
					if ( $x == 3) {

						$class_add = ' visible-xl hidden-lg hidden-md';
					}

					echo '<div class="'.esc_attr($class.$class_add).'">';
						get_template_part( 'tmpl/post-formats/list' );				
					echo '</div>';
				}

				echo '</div>';

				echo '</div>';				
			}

			wp_reset_postdata();
			set_query_var( 'avelux_featured_disabled', false );
			set_query_var( 'avelux_layout', false );
		}
	}
}

/**
 * Blog post author info block
 */
if ( !function_exists( 'avelux_author_bio' ) ) {

	function avelux_author_bio( ) {
	 
		global $post;
	 
		$content = '';

		if ( is_single() && isset( $post->post_author ) ) {
	 
			$display_name = get_the_author_meta( 'display_name', $post->post_author );

	 		if ( empty( $display_name ) ) {

	 			$display_name = get_the_author_meta( 'nickname', $post->post_author );
	 		}
	 
			$user_description = get_the_author_meta( 'user_description', $post->post_author );

			// No author info, nothing no show
			if ( empty( $user_description ) ) {

				return false;
			}
	 
			$user_website = get_the_author_meta('url', $post->post_author);
	 
			$user_posts = get_author_posts_url( get_the_author_meta( 'ID' , $post->post_author));

			$author_details = '';

			if ( ! empty( $user_description ) ) {

				$author_details .= '<p class="author-details">' . wp_kses( nl2br( $user_description ), 'header' ). '</p>';
			}
	  
			$author_details .= '<p class="author-links">';

				if ( ! empty( $user_website ) ) {
				 
					$author_details .= '<a href="' . esc_url( $user_website ) .'" class="btn btn-main color-hover-white btn-xs" target="_blank" rel="nofollow">'. esc_html__( 'Website', 'avelux' ) . '</a>';
				}

				$author_details .= '<a href="'. esc_url( $user_posts ) .'" class="lte-btn btn-xs btn-main">'. esc_html__( 'All posts', 'avelux' ) . '</a>';  
		 
			$author_details .= '</p>';

	 
			$content = '<section class="lte-author-bio">';
				$content .= '<div class="author-image">';
					$content .= get_avatar( get_the_author_meta('user_email'), 210 );
	  			 
				$content .= '</div>';
				$content .= '<div class="author-info">';
					if ( ! empty( $display_name ) ) {

						$content .= '<span><p class="author-name">'. esc_html__( 'Author', 'avelux' ) . '</p><h5>'. $display_name . '</h5></span>';
					}				
					$content .= $author_details;
				$content .= '</div>';
			$content .= '</section>';
		}

		echo wp_kses( $content, 'bio' );
	}
}

/**
 * Displays post top info
 */

if ( !function_exists( 'avelux_get_the_post_headline' ) ) {

	function avelux_get_the_post_headline( $headline = 'inline' ) {

		echo '<div class="lte-post-headline">';

	    	echo '<ul class="lte-post-info">';

			    echo '<li class="lte-post-category">';			    
			    	avelux_get_the_cats_archive();
			    echo '</li>';

			    echo '<li class="lte-post-date">';
					avelux_the_blog_date();
				echo '</li>';

				if ( !empty($showComments) AND $headline == 'inner' ) {

				    if ( ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) ) {

				    	echo '<li class="lte-icon-comments">';

				    	if ( !empty($showText) ) {

					    	echo '<span>'.get_comments_number_text( 
					    		esc_html__('0 comments', 'avelux'), esc_html__('1 comment', 'avelux'), esc_html__('% comments', 'avelux')
					    	).'</span>';
				    	}
				    		else {

				    		echo '<span>'.get_comments_number().'</span>';
			    		}

				    	echo '</li>';
				    }				
				}
				
			echo '</ul>';

		echo '</div>';
	}

	function avelux_get_the_post_headline_left() {

		echo '<div class="lte-post-headline">';

		echo '<div class="lte-user">'.get_avatar( get_the_author_meta('user_email'), 50 ).'<span class="info">'. esc_html__( 'by', 'avelux' ) . ' ' .get_the_author_link().'</span></div>';		

			avelux_get_the_cats_archive();
    
		echo '</div>';
	}	
}

/**
 * Displays blog date and additioanl information
 */

if ( !function_exists( 'avelux_the_blog_date' ) ) {

	function avelux_the_blog_date( $args = array() ) {

		echo '<a href="'.esc_url(get_the_permalink()).'" class="lte-date"><span class="dt">'.get_the_date().'</span></a>';
	}
}

if ( !function_exists( 'avelux_the_blog_time' ) ) {

	function avelux_the_blog_time( $args = array() ) {

		echo '<span class="lte-time fa">'.get_the_time().'</span>';
	}
}

if ( !function_exists( 'avelux_the_blog_date_large' ) ) {

	function avelux_the_blog_date_large( $args = array() ) {

		echo '<span class="lte-date-large"><span class="lte-date-day">'.get_the_date('d').'</span><span class="lte-date-my">'.get_the_date('M').'<span class="lte-coma"></span></span></span>';
	}
}



/**
 * Displays cats for posts archive
 */

if ( !function_exists( 'avelux_get_the_cats_archive' ) ) {

	function avelux_get_the_cats_archive() {

		if ( in_array( 'category', get_object_taxonomies( get_post_type() ) ) && avelux_categorized_blog() ) {

			$categories = get_the_category();
			
			echo '<span class="lte-cats">';
				if ( !empty($categories) )  {

					echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
				}
			echo '</span>';
		}

	}
}

/**
 * Displays Blog post info icons block
 * 
 */
if ( !function_exists( 'avelux_the_post_info' ) ) {

	function avelux_the_post_info( $fullInfo = 'hidden' ) {

		$authorby = false;
		$wrapper = true;
		$cat = false;
		$date = true;
		$showText = true;
		$showViews = false;
		$showComments = true;

	    if ( $wrapper ) {

	    	echo '<ul class="lte-post-info">';
	    }

	    if ( !empty($authorby) ) {

			echo '<li class="lte-user"><span class="info">'. get_the_author_link() .'</span></li>';
		}
		
	    if ( !empty($cat) AND $fullInfo != 'inner' ) {

		    echo '<li class="lte-post-category">';
		    
		    	avelux_get_the_cats_archive();

		    echo '</li>';
		}
		
		if ( !empty($date) ) {

		    echo '<li class="lte-post-date">';

				avelux_the_blog_date();

			echo '</li>';
		}


		if ( $showViews && function_exists( 'pvc_post_views' ) ) {

			$count = (int)(strip_tags( pvc_post_views(get_the_ID(), false) ));

			if ( !empty($showText) ) {

				echo '<li class="lte-icon-views">
					<span>' . esc_html( $count ) . ' ' . _n( 'View', 'Views', (int)($count), 'avelux' ) .'</span>
				</li>';
			}
				else {

				echo '<li class="lte-icon-views">
					<span>' . esc_html( $count ) .'</span>
				</li>';
			}
		}
	    
	    if (  $showComments && ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) ) {

	    	echo '<li class="lte-icon-comments">';

	    	if ( !empty($showText) ) {

		    	echo '<span>'.get_comments_number_text( 
		    		esc_html__('0 comments', 'avelux'), esc_html__('1 comment', 'avelux'), esc_html__('% comments', 'avelux')
		    	).'</span>';
	    	}
	    		else {

	    		echo '<span>'.get_comments_number().'</span>';
    		}

	    	echo '</li>';
	    }

	    if ( $wrapper ) {

	    	echo '</ul>';
	    }

	}
}

/**
 * Displays Navigation bar icons
 * 
 */
if ( !function_exists( 'avelux_get_the_navbar_icons' ) ) {

	function avelux_get_the_navbar_icons( $layout = null, $mobile = false ) {

		global $user_ID, $avelux;

		if ( !function_exists( 'LTE' ) ) { return false; }

		$icons = lte_get_option( 'navbar-icons' );
		$basket_only = false;

		if ( $layout == 'basket-only' AND $basket_icon == 'mobile' ) {

			$basket_only = true;
		}

		$icons_array = [];
		$items = '';
		if ( !empty($icons) ) {

			$icons_array = lte_get_repeater_array($icons);
			if ( !empty($icons_array) ) {

				foreach ($icons_array as $item) {

					$li_class = '';

					if ( $item['type'] == 'search') {

						if ( empty( $item['icon'] ) ) { $item['icon'] = 'fa fa-search'; }

						if ( !empty($mobile) ) {

							$id = ' id="lte-top-search-ico-mobile" ';
							$close = '';
						}	
							else {

							$id = ' id="lte-top-search-ico" ';
							$close = '<a href="#" class="lte-top-search-ico-close " aria-hidden="true">&times;</a>';
						}

						if ( !empty($item['source']) ) $items .= '
						<li class="lte-nav-search '.esc_attr($li_class).'">
							<div class="lte-top-search-wrapper" data-source="'.esc_attr($item['source']).'" data-base-href="'. esc_url( home_url( '/' ) ) .'">
								<a aria-label="'.esc_attr__( 'Search', 'avelux' ).'" href="#" '.$id.' class="lte-top-search-ico '. esc_attr($item['icon']) .'" aria-hidden="true"></a>
								'.$close.'
								<input placeholder="'.esc_attr__( 'Search', 'avelux' ).'" value="'. esc_attr( get_search_query() ) .'" type="text">
							</div>';
		
							if ( !empty($item['title']) ) {

								$items .= '<span class="lte-header">'.esc_html( $item['title'] ).'</span>';
							}
						$items .= '</li>';
					}

					if ( $item['type'] == 'basket' AND avelux_is_wc('wc_active')) {

						if ( empty( $item['icon'] ) ) { $item['icon'] = 'fas fa-shopping-bag'; }

						$items .= '<li class="lte-nav-cart '.esc_attr($li_class).'">
								<div class="cart-navbar">
									<a aria-label="'.esc_attr__( 'Cart', 'avelux' ).'" href="'. wc_get_cart_url() .'" class="lte-cart lte-cart-type-'.esc_attr($item['count']).'" title="'. esc_attr__( 'View your shopping cart', 'avelux' ). '">';

										$items .= '<span class="lte-icon-cart '. esc_attr( $item['icon'] ) .'"></span>';

										if ( !empty($item['title']) ) {

											$items .= '<span class="lte-header">'.esc_html( $item['title'] ).'</span>';
										}

										if ( !empty($item['count']) AND function_exists('avelux_get_mini_cart_count') ) {

											$items .= avelux_get_mini_cart_count();
										}

									$items .= '</a>
								</div>
								';

								if ( function_exists('lte_get_the_minicart') AND !empty($item['type']['basket']['mini-cart']) ) {

									$items .= '<div class="lte-minicart">'.lte_get_the_minicart().'</div>';
								}

							$items .= '</li>';
					}

					if ( $item['type'] == 'profile' ) {

						if ( empty( $item['icon'] ) ) { $item['icon'] = 'fa fa-user-circle'; }

		
						$userInfo = get_userdata($user_ID);

						$items .= '<li class="lte-nav-profile '.esc_attr($li_class).'">
								<a href="'. get_permalink( get_option('woocommerce_myaccount_page_id') ) .'" aria-label="'.esc_attr__( 'My Profile', 'avelux' ).'"><span class="'. esc_attr($item['icon']) .'"></span>';

									if ( !empty($item['title']) ) {

										$items .= '<span class="lte-header">'.wp_kses_post( $item['title'] ).'</span>';
									}							

							$items .= '</a></li>';
					}

					if ( $item['type'] == 'social' AND ( !empty($item['icon']) ) )   {

						if ( !empty($item['type']['social']['text']) ) {

							$li_class .= ' has-header';
						}

						$items .= '<li class="lte-nav-social '.esc_attr($li_class).'">
								<a href="'. esc_url( $item['url'] ) .'" class="'. esc_attr($item['icon']) .'" target="_blank" aria-label="'.esc_attr__( 'Social', 'avelux' ).'">';
						$items .= '</a></li>';
					}

					if ( $item['type'] == 'button' AND !empty($item['type']['text']) ) {

						$items .= '<li class="lte-nav-button '.esc_attr($li_class).'">
								<a href="'. esc_url( $item['url'] ) .'" class="lte-btn btn-main btn-lg">';

								$items .= '<span class="lte-btn-inner">';
									$items .= '<span class="lte-btn-before"></span>';
									$items .= esc_html($item['type']['button']['text']);
									$items .= '<span class="lte-btn-after"></span>';
								$items .= '</span>';

						$items .= '</a>
							</li>';
					}					
				}
			}
		}


		if ( !empty($items) ) {

			if ( empty( $mobile ) ) {

				return '<div class="lte-navbar-icons"><ul>'.$items.'</ul></div>';
			}
				else {

				return '<div><ul>'.$items.'</ul></div>';
			}
		}
	}

	function avelux_the_navbar_icons( $layout = null, $mobile = false ) {

		echo avelux_get_the_navbar_icons( $layout, $mobile );
	}
}

/**
 * Display Icon on the left of navbar
 */
if ( !function_exists( 'avelux_get_the_navbar_icons_add' ) ) {
	
	function avelux_get_the_navbar_icons_add() {

		if ( !function_exists( 'LTE' ) ) { return false; }

		$icons = lte_get_option( 'navbar-add-icons' );

		$items_escaped = '';
		if ( !empty($icons) ) {

			foreach ($icons as $item) {

				$li_class = array();
				if ( !empty($item['inner-only'] ) ) {

					$li_class[] = 'lte-inner-only';
				}

				if ( $item['type'] == 'social' AND !empty($item['icon'])) {

					$items_escaped .= '
						<li class="lte-nav-social '.implode(' ', $li_class).'"><a href="'. esc_url( $item['href'] ) .'" class="'. esc_attr($item['icon']['icon-class']) .'" target="_blank">';

						if ( !empty($item['text']) ) {

							$items_escaped .= '<span class="lte-header">'.esc_html($item['text']).'</span>';
						}

					$items_escaped .= '</a></li>';
				}

				if ( $item['type'] == 'button' AND !empty($item['text']) ) {

					$items_escaped .= '
						<li class="lte-nav-button '.implode(' ', $li_class).'"><a href="'. esc_url( $item['href'] ) .'" class="lte-btn btn-main ">';

							$items_escaped .= '<span class="lte-btn-inner">';
								$items_escaped .= '<span class="lte-btn-before"></span>';
								$items_escaped .= esc_html($item['text']);
								$items_escaped .= '<span class="lte-btn-after"></span>';
							$items_escaped .= '</span>';

					$items_escaped .= '</a></li>';
				}					
			}
		}

		if ( !empty($items_escaped) ) {

			return '<ul class="lte-navbar-icons-add">'.$items_escaped.'</ul>';
		}
	}

	function avelux_the_navbar_icons_add() {

		echo avelux_get_the_navbar_icons_add();
	}
}

/**
 * Get page breadcrumbs
 */
if ( !function_exists( 'avelux_the_breadcrumbs' ) ) {

	function avelux_the_breadcrumbs() {

		if ( function_exists( 'bcn_display' ) && !is_front_page() ) {

			echo '<ul class="breadcrumbs" typeof="BreadcrumbList" vocab="https://schema.org/">';
			bcn_display_list();
			echo '</ul>';
		}
			else 
		if ( function_exists( 'lte_the_breadcrumbs' ) && !is_front_page() ) {

			lte_the_breadcrumbs();		
		}
	}
}



/**
 * Tagline in header
 */
if ( !function_exists( 'avelux_the_tagline_header' ) ) {

	function avelux_the_tagline_header() {

		if ( shortcode_exists('lte-header-tagline') ) {

			echo do_shortcode('[lte-header-tagline]');
		}
	}

	function avelux_the_tagline_header_short() {

		if ( shortcode_exists('lte-header-tagline') ) {

			echo do_shortcode('[lte-header-tagline type="short"]');
		}
	}	
}

/**
 * Social icons in header
 */
if ( !function_exists( 'avelux_the_social_header' ) ) {

	function avelux_the_social_header() {

		if ( function_exists( 'LTE' ) ) {
			
			$avelux_social = lte_get_option( 'header-social' );
			$avelux_social_text = lte_get_option( 'header-social-text' );

			if ( $avelux_social == 'enabled' ) {

				echo do_shortcode('[lte-social]');
			}
		}
	}
}
	
/**
 * Social icons in footer
 */
if ( !function_exists( 'avelux_the_social_footer' ) ) {

	function avelux_the_social_footer() {

		// In this theme we are using same markup as a header
		avelux_the_social_header();
	}
}		

/**
 * Social icons in navbar
 */
if ( !function_exists( 'avelux_the_navbar_social' ) ) {

	function avelux_the_navbar_social() {

		global $wp_query;

		if ( function_exists( 'LTE' ) ) {

			$social_header = lte_get_option( 'social-header' );

			echo '<div class="lte-navbar-social">';
			
				if ( !empty($social_header) ) {

					echo do_shortcode('[lte-social text-before="'.esc_attr($social_header).'"]');
				}
					else {

					echo do_shortcode('[lte-social]');
				}

			echo '</div>';
		}
	}
}


/**
 * Social icons in navbar
 */
if ( !function_exists( 'avelux_the_dots_animation' ) ) {

	function avelux_the_dots_animation() {

		echo '<span class="lte-wc-dots-wrapper"></span>';
	}
}

if ( ! function_exists( 'avelux_search_popup_html' ) ) {

	function avelux_search_popup_html() {
		?>
		<div id="lte-search-popup-wrap" class="lte-search-popup-wrap" aria-hidden="true">
			<div class="lte-search-popup-overlay"></div>
			<div class="lte-search-popup-box">
				<button type="button" class="lte-search-popup-close" aria-label="<?php echo esc_attr__( 'Close', 'avelux' ); ?>"></button>
				<form role="search" method="get" class="lte-search-popup-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="text" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr__( 'Search', 'avelux' ); ?>" class="lte-search-popup-input" autocomplete="off">
					<button type="submit" class="lte-search-popup-submit icon-search-5" aria-label="<?php echo esc_attr__( 'Search', 'avelux' ); ?>"></button>
				</form>
			</div>
		</div>
		<?php
	}
}

