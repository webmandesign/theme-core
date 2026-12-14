<?php
/**
 * Color class.
 *
 * Contains methods:
 * - to calculate color contrast and luminance,
 * - to return RGBA from hex color code,
 * - to check whether the color is dark/light.
 *
 * @package WebManDesign/Theme_Core/Tool
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Tool;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Color {

	/**
	 * Gets color contrast against a (black) color.
	 *
	 * Code props: Matze
	 * @link https://epiph.yt/en/blog/2024/the-only-valid-color-contrast-function-in-php-and-scss/
	 *
	 * @since 1.0.0
	 *
	 * @param string $color   Hex color code.
	 * @param string $against Hex color code to check the contrast against. Default: #000000, black.
	 *
	 * @return float
	 */
	public static function get_contrast( string $color = '', string $against = '#000000' ): float {

		// Variables

			$color   = sanitize_hex_color_no_hash( $color );
			$against = sanitize_hex_color_no_hash( $against );
			$output  = 0;


		// Processing

			if ( 6 === strlen( (string) $color ) ) {

				$bg  = self::get_luminance( $color );
				$txt = self::get_luminance( $against );

				$output = ( max( $bg, $txt ) + .05 ) / ( min( $bg, $txt ) + .05 );
			}


		// Output

			return $output;

	} // /get_contrast

	/**
	 * Gets color luminance.
	 *
	 * Code props: Matze
	 * @link https://epiph.yt/en/blog/2024/the-only-valid-color-contrast-function-in-php-and-scss/
	 * @link https://github.com/breadthe/php-contrast/blob/master/src/HexColorPair.php#L92-L112
	 *
	 * @since 1.0.0
	 *
	 * @param string $color Hex color code.
	 *
	 * @return float
	 */
	public static function get_luminance( string $color = '' ): float {

		// Variables

			$color  = sanitize_hex_color_no_hash( $color );
			$output = 0;


		// Processing

			if ( 6 === strlen( (string) $color ) ) {

				$r = hexdec( substr( $color, 0, 2 ) );
				$g = hexdec( substr( $color, 2, 2 ) );
				$b = hexdec( substr( $color, 4, 2 ) );

				// Get sRGB values.
				$r_srgb = $r / 255;
				$g_srgb = $g / 255;
				$b_srgb = $b / 255;

				// Calculate luminance.
				$r = ( $r_srgb <= .03928 ) ? $r_srgb / 12.92 : pow( ( ( $r_srgb + .055 ) / 1.055 ), 2.4 );
				$g = ( $g_srgb <= .03928 ) ? $g_srgb / 12.92 : pow( ( ( $g_srgb + .055 ) / 1.055 ), 2.4 );
				$b = ( $b_srgb <= .03928 ) ? $b_srgb / 12.92 : pow( ( ( $b_srgb + .055 ) / 1.055 ), 2.4 );

				$output = .2126 * $r + .7152 * $g + .0722 * $b;
			}


		// Output

			return $output;

	} // /get_luminance

	/**
	 * Gets rgb() or rgba() from the hex color.
	 *
	 * @since 1.0.0
	 *
	 * @param string     $hex
	 * @param string|int $alpha [0-100] or CSS variable.
	 *
	 * @return string
	 */
	public static function get_rgba( string $hex, int|string $alpha = 100 ): string {

		// Variables

			$output = 'rgba(';

			$rgb = array();

			$hex = preg_replace( '/[^0-9A-Fa-f]/', '', (string) $hex );
			$hex = substr( $hex, 0, 6 );


		// Processing

			// Converting hex color into rgb.
			$color    = (int) hexdec( $hex );
			$rgb['r'] = (int) 0xFF & ( $color >> 0x10 );
			$rgb['g'] = (int) 0xFF & ( $color >> 0x8 );
			$rgb['b'] = (int) 0xFF & $color;
			$output  .= implode( ',', $rgb );

			// Using alpha (rgba)?
			if ( is_int( $alpha ) ) {
				$output .= ',' . ( $alpha / 100 );
			} else {
				$output .= ',' . $alpha;
			}

			// Closing opening bracket.
			$output .= ')';


		// Output

			return (string) $output;

	} // /get_rgba

	/**
	 * Checks if color is dark?
	 *
	 * @link https://github.com/mexitek/phpColors
	 *
	 * @since 1.0.0
	 *
	 * @param string $color          Hex color code.
	 * @param int    $threshold      Darkness threshold for comparison. [ 0 - 255 ]
	 * @param bool   $check_contrast Use accessibility color contrast check instead of threshold.
	 *
	 * @return bool
	 */
	public static function is_dark(
		string $color          = '',
		int    $threshold      = 128,
		bool   $check_contrast = true
	): bool {

		// Variables

			$color    = (string) sanitize_hex_color_no_hash( $color );
			$darkness = 255;


		// Processing

			if (
				! $check_contrast
				&& 6 === strlen( (string) $color )
			) {

				$r = hexdec( substr( $color, 0, 2 ) );
				$g = hexdec( substr( $color, 2, 2 ) );
				$b = hexdec( substr( $color, 4, 2 ) );

				$darkness = ( $r * 299 + $g * 587 + $b * 114 ) / 1000;
			}


		// Output

			if ( $check_contrast ) {
				// @link https://www.siegemedia.com/contrast-ratio
				return 4.5 < self::get_contrast( $color, '#ffffff' );
			} else {
				return $threshold > $darkness;
			}

	} // /is_dark

	/**
	 * Checks if color is light?
	 *
	 * @since 1.0.0
	 *
	 * @param string $color
	 * @param int    $threshold
	 * @param bool   $check_contrast
	 *
	 * @return bool
	 */
	public static function is_light(
		string $color          = '',
		int    $threshold      = 128,
		bool   $check_contrast = true
	): bool {

		// Output

			return ! self::is_dark( $color, $threshold, $check_contrast );

	} // /is_light

}
