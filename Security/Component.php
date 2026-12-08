<?php
/**
 * Security component.
 *
 * @package WebManDesign/Theme_Core/Security
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Security;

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

			KSES\Component::init();

	} // /init

	/**
	 * Returns prefixed custom KSES context.
	 *
	 * @since 1.0.0
	 *
	 * @param string $context
	 *
	 * @return string
	 */
	public static function KSES( string $context ): string {

		// Processing

			return KSES\Component::get_context( $context );

	} // /KSES

}
