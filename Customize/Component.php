<?php
/**
 * Customize component.
 *
 * @package WebManDesign/Theme_Core/Customize
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Customize;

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

			Colors::init();
			Styles::init();

	} // /init

}
