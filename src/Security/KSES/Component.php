<?php
/**
 * KSES component.
 *
 * @package WebManDesign/Theme_Core/Security/KSES
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Security\KSES;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Component implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Filters

				add_filter( 'wp_kses_allowed_html', __CLASS__ . '::tags', 10, 2 );

	} // /init

	/**
	 * Sets custom contexts for `wp_kses()`.
	 *
	 * Use `wp_kses( $html, self::get_context( 'context' ) );` then.
	 *
	 * @uses _wp_add_global_attributes()
	 * @uses wp_kses_allowed_html()
	 * @link https://developer.wordpress.org/reference/functions/wp_kses_allowed_html/
	 *
	 * @since 1.0.0
	 *
	 * @param array  $tags    Allowed HTML tags.
	 * @param string $context Context name.
	 *
	 * @return array
	 */
	public static function tags( array $tags, string $context ): array {

		// Processing

			$output = match ( $context ) {
				default => array(),

				self::get_context( 'inline' ) => Tags::get_inline(),
				self::get_context( 'desc' )   => array_merge( Tags::get_inline(), Tags::get_block() ),
				self::get_context( 'post' )   => wp_kses_allowed_html( 'post' ),
				self::get_context( 'form' )   => Tags::get_form( 'all' ),
				self::get_context( 'svg' )    => Tags::get_svg(),
			};

			if ( ! empty( $output ) ) {
				$tags = array_map( '_wp_add_global_attributes', $output );
			}


		// Output

			return $tags;

	} // /tags

	/**
	 * Returns prefixed custom KSES context.
	 *
	 * @since 1.0.0
	 *
	 * @param string $context
	 *
	 * @return string
	 */
	public static function get_context( string $context ): string {

		// Output

			return '#' . $context;

	} // /get_context

}
