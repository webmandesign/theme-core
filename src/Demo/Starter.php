<?php
/**
 * Demo: Starter content component.
 *
 * As Customizer is not available in block themes, it is basically
 * obsolete to provide Starter content in the theme.
 * However, WordPress themes repository displays this content even
 * for block themes, so maybe it is useful in repository themes.
 *
 * DevNote:
 * This does not have to be an Abstract Component as it is not called by the Theme Core.
 * It needs to be called specifically in the actual theme code (such as when extending `Demo\Abstract_Component`).
 *
 * @package WebManDesign/Theme_Core/Demo
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Demo;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Starter implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Requirements check

			/*
			 * Unfortunately, this really only seems to be working
			 * in Customizer, not in Site Editor.
			 */
			if (
				! is_customize_preview()
				|| empty( get_option( 'fresh_site' ) )
			) {
				return;
			}


		// Processing

			// Actions

				add_action( 'after_setup_theme', __CLASS__ . '::register' );

	} // /init

	/**
	 * Registers starter content.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register() {

		// Variables

			/**
			 * Filters theme starter content setup array.
			 *
			 * @since 1.0.0
			 *
			 * @param array $content WordPress starter content setup array.
			 *                       See `add_theme_support( 'starter-content' )`.
			 */
			$content = array_filter( (array) apply_filters( 'webmandesign/theme/hook/demo/starter', array() ) );


		// Processing

			if ( ! empty( $content ) ) {
				add_theme_support( 'starter-content', $content );
			}

	} // /register

}
