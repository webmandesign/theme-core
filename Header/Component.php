<?php
/**
 * Header component.
 *
 * @package WebManDesign/Theme_Core/Header
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Header;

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
			Body_Class::init();

	} // /init

}
