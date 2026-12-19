<?php
/**
 * Editor: Theme JSON duotone modifier component.
 *
 * Replaces color slugs and `?` for actual color hex values.
 * Generates automatic duotones based on color contrast.
 *
 * IMPORTANT:
 * Color palette is used here and the color values are being
 * processed with `maybe_hash_hex_color()` as duotones need
 * to be set up with actual color HEX values!
 * If the theme color palette uses CSS variables of color
 * functions to set up color values, set the duotone(s)
 * with correct HEX color directly in `theme.json` file!
 * @uses WebManDesign\Theme\Customize\Colors::get_palette()
 *
 * @package WebManDesign/Theme_Core/Editor/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor\Block;

use WebManDesign\Theme\Tool\Color;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_Duotone extends Abstract_JSON_Settings_Color {

	/**
	 * Returns JSON `settings.color` scope key.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_key(): string {

		// Output

			return 'duotone';

	} // /get_key

	/**
	 * Returns modified scoped JSON `settings.color` data.
	 *
	 * @since 1.0.0
	 *
	 * @param array $scoped_data List of specific/scoped theme JSON data from `settings.color.SCOPE`.
	 *
	 * @return array
	 */
	public static function get_modified( array $scoped_data ): array {

		// Variables

			$replacements = static::get_replacements();

			/*
			 * Sort color replacement array by slug descending to prevent partial
			 * replacement of just `main` in `main-appendix` color slugs (such as
			 * in `accent-1`/`accent-1-mixed`, or `contrast`/`contrast-alt` colors).
			 */
			krsort( $replacements );


		// Processing

			foreach ( $scoped_data as $key => $args ) {
				$colors = array();

				// Replaces color slug for actual color hex value.
				foreach ( $args['colors'] as $color_value ) {
					$colors[] = str_replace(
						array_keys( $replacements ),
						array_values( $replacements ),
						$color_value
					);
				}

				// Automatically generates contrast color (the empty (or `?`) value color).
				if ( 1 === count( array_filter( $colors ) ) ) {
					$color = implode( '', $colors );

					// FYI: Duotone colors array: [ 0:Shadows, 1:Highlights ]
					if ( Color::is_dark( $color ) ) {
						$colors = array( $color, '#ffffff' );
					} else {
						$colors = array( '#000000', $color );
					}
				}

				$scoped_data[ $key ]['colors'] = $colors;
			}


		// Output

			return $scoped_data;

	} // /get_modified

	/**
	 * Returns array of duotone color replacements.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_replacements(): array {

		// Output

			/**
			 * Filters array of duotone color replacements.
			 *
			 * @since 1.0.0
			 *
			 * @param array $replacements Array of string to replace and replacement string pairings.
			 */
			return (array) apply_filters(
				'webmandesign/theme/hook/duotone/replace',
				array_merge(
					// Only HEX color values are allowed!
					array_filter(
						array_map( 'maybe_hash_hex_color', static::$color_palette ),
						fn( $color ) => str_starts_with( $color, '#' )
					),
					array( '?' => '' )
				)
			);

	} // /get_replacements

}
