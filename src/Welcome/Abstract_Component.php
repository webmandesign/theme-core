<?php
/**
 * Welcome page component.
 *
 * @package WebManDesign/Theme_Core/Welcome
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Welcome;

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

		// Requirements check

			if ( ! is_admin() ) {
				return;
			}


		// Processing

			Assets::init();
			Notice::init();
			Page::init();

			// Filters

				add_action( 'webmandesign/theme/hook/welcome/sections', static::class . '::set_sections', 0 );

	} // /init

	/**
	 * Sets array of "Welcome" admin page sections.
	 *
	 * Pairs of section slug/ID and on-page navigation label.
	 * Setting `false` as navigation label will remove the section from on-page navigation.
	 *
	 * @example
	 *     array(
	 *         'header' => false,
	 *         'guide'  => __( 'Quickstart' ),
	 *         'footer' => false,
	 *     )
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	abstract public static function set_sections(): array;

}
