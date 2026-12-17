<?php
/**
 * Editor component.
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor;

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

			Cache::init();
			Child_Theme::init();
			Style::init();

			Block\Component::init();

	} // /init

}
