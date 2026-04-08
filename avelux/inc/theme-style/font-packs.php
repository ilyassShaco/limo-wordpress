<?php if ( ! defined( 'ABSPATH' ) ) { die( 'Direct access forbidden.' ); }


/**
 * Parses fontello css file and generates array with icons names
 */
if ( !function_exists( 'avelux_get_fontello_icons' ) ) {

	function avelux_get_fontello_icons( $css_uri ) {

		static $list = false;

		if ( !is_array($list) ) {

			$list = array();

			if ( is_admin() )  {

				$fontello = $css_uri;
				$file = avelux_get_contents_array( $fontello );

				if ( empty($file) ) return $list;


				foreach ($file as $row) {

					if ( substr($row, 0, 1 ) == '.') {

						$i = explode(':', $row);

						if ( !empty($i[0]) ) {

							$list[] = substr($i[0], 1);
						}
					}
				}				
			}
		}

		return $list;
	}
}

/**
 * Getting font pack info
 */
function avelux_get_contents_array( $file ) {

	if ( function_exists('lte_get_font_pack') ) {

    	return lte_get_font_pack($file);
	}
		else {

		return false;
	}
}


/**
 * Get Fontello CSS file
 */
if ( !function_exists('avelux_get_fontello_css') ) {

	function avelux_get_fontello_css() {

		if ( !function_exists('LTE')) {

			return false;
		}

		if ( is_child_theme() AND file_exists(get_stylesheet_directory() . '/assets/fonts/lte-font-codes.css') ) {

			$file = get_stylesheet_directory() . '/assets/fonts/lte-font-codes.css';
		}
			else
		if ( file_exists(get_template_directory() . '/assets/fonts/') ) {

			$file = get_template_directory() . '/assets/fonts/lte-font-codes.css';
		}
		
		if ( !empty($file) AND file_exists($file) ) {

			return $file;	
		}
			else {

			return false;
		}
	}
}


/**
 * Get Fontello packs path
 */
if ( !function_exists('avelux_get_fontello_path') ) {

	function avelux_get_fontello_path() {

		if ( is_child_theme() AND file_exists(get_stylesheet_directory() . '/assets/fonts/') ) {

			$fontello['css']['url'] = get_stylesheet_directory_uri() . '/assets/fonts/lte-font-codes.css';
			$fontello['eot']['url'] = get_stylesheet_directory_uri() . '/assets/fonts/lte-font.eot';
			$fontello['ttf']['url'] = get_stylesheet_directory_uri() . '/assets/fonts/lte-font.ttf';
			$fontello['woff']['url'] = get_stylesheet_directory_uri() . '/assets/fonts/lte-font.woff';
			$fontello['woff2']['url'] = get_stylesheet_directory_uri() . '/assets/fonts/lte-font.woff2';
			$fontello['svg']['url'] = get_stylesheet_directory_uri() . '/assets/fonts/lte-font.svg';
		}

		if ( empty($fontello) AND file_exists(get_template_directory() . '/assets/fonts/') ) {

			$fontello['css']['url'] = get_template_directory_uri() . '/assets/fonts/lte-font-codes.css';
			$fontello['eot']['url'] = get_template_directory_uri() . '/assets/fonts/lte-font.eot';
			$fontello['ttf']['url'] = get_template_directory_uri() . '/assets/fonts/lte-font.ttf';
			$fontello['woff']['url'] = get_template_directory_uri() . '/assets/fonts/lte-font.woff';
			$fontello['woff2']['url'] = get_template_directory_uri() . '/assets/fonts/lte-font.woff2';
			$fontello['svg']['url'] = get_template_directory_uri() . '/assets/fonts/lte-font.svg';
		}

		return $fontello;	
	}
}


/**
 * Cache-bust string for Fontello binary assets (woff2 mtime, else theme version).
 */
if ( ! function_exists( 'avelux_get_fontello_version' ) ) {

	function avelux_get_fontello_version() {

		if ( is_child_theme() && file_exists( get_stylesheet_directory() . '/assets/fonts/lte-font.woff2' ) ) {
			$file = get_stylesheet_directory() . '/assets/fonts/lte-font.woff2';
		} elseif ( file_exists( get_template_directory() . '/assets/fonts/lte-font.woff2' ) ) {
			$file = get_template_directory() . '/assets/fonts/lte-font.woff2';
		} else {
			return wp_get_theme()->get( 'Version' );
		}

		return (string) filemtime( $file );
	}
}


/**
 * @font-face CSS for lte-font (absolute URLs + version query).
 *
 * @param string|null $ver Query arg for font files; default from avelux_get_fontello_version().
 * @return string Empty if pack incomplete.
 */
if ( ! function_exists( 'avelux_get_fontello_font_face_css' ) ) {

	function avelux_get_fontello_font_face_css( $ver = null ) {

		$fontello = avelux_get_fontello_path();

		if ( empty( $fontello['css'] ) || empty( $fontello['eot'] ) || empty( $fontello['ttf'] ) || empty( $fontello['woff'] ) || empty( $fontello['woff2'] ) || empty( $fontello['svg'] ) ) {
			return '';
		}

		if ( null === $ver ) {
			$ver = avelux_get_fontello_version();
		}

		$svg_id = pathinfo( wp_basename( $fontello['svg']['url'] ), PATHINFO_FILENAME );

		return "@font-face {\n\tfont-family: 'lte-font';\n\tsrc: url('" . esc_url( $fontello['eot']['url'] . '?' . $ver ) . "');\n\tsrc: url('" . esc_url( $fontello['eot']['url'] . '?' . $ver ) . "#iefix') format('embedded-opentype'),\n\t     url('" . esc_url( $fontello['woff2']['url'] . '?' . $ver ) . "') format('woff2'),\n\t     url('" . esc_url( $fontello['woff']['url'] . '?' . $ver ) . "') format('woff'),\n\t     url('" . esc_url( $fontello['ttf']['url'] . '?' . $ver ) . "') format('truetype'),\n\t     url('" . esc_url( $fontello['svg']['url'] . '?' . $ver ) . '#' . $svg_id . "') format('svg');\n\tfont-weight: normal;\n\tfont-style: normal;\n}\n";
	}
}


/**
 * Enqueue lte-font-codes.css and inline @font-face on the same handle.
 *
 * @param bool $admin_style Unused; kept for backward compatibility.
 */
if ( ! function_exists( 'avelux_get_fontello_generate' ) ) {

	function avelux_get_fontello_generate( $admin_style = false ) {

		static $done = false;
		if ( $done ) {
			return;
		}

		$fontello = avelux_get_fontello_path();

		if ( empty( $fontello['css'] ) || empty( $fontello['eot'] ) || empty( $fontello['ttf'] ) || empty( $fontello['woff'] ) || empty( $fontello['woff2'] ) || empty( $fontello['svg'] ) ) {
			return;
		}

		$ver      = avelux_get_fontello_version();
		$face_css = avelux_get_fontello_font_face_css( $ver );

		if ( '' === $face_css ) {
			return;
		}

		wp_enqueue_style( 'lte-font', $fontello['css']['url'], array(), $ver );
		wp_add_inline_style( 'lte-font', $face_css );

		$done = true;
	}
}

