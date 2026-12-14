<?php
/**
 * Theme setup component.
 *
 * @package WebManDesign/Theme_Core/Setup
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Setup;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Get,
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

			// Actions

				add_action( 'after_setup_theme', __CLASS__ . '::set' );

	} // /init

	/**
	 * Sets the theme.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function set() {

		// Processing

			load_theme_textdomain( Support::get( 'template' ), get_template_directory() . '/languages' );

			add_theme_support(
				'custom-logo',
				array(
					'unlink-homepage-logo' => (bool) Support::get( 'unlink-homepage-logo' ),
				)
			);

			// Adding missing theme support for block themes.
			add_theme_support(
				'html5',
				array(
					'navigation-widgets',
				)
			);

			/*
			 * Custom theme support for child theme stylesheet automatic enqueuing.
			 * @link https://github.com/webmandesign/child-theme
			 */
			add_theme_support( 'child-theme-stylesheet' );

	} // /set

}
