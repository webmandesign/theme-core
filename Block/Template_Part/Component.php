<?php
/**
 * Block: Template Part component.
 *
 * @package WebManDesign/Theme_Core/Block/Template_Part
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Template_Part;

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

			Areas::init();
			Render::init();

	} // /init

}
