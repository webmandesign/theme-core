<?php
/**
 * Welcome: Assets component.
 *
 * This loads "Welcome" page stylesheet for both admin page
 * and the notice.
 *
 * @package WebManDesign/Theme_Core/Welcome
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Welcome;

use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Assets implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Actions

				add_action( 'admin_enqueue_scripts', __CLASS__ . '::styles' );

	} // /init

	/**
	 * Enqueues "Welcome" screen stylesheet.
	 *
	 * Enqueues both on:
	 * - "Welcome" page,
	 * - and on theme activation (to provide activation notice styles).
	 *
	 * @since 1.0.0
	 *
	 * @param string $hook
	 *
	 * @return void
	 */
	public static function styles( string $hook ) {

		// Requirements check

			if (
				'appearance_page_' . Page::get_slug() !== $hook
				&& ! (
					'themes.php' === $hook
					&& isset( $_GET['activated'] )
					&& 'true' === $_GET['activated']
				)
			) {
				return;
			}


		// Processing

			Factory::style_enqueue( array(
				'handle' => Page::get_slug(),
				'path'   => Support::get( 'assets.css.welcome' ),
				'deps'   => array( 'about' ),
			) );

	} // /styles

}
