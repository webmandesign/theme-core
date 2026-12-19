<?php
/**
 * Media component.
 *
 * @package WebManDesign/Theme_Core/Media
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Media;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_Component implements Component_Interface {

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
			Info::init();
			Sizes::init();

			// Filters

				add_filter( 'webmandesign/theme/hook/media/sizes', static::class . '::set_sizes', 0 );

	} // /init

	/**
	 * Sets image sizes.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	abstract public static function set_sizes(): array;

}
