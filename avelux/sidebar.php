<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * The sidebar containing the main widget area
 */

$current_post_type = get_post_type();

if ( avelux_is_wc('woocommerce') || avelux_is_wc('shop') || avelux_is_wc('product') ) : ?>
			<?php 
				$avelux_sidebar = avelux_get_wc_sidebar_pos();
			?>
			<?php if ( is_active_sidebar( 'sidebar-wc' ) AND !empty( $avelux_sidebar ) ): ?>
			<?php if ( $avelux_sidebar == 'left' ): ?>
			<div class="col-xl-3 col-lg-4 col-md-12 col-xs-12 div-sidebar" >
			<?php else: ?>
			<div class="col-xl-3 col-lg-4 col-md-12 col-xs-12 div-sidebar" >
			<?php endif; ?>
				<div id="content-sidebar" class="content-sidebar woocommerce-sidebar widget-area lte-background-black" role="complementary">
					<?php dynamic_sidebar( 'sidebar-wc' ); ?>
					<span class="lte-sidebar-close"></span>
				</div>
				<span class="lte-sidebar-filter"></span>
				<span class="lte-sidebar-overlay"></span>
			</div>
			<?php endif; ?>
		</div>
	</div>
<?php elseif ( $current_post_type == 'services' AND is_active_sidebar( 'sidebar-services' ) ) : ?>
	<div class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-xs-12 div-sidebar" >
		<div id="content-sidebar" class="content-sidebar widget-area lte-background-black" role="complementary">
			<?php dynamic_sidebar( 'sidebar-services' ); ?>
			<span class="lte-sidebar-close"></span>
		</div>
		<span class="lte-sidebar-filter"></span>
		<span class="lte-sidebar-overlay"></span>		
	</div>
<?php elseif ( $current_post_type != 'services' AND is_active_sidebar( 'sidebar-1' ) ) : ?>
	<div class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-xs-12 div-sidebar" >
		<div id="content-sidebar" class="content-sidebar widget-area lte-background-black" role="complementary">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
			<span class="lte-sidebar-close"></span>
		</div>
		<span class="lte-sidebar-filter"></span>
		<span class="lte-sidebar-overlay"></span>		
	</div>
<?php endif; ?>
