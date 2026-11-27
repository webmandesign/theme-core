<?php
/**
 * Theme Core.
 *
 * Created for WordPress block themes only.
 * Requires at least WordPress 7.1 and PHP 8.0.
 *
 * Make sure to extend this `Abstract_Theme` component in your theme!
 *
 * @package   WebManDesign/Theme_Core
 * @author    Oliver Juhas
 * @copyright WebMan Design, Oliver Juhas
 * @license   https://www.gnu.org/licenses/gpl-3.0-standalone.html GPL-3.0-or-later
 * @link      https://github.com/webmandesign/theme-core
 *
 * @version 0.0.1
 */

namespace WebManDesign\Theme;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_Theme implements Component_Interface {

	/**
	 * Initialization.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Actions

				/*
				 * A child theme or plugin can hook onto `after_setup_theme`
				 * action with priority of `0` to override the theme core
				 * setup before the theme core is loaded.
				 */
				add_action( 'after_setup_theme', static::class . '::setup_core', -1 );
				add_action( 'after_setup_theme', static::class . '::load',        1 );

	} // /init

	/**
	 * Gets list of theme core components with initialization function reference.
	 *
	 * @since 1.0.0
	 *
	 * @param array $do_not_load Array of components to remove from the output array.
	 *
	 * @return array
	 */
	public static function get_core_components( array $do_not_load = array() ): array {

		// Variables

			$components = array_diff(

				// Native theme core components:
				array(
					'A11y',
					'Assets',
					'Block',
					'Content',
					'Customize',
					'Editor',
					'Entry',
					'Footer',
					'Header',
					'Loop',
					'Menu',
					'Security',
					'Setup',
					'Taxonomy',
					'Update',

					/*
					 * NOT COMPONENTS
					 * ==============
					 *
					 * The theme core also contains abstract components,
					 * that are mean to be extended and set up in the
					 * theme. They are not meant to be loaded automatically.
					 * Also, there are sets of useful classes, that can be
					 * used on demand.
					 *
					 * Abstracts components:
					 * - 'Demo',
					 * - 'Media',
					 * - 'Welcome'.
					 *
					 * Classes:
					 * - 'Tool'.
					 */
				),

				// Minus the components not needed for the particular theme.
				$do_not_load
			);


		// Output

			return array_map(
				function( $component ) {
					return __NAMESPACE__ . "\\{$component}\\Component::init";
				},
				array_combine( $components, $components )
			);

	} // /get_core_components

	/**
	 * Sets up the theme core supports.
	 *
	 * @uses add_theme_support( 'WebManDesign/Theme_Core', array(...) );
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	abstract public static function setup_core();

	/**
	 * Loads the theme components.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	abstract public static function load();

}
