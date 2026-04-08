<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }
/**
 * TGM Plugin Activation
 */

require_once get_template_directory() . '/inc/plugins/class-tgm-plugin-activation.php';

if ( !function_exists('avelux_action_theme_register_required_plugins') ) {

	function avelux_action_theme_register_required_plugins() {

		$config = array(

			'id'           => 'avelux',
			'menu'         => 'avelux-install-plugins',
			'parent_slug'  => 'themes.php',
			'capability'   => 'edit_theme_options',
			'has_notices'  => true,
			'dismissable'  => true,
			'is_automatic' => false,
		);

		tgmpa( array(

			array(
				'name'      => esc_html__('Elementor', 'avelux'),
				'slug'      => 'elementor',
				'required'  => true,
			),		
			array(
				'name'      => esc_html__('Redux Framework', 'avelux'),
				'slug'      => 'redux-framework',
				'required'  => true,
			),					
			array(
				'name'      => esc_html__('LTE Extension', 'avelux'),
				'slug'      => 'lte-ext',
				'source'   	=> get_template_directory() . '/inc/plugins/lte-ext.zip',
				'version'   => '1.5.6',
				'required'  => true,
			),				
			array(
				'name'      => esc_html__('Contact Form 7', 'avelux'),
				'slug'      => 'contact-form-7',
				'required'  => false,
			),
			array(
				'name'       => esc_html__('MailChimp for WordPress', 'avelux'),
				'slug'       => 'mailchimp-for-wp',
				'required'   => false,
			),		
			array(
				'name'       => esc_html__('WooCommerce', 'avelux'),
				'slug'       => 'woocommerce',
				'required'   => false,
			),												
			array(
				'name'      => esc_html__('Envato Market', 'avelux'),
				'slug'      => 'envato-market',
				'source'   	=> 'https://envato.github.io/wp-envato-market/dist/envato-market.zip',
				'required'  => false,
			),	
		), $config);
	}
}

add_action( 'tgmpa_register', 'avelux_action_theme_register_required_plugins' );

