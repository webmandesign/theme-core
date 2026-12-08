<?php
/**
 * Block: Mods component.
 *
 * @package WebManDesign/Theme_Core/Block/Mod
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Mod;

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

			$mods = (array) Support::get( 'block_mods' );


		// Processing

			if ( in_array( 'Buttons', $mods ) )    Buttons::init();
			if ( in_array( 'Settings', $mods ) )   Settings::init();
			if ( in_array( 'Variations', $mods ) ) Variations::init();

	} // /init

}
