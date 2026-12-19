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
	 * Pattern slug prefix.
	 *
	 * Set in `self::init()`.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	private static string $slug_prefix;

	/**
	 * Always keep patterns from these categories.
	 *
	 * If user wants to deregister a pattern from these categories,
	 * the theme will not allow that.
	 *
	 * This presumes patterns slug are set as:
	 * `theme-slug/pattern-category/pattern-name`
	 *
	 * @since 1.0.0
	 * @var array
	 */
	private static array $keep_categories = array(
		'site',
		'template',
	);

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			self::$slug_prefix     = Support::get( 'theme-slug' ) . '/';
			self::$keep_categories = array_map( 'trailingslashit', self::$keep_categories );

			// Actions

				add_action( 'after_setup_theme', __CLASS__ . '::remove_core_patterns' );

			// Filters

				add_filter( 'theme_block_pattern_files', __CLASS__ . '::remove_partials',   0 );
				add_filter( 'theme_block_pattern_files', __CLASS__ . '::remove_categories', 2 );
				add_filter( 'theme_block_pattern_files', __CLASS__ . '::remove_slugs',      4 );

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
	 * @return array
	 */
	public static function remove_partials( array $files ): array {

		// Output

			return array_filter(
				$files,
				fn( $file ) => ! str_starts_with( basename( $file ), '_' )
			);

	} // /remove_partials

	/**
	 * Removes specified pattern categories from registration.
	 *
	 * @since 1.0.0
	 *
	 * @param array $files Array of theme files found within `patterns` directory.
	 *
	 * @return array
	 */
	public static function remove_categories( array $files ): array {

		// Variables

			$categories = array_diff(
				array_map( 'trailingslashit', array_filter(
					/**
					 * Filters array of pattern categories which patterns are not registered.
					 *
					 * @since 1.0.0
					 *
					 * @param array $pattern_categories
					 */
					(array) apply_filters( 'webmandesign/theme/hook/pattern/remove/categories', array() )
				) ),
				self::$keep_categories
			);


		// Requirements check

			if ( empty( $categories ) ) {
				return $files;
			}


		// Processing

			foreach ( $files as $key => $file ) {
				$path = str_replace( $categories, '#removeThis/', $key );

				if ( false !== stripos( $path, '#removeThis/' ) ) {
					unset( $files[ $key ] );
				}
			}


		// Output

			return $files;

	} // /remove_categories

	/**
	 * Removes specified pattern slugs (or files) from registration.
	 *
	 * The pattern slug should follow this naming convention:
	 * `self::$slug_prefix/pattern-category/pattern-name`.
	 * The important part is `pattern-category/pattern-name` which
	 * usually (always) translates to `folder-name/file-name` of the
	 * file within `patterns` theme root folder.
	 *
	 * @since 1.0.0
	 *
	 * @param array $files Array of theme files found within `patterns` directory.
	 *
	 * @return array
	 */
	public static function remove_slugs( array $files ): array {

		// Variables

			$slugs = array_filter(
				/**
				 * Filters array of pattern slugs which are not registered.
				 *
				 * @since 1.0.0
				 *
				 * @param array $pattern_slugs
				 */
				(array) apply_filters( 'webmandesign/theme/hook/pattern/remove/slugs', array() )
			);


		// Requirements check

			if ( empty( $slugs ) ) {
				return $files;
			}


		// Processing

			$slugs = array_filter(
				array_map(
					function( $slug ) {

						// Removing `.php` so we don't duplicate it below.
						$slug = trim( $slug, '.php' );
						// Removing pattern slug prefix.
						$slug = str_replace( self::$slug_prefix, '', $slug );
						// Slug helper modification for checking the category to keep.
						$check = str_replace( self::$keep_categories, '#skipThis/', $slug );

						return ( str_starts_with( $check, '#skipThis/' ) ) ? ( '' ) : ( $slug . '.php' );
					},
					$slugs
				)
			);


		// Output

			return array_diff_key(
				$files,
				array_combine( $slugs, $slugs )
			);

	} // /remove_slugs

}
