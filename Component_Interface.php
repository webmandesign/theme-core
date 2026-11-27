<?php
/**
 * Theme component interface.
 *
 * @package WebManDesign/Theme_Core
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

interface Component_Interface {

	/**
	 * Component initialization.
	 *
	 * Usually contains hooks to integrate with WordPress
	 * and/or loads additional sub-components.
	 *
	 * @return void
	 */
	public static function init();
}
