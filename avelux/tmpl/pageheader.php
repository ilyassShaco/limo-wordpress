<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }

	do_action('avelux_content_open');	

	if ( get_post_type() == 'sections' AND \Elementor\Plugin::$instance->preview->is_preview_mode() ) {

	}
		else {

	if ( function_exists( 'LTE' ) ) {
		
		get_template_part( 'tmpl/navbar-custom' );
	}
		else {

		get_template_part( 'tmpl/navbar' );
	}

	$header_class = avelux_get_pageheader_class();
	$pageheader_layout = avelux_get_pageheader_layout();
	$pageheader_class = avelux_get_pageheader_parallax_class();


?>
	<div class="lte-header-wrapper <?php echo esc_attr($header_class .' lte-pageheader-'. $pageheader_layout); ?>">
	<?php
		if ( $pageheader_layout != 'disabled' ) : ?>
		<header class="<?php echo esc_attr($pageheader_class).' lte-layout-'.esc_attr($pageheader_layout); ?>">
		    <div class="container">
		    	<?php	
		    	
			    	if ( $pageheader_layout != 'narrow') avelux_the_h1();
					avelux_the_breadcrumbs();
				?>
		    </div>
			<?php
				avelux_the_tagline_header_short();
				avelux_the_social_header();
				avelux_the_header_shape();
			?>
		</header>
		<?php endif; ?>
	</div>
<?php

	}
?>