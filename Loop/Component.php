<?php
/**
 * Loop component.
 *
 * @package WebManDesign/Theme_Core/Loop
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Loop;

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
			Description::init();
			Pagination::init();
			Related_Posts::init();
			Search::init();

	} // /init

}
