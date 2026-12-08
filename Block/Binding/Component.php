<?php
/**
 * Block: Bindings component.
 *
 * @package WebManDesign/Theme_Core/Block/Binding
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Binding;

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

		// Variables

			$bindings = (array) Support::get( 'block_bindings' );


		// Processing

			if ( in_array( 'site-title', $bindings ) ) Site_Title::init();

	} // /init

}
