<?php
/**
 * Demo content component.
 *
 * @package WebManDesign/Theme_Core/Demo
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Demo;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_Component implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * Recommended load setup:
	 * - `Starter::init();` if the theme supports starter content,
	 * - `Value::init();` if the theme uses value calculations in block patterns.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Filters

				add_filter( 'webmandesign/theme/hook/demo/texts', static::class . '::set_texts', 0 );

	} // /init

	/**
	 * Sets demo texts array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	abstract public static function set_texts(): array;

}
