<?php
/**
 * Media: Sizes component.
 *
 * @package WebManDesign/Theme_Core/Media
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Media;

use WebManDesign\Theme\{
	Component_Interface,
	Editor\Component as Editor,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Sizes implements Component_Interface {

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

				add_action( 'after_setup_theme', __CLASS__ . '::add_image_size' );

	} // /init

	/**
	 * Adds custom image sizes.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function add_image_size() {

		// Variables

			$image_sizes = self::get();


		// Requirements check

			if ( empty( $image_sizes ) ) {
				return;
			}


		// Processing

			$predefined = self::get_core();

			foreach ( $image_sizes as $size => $args ) {

				if ( in_array( $size, $predefined ) ) {
					continue;
				}

				add_image_size(
					$size,
					$args['width'],
					$args['height'],
					$args['crop']
				);
			}

	} // /add_image_size

	/**
	 * Gets theme image sizes setup array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get(): array {

		// Variables

			/**
			 * Filters image sizes setup array.
			 *
			 * Array key stands for image registration ID.
			 * Array values consist of single image size setup array.
			 *
			 * @since 1.0.0
			 *
			 * @example
			 *
			 * @param array $image_sizes
			 */
			$image_sizes = (array) apply_filters( 'webmandesign/theme/media/sizes', array() );


		// Processing

			$image_sizes = array_filter(
				array_map(
					function( $args = array() ) {

						// Parsing image size setup args.
						$args = wp_parse_args( (array) $args, array(
							'name'        => '', // Human readable image size name.
							'description' => '', // Human readable image size description.
							'width'       => 100,
							'height'      => 100,
							'crop'        => false,
						) );

						if ( ! empty( $args['name'] ) ) {
							return $args;
						} else {
							return null;
						}
					},
					$image_sizes
				)
			);


		// Output

			return $image_sizes;

	} // /get

	/**
	 * Returns array of core WordPress image size keys.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_core(): array {

		// Output

			return array( 'thumbnail', 'medium', 'medium_large', 'large' );

	} // /get_core

}
