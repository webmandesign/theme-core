<?php
/**
 * Welcome: Notice component.
 *
 * @package WebManDesign/Theme_Core/Welcome
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Welcome;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Notice implements Component_Interface {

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

				add_action( 'load-themes.php', __CLASS__ . '::set_display' );

	} // /init

	/**
	 * Sets display of "Welcome" admin notice after theme activation.
	 *
	 * @since 1.0.0
	 *
	 * @global string $pagenow
	 *
	 * @return void
	 */
	public static function set_display() {

		// Processing

			global $pagenow;

			if (
				is_admin()
				&& 'themes.php' == $pagenow
				&& isset( $_GET['activated'] )
			) {

				add_action( 'admin_notices', __CLASS__ . '::render', 99 );
			}

	} // /set_display

	/**
	 * Renders "Welcome" admin notice template part.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function render() {

		// Processing

			get_template_part( 'parts/admin/notice', 'welcome' );

	} // /render

}
