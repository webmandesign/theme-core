<?php
/**
 * Block: Metadata generator class.
 *
 * @package WebManDesign/Theme_Core/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block;

use WebManDesign\Theme\Block\Pattern\Category;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Meta {

	/**
	 * `blockVisibility` metadata viewport translation array.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	private const VIEWPORTS = array(

		'desktop' => array(
			'tablet' => false,
			'mobile' => false,
		),
		'tablet' => array(
			'desktop' => false,
			'mobile'  => false,
		),
		'mobile' => array(
			'desktop' => false,
			'tablet'  => false,
		),

		'< desktop' => array(
			'desktop' => false,
		),
		'> mobile' => array(
			'mobile' => false,
		),
	);

	/**
	 * List of pattern categories where no auto-generated meta name is produces.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	private const EXCLUDED_CATEGORIES = array(

		// WordPress core categories, where there is really
		// no need to use "Category Name" as pattern meta name.
		'columns',
		'text',

		// There is no need for automatic metadata generation
		// for "Site Builder" and "Templates" patterns.
		// These should be set explicitly for each pattern
		// when needed.
		'site',
		'template',

		// Whole page content patterns get names automatically
		// as WordPress produces these from pattern titles.
		'page',
	);

	/**
	 * Returns block metadata string.
	 *
	 * WordPress produces automatic metadata for Pattern block since version 6.6.
	 * However, those use pattern "Title" attribute, but it's better to simplify
	 * to a category label. It makes orientation in page structure easier, faster
	 * (by reading simple, short category names instead of full pattern titles).
	 *
	 * @since 1.0.0
	 *
	 * @param string|array $args {
	 *     Either name, or array of arguments.
	 *
	 *     @type string $name     Block "name" metadata.
	 *     @type string $category Category to use as a "name" if the "name" is not set.
	 *     @type string $viewport Simple viewport setup. See `self::VIEWPORTS` for actual values.
	 *                            Will be translated to proper block viewport metadata setup.
	 *     @type string $vw       Alias for `viewport`.
	 *     @type string $file     Optionally, pattern `__FILE__` can be set here and the category
	 *                            will be obtained from the file path. Useful only ifn no "name"
	 *                            or "category" is set.
	 *     @type bool   $comma    Whether to output comma after the outputted/returned metadata string.
	 * }
	 *
	 * @return string
	 */
	public static function get( string|array $args ): string {

		// Variables

			if (
				is_string( $args )
				&& ! str_contains( $args, '=' )
			) {
				$args = array( 'name' => $args );
			}

			$args = wp_parse_args( $args, array(
				'name'     => '',
				'category' => '',
				'viewport' => '',
				'vw'       => '',
				'file'     => '',
				'comma'    => true,
			) );

			if (
				empty( $args['viewport'] )
				&& $args['vw']
			) {
				$args['viewport'] = $args['vw'];
			}

			$metadata = array(
				'name' => esc_attr( trim( (string) $args['name'] ) ),
			);

			$output = '';


		// Processing

			// Name.
			if ( empty( $metadata['name'] ) ) {

				// If category is empty, attempt to set it from file path.
				if ( empty( $args['category'] ) ) {
					$args['category'] = basename( dirname( $args['file'] ) );
				}

				// Make sure to include prefixed category names in excluded list.
				$excluded_categories = array_merge(
					self::EXCLUDED_CATEGORIES,
					array_map(
						fn( string $cat ): string => Category::get_name( $cat ),
						self::EXCLUDED_CATEGORIES
					)
				);

				// For automatic name we need the pattern category!
				if (
					! empty( $args['category'] )
					// && ! in_array( $args['category'], $excluded_categories )
				) {

					// Get prefixed category name.
					$custom_categories = array_column( Category::get_custom(), 'name' );
					if ( in_array( $args['category'], $custom_categories ) ) {
						$args['category'] = Category::get_name( $args['category'] );
					}

					$registered_categories = Category::get_registered();

					$metadata['name'] = esc_attr( $registered_categories[ $args['category'] ] );
				}
			}

			// Viewport.
			if ( isset( self::VIEWPORTS[ $args['viewport'] ] ) ) {
				$metadata['blockVisibility']['viewport'] = self::VIEWPORTS[ $args['viewport'] ];
			}

			// Remove empty metadata.
			$metadata = array_filter( $metadata );

			// Output setup.
			if ( ! empty( $metadata ) ) {
				$output = '"metadata":' . wp_json_encode( $metadata );

				if ( $args['comma'] ) {
					$output .= ',';
				}
			}


		// Output

			return $output;

	} // /get

	/**
	 * Prints/echoes block metadata string.
	 *
	 * @since 1.0.0
	 *
	 * @param string|array $args See `self::get()` for description.
	 *
	 * @return void
	 */
	public static function print( string|array $args ) {

		// Processing

			echo self::get( $args );

	} // /print

}
