<?php
/**
 * Accessibility component.
 *
 * @package WebManDesign/Theme_Core/Accessibility
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\A11y;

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
			Link::init();
			Logo::init();

	} // /init

}
