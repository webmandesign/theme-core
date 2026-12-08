<?php
/**
 * Theme update component.
 *
 * @package WebManDesign/Theme_Core/Update
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Update;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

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

			Upgrade::init();

			if ( (bool) Support::get( 'update.notification' ) ) {
				Notification::init();
			}

	} // /init

}
