<?php
/**
 * Taxonomy component.
 *
 * @package WebManDesign/Theme_Core/Taxonomy
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Taxonomy;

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

				add_filter( 'wp_list_categories', __CLASS__ . '::posts_count_badge', 10, 2 );
				add_filter( 'wp_tag_cloud',       __CLASS__ . '::posts_count_badge', 10, 2 );

	} // /init

	/**
	 * Wraps posts count in a badge.
	 *
	 * @since 1.0.0
	 *
	 * @param string       $output
	 * @param string|array $args   See `wp_list_categories` and `wp_tag_cloud` hooks for array structure.
	 *
	 * @return string
	 */
	public static function posts_count_badge( string $output, string|array $args ): string {

		// Processing

			if ( ! empty( $args['show_count'] ) ) {

				$replace = ( doing_filter( 'wp_tag_cloud' ) ) ? ( '$3' ) : ( ' <span class="cat-item-count">$3</span>' );

				$output = preg_replace(
					'/(\s)(\()(\d+)(\))/m',
					$replace,
					$output
				);
			}


		// Output

			return $output;

	} // /posts_count_badge

}
