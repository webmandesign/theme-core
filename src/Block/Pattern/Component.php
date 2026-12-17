<?php
/**
 * Block: Patterns component.
 *
 * @package WebManDesign/Theme_Core/Block/Pattern
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Pattern;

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

			Category::init();
			Manager::init();

	} // /init

}
