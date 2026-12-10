<?php
/**
 * Functions for the Customizer
 *
 * @package Foodica
 * @since Foodica 1.2.3
 */

/**
 * Sanitize select.
 *
 * @param string $choice  The value from the setting.
 * @param object $setting The selected setting.
 */
function foodica_sanitize_choices( $choice, $setting ) {
	$choice  = sanitize_key( $choice );
	$choices = $setting->manager->get_control( $setting->id )->choices;
	return ( array_key_exists( $choice, $choices ) ? $choice : $setting->default );
}

/**
 * Sanitize multiple choices.
 *
 * @param array $value Array holding values from the setting.
 */
function foodica_sanitize_multi_choices( $value ) {
	$value = ! is_array( $value ) ? explode( ',', $value ) : $value;
	return ( ! empty( $value ) ? array_map( 'sanitize_text_field', $value ) : array() );
}

/**
 * Sanitizes font-weight value.
 *
 * @param string $choice  The value from the setting.
 * @param object $setting The selected setting.
 */
function foodica_sanitize_font_weight( $choice, $setting ) {
	$valid = array( '100', '200', '300', '400', '500', '600', '700', '800', '900' );
	if ( in_array( $choice, $valid, true ) ) {
		return $choice;
	}
	return $setting->default;
}

/**
 * Sanitize Font variant
 *
 * @param  mixed $input setting input.
 * @return mixed        setting input value.
 */
function foodica_sanitize_font_variant( $input ) {
	if ( is_array( $input ) ) {
		$input = implode( ',', $input );
	}
	return sanitize_text_field( $input );
}

/**
 * Sanitizes integer.
 *
 * @param int $value The value from the setting.
 */
function foodica_sanitize_integer( $value ) {
	if ( ! $value || is_null( $value ) ) {
		return $value;
	}
	return intval( $value );
}

/**
 * Sanitizes float.
 *
 * @param float $value The value from the setting.
 */
function foodica_sanitize_float( $value ) {
	if ( ! $value || is_null( $value ) ) {
		return $value;
	}
	return floatval( $value );
}

/**
 * Retrieves theme modification value.
 *
 * @since 1.4.0
 *
 * @param string $name Theme modification name.
 * @return mixed
 */
function foodica_get_theme_mod( $name ) {
	$default = Foodica_Customizer::get_theme_mod_default_value( $name );
	return get_theme_mod( $name, $default );
}

/**
 * Add stacks fonts to the select system font.
 *
 * @since 1.7.6
 *
 * @param string $font font family.
 * @return mixed
 */
function foodica_get_font_stacks( $font ) {

	$system_fonts = Foodica_Font_Family_Manager::get_system_fonts();
	if( array_key_exists( $font, $system_fonts ) ) {
		if( isset( $system_fonts[ $font ]['stack'] ) ) {
			$font = $system_fonts[ $font ]['stack'];
		};
	}

	return $font;

}

if ( ! function_exists( 'foodica_get_prop' ) ) :

	/**
	 * Get a specific property of an array without needing to check if that property exists.
	 *
	 * Provide a default value if you want to return a specific value if the property is not set.
	 *
	 * @since  1.2.3
	 * @access public
	 * @author Gravity Forms - Easiest Tool to Create Advanced Forms for Your WordPress-Powered Website.
	 * @link  https://www.gravityforms.com/
	 *
	 * @param array  $array   Array from which the property's value should be retrieved.
	 * @param string $prop    Name of the property to be retrieved.
	 * @param string $default Optional. Value that should be returned if the property is not set or empty. Defaults to null.
	 *
	 * @return null|string|mixed The value
	 */
	function foodica_get_prop( $array, $prop, $default = null ) {
		if ( ! is_array( $array ) && ! ( is_object( $array ) && $array instanceof ArrayAccess ) ) {
			return $default;
		}

		if ( ( isset( $array[ $prop ] ) && false === $array[ $prop ] ) ) {
			return false;
		}

		if ( isset( $array[ $prop ] ) ) {
			$value = $array[ $prop ];
		} else {
			$value = '';
		}

		return empty( $value ) && null !== $default ? $default : $value;
	}

endif;

/**
 * Get assets url depending on constant SCRIPT_DEBUG.
 * If value of this constant is `true` then theme will load unminified assets
 *
 * @since 1.0.0
 *
 * @param  string $filename The file name.
 * @param  string $filetype The file type [css|js].
 * @param  string $folder   The folder name.
 * @return string           The full assets url.
 */
function foodica_get_assets_uri( $filename, $filetype, $folder = 'assets/' ) {
	$assets_uri = '';

	// Directory and Extension.
	$file_prefix = ( SCRIPT_DEBUG ) ? '' : '.min';
	$dir_name    = ( SCRIPT_DEBUG ) ? 'unminified' : 'minified';
	$file_rtl    = ( is_rtl() ) ? '-rtl' : '';

	$css_uri = FOODICA_THEME_URI . $folder . 'css/' . $dir_name . '/';
	$js_uri  = FOODICA_THEME_URI . $folder . 'js/' . $dir_name . '/';

	if ( 'css' === $filetype ) {
		$assets_uri = $css_uri . $filename . $file_rtl . $file_prefix . '.' . $filetype;
	} elseif ( 'js' === $filetype ) {
		$assets_uri = $js_uri . $filename . $file_prefix . '.' . $filetype;
	}

	return $assets_uri;
}

/**
 * Whether this site keeps the original site title and tagline style.
 *
 * Since 1.4.1 new installs get the DM Sans site title and the Inter tagline
 * used in Foodica Pro. Sites that used Foodica before keep the handwritten
 * "Annie Use Your Telescope" title, so a theme update doesn't change how
 * they look. The answer is stored once, the first time it is asked.
 *
 * @since 1.4.1
 *
 * @return bool
 */
function foodica_has_classic_site_title() {
	static $classic = null;

	if ( null !== $classic ) {
		return (bool) apply_filters( 'foodica_classic_site_title', $classic );
	}

	$style = get_option( 'foodica_site_title_style' );

	if ( 'classic' !== $style && 'modern' !== $style ) {
		$style = foodica_was_in_use_before_141() ? 'classic' : 'modern';
		update_option( 'foodica_site_title_style', $style );
	}

	$classic = 'classic' === $style;

	return (bool) apply_filters( 'foodica_classic_site_title', $classic );
}

/**
 * Whether Foodica was in use on this site before version 1.4.1.
 *
 * @since 1.4.1
 *
 * @return bool
 */
function foodica_was_in_use_before_141() {
	// Set by the review notice on the first load of any older version.
	$installed = (int) get_option( 'foodica_theme_installed_time' );
	if ( $installed && $installed < time() - HOUR_IN_SECONDS ) {
		return true;
	}

	if ( false !== get_option( 'foodica_notice_welcome' ) || false !== get_option( 'foodica_admin_notices' ) ) {
		return true;
	}

	// Anything saved in the Customizer besides what WordPress adds on activation.
	$mods = get_option( 'theme_mods_' . get_option( 'stylesheet' ) );
	if ( is_array( $mods ) ) {
		$mods = array_diff_key( $mods, array_flip( array( 0, 'sidebars_widgets', 'nav_menu_locations', 'custom_css_post_id' ) ) );
		if ( ! empty( $mods ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Keep the original site title and tagline sizes on sites that had them.
 *
 * @since 1.4.1
 */
function foodica_classic_site_title_css() {
	if ( ! foodica_has_classic_site_title() ) {
		return;
	}

	$css = '.navbar-brand-wpz h2 { letter-spacing: -1px; font-size: 85px; }
.navbar-brand-wpz .site-description { text-transform: uppercase; letter-spacing: 1px; color: #c7c7c7; margin-top: 0; }
@media screen and (max-width: 768px) { .navbar-brand-wpz h2 { font-size: 60px !important; letter-spacing: 0; } }
@media screen and (max-width: 640px) { .navbar-brand-wpz .site-description { font-size: 16px; } }';

	wp_add_inline_style( 'foodica-style-mobile', $css );
}
add_action( 'wp_enqueue_scripts', 'foodica_classic_site_title_css', 20 );
