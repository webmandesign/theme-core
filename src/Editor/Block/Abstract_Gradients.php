<?php
/**
 * Editor: Theme JSON gradients modifier component.
 *
 * Adds automatically generated gradients. (Set custom position
 * with `{"gradient": "GENERATED"},` in `theme.json`. Otherwise
 * the generated gradients will be appended.)
 *
 * Although color palette is used here, we are not processing
 * the actual color value in any way. Mostly, we are using
 * color slugs only. (Optionally the color value may be used
 * in gradient output, but by default we are using CSS variables
 * in gradients, not the actual color values.)
 * @uses WebManDesign\Theme\Customize\Colors::get_palette()
 * @uses WebManDesign\Theme\Customize\Colors::get_slugs_accent()
 *
 * @package WebManDesign/Theme_Core/Editor/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor\Block;

use WebManDesign\Theme\Customize\Colors;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_Gradients extends Abstract_JSON_Settings_Color {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {

		// Processing

			parent::init();

			// Filters

				add_filter( 'webmandesign/theme/gradients/types', static::class . '::set_types', 0 );
				add_filter( 'webmandesign/theme/gradients/args',  static::class . '::set_args',  0 );

	} // /init

	/**
	 * Returns JSON `settings.color` scope key.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_key(): string {

		// Output

			return 'gradients';

	} // /get_key

	/**
	 * Returns modified scoped JSON `settings.color` data.
	 *
	 * @since 1.0.0
	 *
	 * @param array $scoped_data
	 *
	 * @return array
	 */
	public static function get_modified( array $scoped_data ): array {

		// Variables

			$gradient_types = static::get_types();
			$gradient_args  = static::get_args();


		// Requirements check

			if (
				empty( $gradient_types )
				|| empty( $gradient_args )
			) {
				return $scoped_data;
			}


		// Processing

			$gradients      = array();
			$color_groups   = static::get_color_groups();
			$gradient_types = array_combine(
				array_column( $gradient_types, 'slug' ),
				$gradient_types
			);

			foreach ( static::$color_palette as $slug => $value ) {

				// What gradient types should be generated for this color.
				$types = array();
				foreach ( $color_groups as $group => $conditional_callable ) {

					if (
						array_key_exists( $group, $gradient_args )
						&& is_callable( $conditional_callable )
						&& call_user_func( $conditional_callable, $slug, $value )
					) {

						$add_to_types = (array) $gradient_args[ $group ];
						ksort( $add_to_types );
						$types = array_merge( $types, $add_to_types );
					}
				}

				// Add gradient types for this color.
				foreach ( $types as $type ) {
					$gradients[] = array(

						'name' => str_replace(
							'%s',
							( static::$color_names[ $slug ] ?? '—' ),
							$gradient_types[ $type ]['name']
						),

						'slug' => str_replace(
							'COLORSLUG',
							$slug,
							$type
						),

						'gradient' => str_replace(
							array(
								'COLORSLUG',
								'COLORVALUE',
							),
							array(
								$slug,
								$value
							),
							$gradient_types[ $type ]['gradient']
						),
					);
				}
			}

			// Inserting automatically generated gradients (into custom position).
			$position = array_search(
				'GENERATED',
				array_column( $scoped_data, 'gradient' )
			);
			if ( false !== $position ) {

				array_splice(
					$scoped_data,
					$position,
					1,
					$gradients
				);

			} else {

				// By default, append to existing gradients setup.
				$scoped_data = array_merge(
					$scoped_data,
					$gradients
				);
			}


		// Output

			return $scoped_data;

	} // /get_modified

	/**
	 * Returns setup array for different gradient types.
	 *
	 * Placeholders to be replaced:
	 * - %s         => replaced with the actual color name (in name field only),
	 * - COLORSLUG  => replaced with the color slug,
	 * - COLORVALUE => replaced with the color value.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_types(): array {

		// Output

			/**
			 * Filters gradient types array.
			 *
			 * @since 1.0.0
			 *
			 * @param array $gradient_types
			 */
			return (array) apply_filters( 'webmandesign/theme/gradients/types', array() );

	} // /get_types

	/**
	 * Returns setup array for generating automatic gradients.
	 *
	 * @see `webmandesign/theme/gradients/args/groups` filter above for available color groups
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_args(): array {

		// Output

			/**
			 * Filters setup array for generating automatic gradients.
			 *
			 * @since 1.0.0
			 *
			 * @param array $gradient_args
			 */
			return (array) apply_filters( 'webmandesign/theme/gradients/args', array() );

	} // /get_args

	/**
	 * Returns default array for gradient types setup.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_types_default(): array {

		// Output

			return array(

				'grad-10-10' => array(
					/* translators: %s: Placeholder for color name. */
					'name'     => esc_html__( '%s: Color cut, horizontally', 'theme-core-textdomain' ),
					'slug'     => 'COLORSLUG-cut-h',
					'gradient' => 'linear-gradient('
						. 'to right,'
						. 'var(--wp--preset--color--COLORSLUG) var(--theme--css--gradient-stop--hard),'
						. 'rgb(from var(--wp--preset--color--COLORSLUG) r g b / 0%) var(--theme--css--gradient-stop--hard)'
						. ')',
				),
				'grad-10-20' => array(
					/* translators: %s: Placeholder for color name. */
					'name'     => esc_html__( '%s: Cut to color, horizontally', 'theme-core-textdomain' ),
					'slug'     => 'cut-COLORSLUG-h',
					'gradient' => 'linear-gradient('
						. 'to left,'
						. 'var(--wp--preset--color--COLORSLUG) var(--theme--css--gradient-stop--hard),'
						. 'rgb(from var(--wp--preset--color--COLORSLUG) r g b / 0%) var(--theme--css--gradient-stop--hard)'
						. ')',
				),

				'grad-20-10' => array(
					/* translators: %s: Placeholder for color name. */
					'name'     => esc_html__( '%s: Color cut, vertically', 'theme-core-textdomain' ),
					'slug'     => 'COLORSLUG-cut-v',
					'gradient' => 'linear-gradient('
						. 'to bottom,'
						. 'var(--wp--preset--color--COLORSLUG) var(--theme--css--gradient-stop--hard),'
						. 'rgb(from var(--wp--preset--color--COLORSLUG) r g b / 0%) var(--theme--css--gradient-stop--hard)'
						. ')',
				),
				'grad-20-20' => array(
					/* translators: %s: Placeholder for color name. */
					'name'     => esc_html__( '%s: Cut to color, vertically', 'theme-core-textdomain' ),
					'slug'     => 'cut-COLORSLUG-v',
					'gradient' => 'linear-gradient('
						. 'to top,'
						. 'var(--wp--preset--color--COLORSLUG) var(--theme--css--gradient-stop--hard),'
						. 'rgb(from var(--wp--preset--color--COLORSLUG) r g b / 0%) var(--theme--css--gradient-stop--hard)'
						. ')',
				),

				'grad-30-10' => array(
					/* translators: %s: Placeholder for color name. */
					'name'     => esc_html__( '%s: Color fade, vertically', 'theme-core-textdomain' ),
					'slug'     => 'COLORSLUG-fade-v',
					'gradient' => 'linear-gradient('
						. 'to bottom,'
						. 'var(--wp--preset--color--COLORSLUG) var(--theme--css--gradient-stop--soft),'
						. 'rgb(from var(--wp--preset--color--COLORSLUG) r g b / 0%) 100%'
						. ')',
				),
				'grad-30-20' => array(
					/* translators: %s: Placeholder for color name. */
					'name'     => esc_html__( '%s: Fade to color, vertically', 'theme-core-textdomain' ),
					'slug'     => 'fade-COLORSLUG-v',
					'gradient' => 'linear-gradient('
						. 'to top,'
						. 'var(--wp--preset--color--COLORSLUG) var(--theme--css--gradient-stop--soft),'
						. 'rgb(from var(--wp--preset--color--COLORSLUG) r g b / 0%) 100%'
						. ')',
				),
			);

	} // /get_types_default

	/**
	 * Returns default array for generating automatic gradients (based on color group).
	 *
	 * @see `self::get_color_groups()` for available color groups.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_args_default(): array {

		// Output

			return array(

				'SOLID' => array(

					'all-10-10' => 'COLORSLUG-cut-h',
					'all-10-20' => 'cut-COLORSLUG-h',

					'all-20-10' => 'COLORSLUG-cut-v',
					'all-20-20' => 'cut-COLORSLUG-v',

					'all-30-10' => 'COLORSLUG-fade-v',
					'all-30-20' => 'fade-COLORSLUG-v',
				),
			);

	} // /get_args_default

	/**
	 * Returns array of available color group names and conditional callback pairs.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_color_groups(): array {

		// Variables

			$accent_colors = Colors::get_slugs_accent();


		// Output

			/**
			 * Filters array of available color group names and conditional callback pairs.
			 *
			 * Allowed color scopes (of theme palette colors):
			 * - ALL    => affects all colors,
			 * - SOLID  => affects all non-RGBA colors,
			 * - ACCENT => affects accent colors only.
			 *
			 * @since 1.0.0
			 *
			 * @param array $color_groups
			 */
			return (array) apply_filters( 'webmandesign/theme/gradients/color_groups', array(
				// 'group_name' => 'conditional_callable',

				'ALL' => '__return_true',

				'SOLID' => function( string $slug = '', string $value = '' ): bool {
					return ! (
						str_contains( $slug, '-backdrop' )
						|| str_contains( $slug, '-semi' )
						|| str_contains( $value, 'rgba(' )
						|| str_contains( $value, 'rgb(from' )
						|| str_contains( $value, 'rgb( from' )
					);
				},

				'ACCENT' => function( string $slug = '', string $value = '' ) use ( $accent_colors ): bool {
					return
						str_contains( $slug, 'accent-' )
						|| in_array( $slug, $accent_colors );
				},
			) );

	} // /get_color_groups

	/**
	 * Sets setup array for different gradient types.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	abstract public static function set_types(): array;

	/**
	 * Sets setup array for generating automatic gradients.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	abstract public static function set_args(): array;

}
