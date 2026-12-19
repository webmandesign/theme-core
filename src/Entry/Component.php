<?php
/**
 * Entry component.
 *
 * @package WebManDesign/Theme_Core/Entry
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Entry;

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

			Block::init();
			Page_Template::init();
			Summary::init();

			// Filters

				add_filter( 'the_title', __CLASS__ . '::empty_title' );

	} // /init

	/**
	 * Adds "Untitled" title to posts that are missing titles.
	 *
	 * @since 1.0.0
	 *
	 * @param string $title
	 *
	 * @return string
	 */
	public static function empty_title( string $title ): string {

		// Output

			if ( empty( $title ) ) {
				return esc_html_x( 'Untitled', 'Added to posts and pages that are missing titles.', 'webmandesign-theme-textdomain' );
			} else {
				return $title;
			}

	} // /empty_title

	/**
	 * Returns if single entry is displayed.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id
	 *
	 * @return bool
	 */
	public static function is_singular( int $post_id = 0 ): bool {

		// Variables

			if ( ! $post_id ) {
				$post_id = get_the_ID();
			}


		// Output

			return is_singular() && get_queried_object_id() === $post_id;

	} // /is_singular

}
