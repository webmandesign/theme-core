<?php
/**
 * Block component.
 *
 * @package WebManDesign/Theme_Core/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block;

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

			Assets::init();
			Render::init();

			Binding\Component::init();
			Mod\Component::init();
			Pattern\Component::init();
			Template_Part\Component::init();

	} // /init

}
