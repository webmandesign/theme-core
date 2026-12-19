<?php
/**
 * Assets: Factory class.
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets;

use WebManDesign\Theme\Assets\Factory\{
	Args,
	Style,
	Script,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Factory {

	/**
	 * Escapes the CSS code.
	 *
	 * @since 1.0.0
	 *
	 * @param string $css
	 * @param string $context Optional CSS code identification for better filtering.
	 *
	 * @return string
	 */
	public static function esc_css( string $css = '', string $context = '' ): string {

		// Output

			/**
			 * Filters a CSS code for escaping.
			 *
			 * @since 1.0.0
			 *
			 * @param string $css     CSS code.
			 * @param string $context Optional context.
			 */
			return (string) apply_filters( 'webmandesign/theme/hook/esc_css', (string) $css, (string) $context );

	} // /esc_css

	/**
	 * Checks whether we should disable JavaScript output.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	public static function is_js_disabled(): bool {

		// Output

			/**
			 * Filters whether to disable outputting JavaScript.
			 *
			 * @since 1.0.0
			 *
			 * @param bool $disabled By default, returns false.
			 */
			return (bool) apply_filters( 'webmandesign/theme/hook/is_js_disabled', false );

	} // /is_js_disabled

	/**
	 * Strips scripts off certain characters.
	 *
	 * This is basically a very soft code minification.
	 *
	 * @since 1.0.0
	 *
	 * @param string $code
	 *
	 * @return string
	 */
	public static function strip( string $code = '' ): string {

		// Output

			return preg_replace( '/\s+/', ' ', $code );

	} // /strip

	/**
	 * Enqueues style.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function style_enqueue( array $args = array() ) {

		// Processing

			Style::enqueue( $args );

	} // /style_enqueue

	/**
	 * Registers style.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function style_register( array $args = array() ) {

		// Processing

			Style::register( $args );

	} // /style_register

	/**
	 * Enqueues script.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function script_enqueue( array $args = array() ) {

		// Processing

			Script::enqueue( $args );

	} // /script_enqueue

	/**
	 * Registers script.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function script_register( array $args = array() ) {

		// Processing

			Script::register( $args );

	} // /script_register

	/**
	 * Enqueue inline code.
	 *
	 * @since 1.0.0
	 *
	 * @param string $type   Type of inline code - `style`/`css` or `script`/`js`.
	 * @param string $handle Asset handle.
	 * @param string $code   Code to enqueue inline.
	 *
	 * @return void
	 */
	public static function inline( string $type, string $handle, string $code ) {

		// Processing

			$handle = Args::get_handle( $handle );

			if ( in_array( $type, array( 'script', 'js' ) ) ) {
				wp_add_inline_script( $handle, $code );
			} else {
				wp_add_inline_style( $handle, $code );
			}

	} // /inline

}
