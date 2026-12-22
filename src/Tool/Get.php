<?php
/**
 * Getters class.
 *
 * Contains methods
 * - to access array in depth based on a path of keys,
 * - to obtain options from global JSON data.
 *
 * @package WebManDesign/Theme_Core/Tool
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Tool;

use WP_Theme_JSON_Resolver;
use WebManDesign\Theme\Support;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Get {

	/**
	 * Soft cache for merged/user global JSON settings and styles.
	 *
	 * @since 1.0.0
	 * @var null|array
	 */
	private static ?array $global_json = null;

	/**
	 * Returns settings and styles (options) from merged core, theme, and user global JSON data.
	 *
	 * IMPORTANT:
	 * Call this after `init.10` action hook!
	 * This is due to using `WP_Theme_JSON_Resolver::get_merged_data()->get_data()`, when
	 * theme color mods (palette, duotones, gradients) need to be generated already.
	 * See "IMPORTANT" below for explanation.
	 *
	 * @see  wp_get_global_settings()
	 * @link https://developer.wordpress.org/reference/functions/wp_get_global_settings/
	 *
	 * @since 1.0.0
	 *
	 * @param string $path    JSON (`theme.json`) path to the setting (such as `settings.color.palette`).
	 * @param mixed  $default Default: NULL.
	 *
	 * @return mixed
	 */
	public static function option( string $path, mixed $default = null ): mixed {

		// Requirements check

			if ( empty( $path ) ) {
				return null;
			}


		// Variables

			if ( null === self::$global_json ) {
				/*
				 * IMPORTANT:
				 * This obtains user and theme settings merged into one
				 * without origin separation (which means the theme values
				 * are overwritten with user ones).
				 *
				 * However, this is only available on `init` action hook
				 * with minimal priority of `10`!
				 *
				 * By then the theme color mods (palette, duotones, gradients)
				 * are already available.
				 *
				 * @link https://developer.wordpress.org/apis/hooks/action-reference/#actions-run-during-a-typical-request
				 */
				self::$global_json = array(
					'merged' => WP_Theme_JSON_Resolver::get_merged_data()->get_data(),
					'user'   => WP_Theme_JSON_Resolver::get_user_data()->get_data(),
				);
			}

			// Default theme custom option path.
			if (
				! str_starts_with( $path, 'USER.' )
				&& ! str_starts_with( $path, 'settings.' )
				&& ! str_starts_with( $path, 'styles.' )
			) {
				$path = "settings.custom.{$path}";
			}


		// Processing

			if ( str_starts_with( $path, 'USER.' ) ) {
				$output = self::deep(
					self::$global_json['user'],
					substr( $path, 5 ),
					$default
				);
			} else {
				$output = self::deep(
					self::$global_json['merged'],
					$path,
					$default
				);
			}


		// Output

			/**
			 * Filters the theme option output value.
			 *
			 * The dynamic portion of the hook name, `$path`, refers to the
			 * JSON path for the option within `theme.json` file.
			 * Example: 'settings.layout'.
			 *
			 * @since 1.0.0
			 *
			 * @param mixed $output Default: NULL.
			 */
			return apply_filters( "webmandesign/theme/option/{$path}", $output );

	} // /option

	/**
	 * Accesses an array in depth based on a path of keys.
	 *
	 * Simplified adaptation of `_wp_array_get()` function.
	 * @link https://developer.wordpress.org/reference/functions/_wp_array_get/
	 *
	 * @since 1.0.0
	 *
	 * @param array        $input_array   Associative array to obtain the key (path) from.
	 * @param string|array $path          String of array keys separated with `.` or array of keys.
	 * @param mixed        $default_value Returned default, fallback value.
	 *
	 * @return mixed
	 */
	public static function deep(
		array        $input_array,
		string|array $path,
		mixed        $default_value = null
	): mixed {

		// Variables

			if ( is_string( $path ) ) {
				$path = explode( '.', $path );
			}


		// Processing

			foreach ( $path as $path_element ) {

				if ( ! is_array( $input_array ) ) {
					return $default_value;
				}

				if ( isset( $input_array[ $path_element ] ) ) {
					$input_array = $input_array[ $path_element ];
					continue;
				}

				return $default_value;
			}


		// Output

			return $input_array;

	} // /deep

	/**
	 * Returns SVG file content.
	 *
	 * @since 1.0.0
	 *
	 * @param string $file File name or path relative to theme.
	 *
	 * @return string
	 */
	public static function SVG( string $file ): string {

		// Variables

			$extension = '.svg';

			if ( $extension !== substr( $file, -4 ) ) {
				$file .= $extension;
			}

			if ( ! str_starts_with( $file, '/' ) ) {
				$file = Support::get( 'path.core_svg' ) . $file;
			}

			$file = get_theme_file_path( $file );

			/**
			 * Filters SVG code output.
			 *
			 * @since 1.0.0
			 *
			 * @param string $svg  SVG code.
			 * @param string $file SVG file requested.
			 */
			$output = trim( (string) apply_filters( 'webmandesign/theme/hook/svg', '', $file ) );


		// Processing

			if (
				empty( $output )
				&& file_exists( $file )
			) {
				ob_start();
				include $file;
				$output = trim( ob_get_clean() );
			}


		// Output

			return $output;

	} // /SVG

}
