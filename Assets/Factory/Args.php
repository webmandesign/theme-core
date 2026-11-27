<?php
/**
 * Assets: Factory asset arguments class.
 *
 * @package WebManDesign/Theme_Core/Assets/Factory
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets\Factory;

use WebManDesign\Theme\Support;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Args {

	/**
	 * Sets asset arguments for enqueuing or registering.
	 *
	 * If `path` argument is set, it overrides the `src` one,
	 * and it is treated as an asset relative path.
	 *
	 * If no `handle` is set, it will be produced from asset
	 * file name. Handles are automatically prefixed (unless
	 * provided with `\` prefix).
	 *
	 * @since 1.0.0
	 *
	 * @param array $args
	 *
	 * @return array
	 */
	public static function set( array $args = array() ): array {

		// Variables

			$args = wp_parse_args( $args, array(

				// Commons.
				'handle' => '',
				'src'    => '', // Set full asset URL...
				'path'   => '', // ...or relative asset file path (or just a file name).
				'deps'   => array(),
				'ver'    => 'v' . Support::get( 'version' ),

				// Stylesheet related.
				'media' => 'screen',

				// Script related.
				'in_footer' => true,

				// Others.
				'add_data' => array(), // wp_style_add_data() or wp_script_add_data()
				'inline'   => array(), // wp_add_inline_script() or wp_add_inline_style()
				'localize' => array(), // wp_localize_script()

				// Factory control.
				'register' => true, // Whether the asset should be also registered.
			) );


		// Processing

			// Source from relative path.
			if (
				$args['path']
				&& empty( $args['src'] )
			) {

				// Back up the original path before processing.
				$args['path_original'] = $args['path'];

				$replace = array( Support::get( 'path.assets' ) );
				if ( stripos( $args['path'], '.css' ) ) {
					array_unshift( $replace, Support::get( 'path.css' ) );
				} elseif ( stripos( $args['path'], '.js' ) ) {
					array_unshift( $replace, Support::get( 'path.js' ) );
				}

				$src_relative = current( $replace ) . str_replace( $replace, '', $args['path'] );

				$args['path'] = get_theme_file_path( $src_relative );

				if ( file_exists( $args['path'] ) ) {
					$args['src'] = get_theme_file_uri( $src_relative );
					$args['ver'] = 'v' . filemtime( get_theme_file_path( $src_relative ) );

					// Register the path so WordPress can inline the stylesheet when it's small.
					$args['add_data']['path'] = $args['path'];
				} else {
					/*
					 * Invalidate the arguments if the file does not exist.
					 * This will effectively bypass any asset registration and enqueuing.
					 */
					$args = array();
				}
			}

			// Automatic handle from file name.
			if (
				empty( $args['handle'] )
				&& ! empty( $args['src'] )
			) {

				$handle = basename( $args['src'] );
				$handle = explode( '.', $handle );

				$args['handle'] = $handle[0]; // Will be prefixed below.
			}

			// Prefix handle.
			if ( ! empty( $args['handle'] ) ) {
				$args['handle'] = self::get_handle( $args['handle'] );
			}


		// Output

			/**
			 * Filters arguments for the theme asset registration.
			 *
			 * The arguments array comes from both wp_register_style()
			 * and wp_register_script() functions.
			 *
			 * @since 1.0.0
			 *
			 * @param array $args
			 */
			return (array) apply_filters( 'webmandesign/theme/assets/args', $args );

	} // /set

	/**
	 * Returns prefixed asset handle.
	 *
	 * Prefix does not apply for:
	 * - handles that already starts with the prefix,
	 * - handles that start with `\` (it will be removed from the handle).
	 *
	 * @since 1.0.0
	 *
	 * @param string $handle
	 *
	 * @return string
	 */
	public static function get_handle( string $handle ): string {

		// Variables

			if ( str_starts_with( $handle, '\\' ) ) {
				$handle = ltrim( $handle, '\\' );
			} else {

				$prefix = Support::get( 'theme-slug' );

				if ( ! str_starts_with( $handle, $prefix ) ) {
					$handle = $prefix . '-' . $handle;
				}
			}


		// Output

			return $handle;

	} // /get_handle

}
