<?php
/**
 * HTML body class component.
 *
 * @package WebManDesign/Theme_Core/Header
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Header;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Demo\Value,
	Tool\Get,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Body_Class implements Component_Interface {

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

				add_filter( 'body_class', __CLASS__ . '::body_class', 98 );

	} // /init

	/**
	 * Modifies array of HTML body classes.
	 *
	 * @since 1.0.0
	 *
	 * @param array $classes List of HTML body classes.
	 *
	 * @return array
	 */
	public static function body_class( array $classes ): array {

		// Processing

			// JS fallback.
			$classes[] = 'no-js';

			// Dark/light theme base color.
			$classes[] = 'is-' . Value::get( 'c/base', 'is_light', 'light', 'dark' ) . '-base-color';

			// Has more than 1 published author?
			if ( is_multi_author() ) {
				$classes[] = 'group-blog';
			}

			// Singular entry?
			if ( is_singular() ) {

				$classes[] = 'is-singular';
				$classes[] = 'entry';
				$classes[] = sprintf( 'entry-%d', get_the_ID() );
				$classes[] = sprintf( 'entry-type-%s', get_post_type() );

				// Has featured image?
				if ( has_post_thumbnail() ) {
					$classes[] = 'has-post-thumbnail';
				}
			} else {

				// Add a class of hfeed to non-singular pages.
				$classes[] = 'hfeed';

				// Is generic search?
				if (
					is_search()
					&& 'any' === get_query_var( 'post_type', 'any' )
				) {
					$classes[] = 'search-generic';
				}
			}

			if ( (bool) Support::get( 'watch-scroll' ) ) {
				$classes[] = 'is-watching-scroll';
			}

			// Sort classes alphabetically.
			asort( $classes );


		// Output

			return array_unique( array_filter( $classes ) );

	} // /body_class

}
