<?php
/**
 * Block: Patterns manager component.
 *
 * @package WebManDesign/Theme_Core/Block/Pattern
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Pattern;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Manager implements Component_Interface {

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

				add_action( 'after_setup_theme', __CLASS__ . '::remove_core_patterns' );

			// Filters

				add_filter( 'theme_block_pattern_files', __CLASS__ . '::skip_partials' );

	} // /init

	/**
	 * Removes core block patterns.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function remove_core_patterns() {

		// Processing

			remove_theme_support( 'core-block-patterns' );

	} // /remove_core_patterns

	/**
	 * Removes pattern partial files from registration.
	 *
	 * Partial files are prefixed with `_`.
	 *
	 * @since 1.0.0
	 *
	 * @param array $files Array of theme files found within `patterns` directory.
	 *
	 * @return void
	 */
	public static function skip_partials( array $files ): array {

		// Output

			return array_filter(
				$files,
				fn( $file ) => ! str_starts_with( basename( $file ), '_' )
			);

	} // /skip_partials

}
