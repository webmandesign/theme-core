<?php
/**
 * Assets component.
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets;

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

			Scripts::init();
			Styles::init();

	} // /init

}
