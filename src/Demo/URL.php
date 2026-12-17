<?php
/**
 * Demo URL class.
 *
 * @package WebManDesign/Theme_Core/Demo
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Demo;

use WebManDesign\Theme\Support;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class URL {

	/**
	 * Returns demo asset URL.
	 *
	 * @since 1.0.0
	 *
	 * @param string $type
	 * @param string $filename
	 * @param string $context
	 *
	 * @return string
	 */
	public static function get(
		string $type     = 'image',
		string $filename = '',
		string $context  = ''
	): string {

		// Variables

			if ( 'video' === $type ) {
				$extension = (string) ( Support::get( 'assets.extension.video' ) ?? '.mp4' );
			} else {
				$extension = (string) ( Support::get( 'assets.extension.image' ) ?? '.webp' );
			}

			$extension = trim( $extension, '.' );

			if ( false === stripos( $filename, '.' ) ) {
				$filename .= ".{$extension}";
			}


		// Output

			/**
			 * Filters URL of the demo asset based on the context provided.
			 *
			 * @since 1.0.0
			 *
			 * @param string $url
			 * @param string $context
			 */
			return (string) apply_filters(
				"webmandesign/theme/demo_{$type}",
				add_query_arg(
					'ver',
					'v' . Support::get( 'version' ),
					get_theme_file_uri( Support::get( 'path.assets' ) . "{$type}s/demo/{$filename}" )
				),
				$context
			);

	} // /get

	/**
	 * Returns demo image URL.
	 *
	 * @since 1.0.0
	 *
	 * @param string $filename
	 * @param string $context
	 *
	 * @return string
	 */
	public static function get_image( string $filename = '', string $context = '' ): string {

		// Output

			return self::get( 'image', $filename, $context );

	} // /get_image

	/**
	 * Returns demo video URL.
	 *
	 * @since 1.0.0
	 *
	 * @param string $filename
	 * @param string $context
	 *
	 * @return string
	 */
	public static function get_video( string $filename = '', string $context = '' ): string {

		// Output

			return self::get( 'video', $filename, $context );

	} // /get_video

}
