<?php
/**
 * Block: Template Part areas component.
 *
 * @package WebManDesign/Theme_Core/Block/Template_Part
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Template_Part;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Areas implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Filters

				add_filter( 'default_wp_template_part_areas', __CLASS__ . '::get_areas' );

	} // /init

	/**
	 * Returns custom Template Part areas.
	 *
	 * @since 1.0.0
	 *
	 * @param array $area_definitions
	 *
	 * @return array
	 */
	public static function get_areas( array $area_definitions ): array {

		// Variables

			/**
			 * Filters custom Template Part areas setup array.
			 *
			 * Unfortunately, custom icons are still not supported as of WP7.1.
			 * @link https://github.com/WordPress/gutenberg/issues/36814
			 * @link https://github.com/WordPress/gutenberg/blob/trunk/packages/core-data/src/utils/get-template-part-icon.js
			 *
			 * @since 1.0.0
			 *
			 * @param array $areas {
			 *     The allowed template part area values.
			 *
			 *     @type array ...$0 {
			 *         Data for the template part area.
			 *
			 *         @type string $area        Template part area name.
			 *         @type string $area_tag    Template part area tag.
			 *         @type string $description Template part area description.
			 *         @type string $icon        Template part area icon.
			 *         @type string $label       Template part area label.
			 *     }
			 * }
			 */
			$areas = (array) apply_filters( 'webmandesign/theme/template_part/areas', array(

				'comments' => array(
					'label'       => esc_html_x( 'Comments', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Comments template defines an area that displays comments list, navigation and comments form.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'comment',
				),

				'content' => array(
					'label'       => esc_html_x( 'Content', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Content template defines an area that displays a page content.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'post-content',
				),

				'menu' => array(
					'label'       => esc_html_x( 'Navigational Menu', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Navigational Menu template defines an area that displays a navigational menu, or list of links.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'navigation',
				),

				'meta' => array(
					'label'       => esc_html_x( 'Entry Meta', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Entry Meta template defines an area that displays post meta data, such as post author, publish date, taxonomy terms, or comments count.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'post-categories', // Alternative icons: 'post-terms', 'info'.
				),

				'query' => array(
					'label'       => esc_html_x( 'Query Loop', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Query Loop template defines an area that displays list of posts.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'post-list',
				),

				'sidebar' => array(
					'label'       => esc_html_x( 'Sidebar', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Sidebar template defines an area that displays a sidebar content, sidebar widgets.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'sidebar',
					'area_tag'    => 'section',
				),

				'template' => array(
					'label'       => esc_html_x( 'Template Content', 'Template Part area label', 'theme-core-textdomain' ),
					'description' => esc_html_x( 'The Template Content template part defines an area that displays a template content.', 'Template Part area description', 'theme-core-textdomain' ),
					'icon'        => 'layout',
				),
			) );


		// Processing

			$prefix = Support::get( 'theme-slug' );
			$areas  = array_map(
				fn( array $args, string $area ) => wp_parse_args(
					$args,
					array(
						'area'        => "{$prefix}/{$area}",
						'area_tag'    => 'div',
						'description' => '',
						'icon'        => 'layout',
						'label'       => '',
					)
				),
				$areas,
				array_keys( $areas )
			);


		// Output

			return array_merge( $area_definitions, $areas );

	} // /get_areas

}
