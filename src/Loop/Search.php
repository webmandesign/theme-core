<?php
/**
 * Loop: Search component.
 *
 * @package WebManDesign/Theme_Core/Loop
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Loop;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Search implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Variables

			$priority = absint( Support::get( 'priority_render' ) );


		// Processing

			// Filters

				add_filter( 'default_template_types', __CLASS__ . '::template_types' );

				add_filter( 'search_template_hierarchy', __CLASS__ . '::template_hierarchy', 5 );

				add_filter( 'get_search_form',          __CLASS__ . '::render__search_form' );
				add_filter( 'render_block_core/search', __CLASS__ . '::render__search_form', $priority, 2 );

	} // /init

	/**
	 * Adds post type specific Search template type.
	 *
	 * @since 1.0.0
	 *
	 * @param array $template_types See `default_template_types` hook for array structure.
	 *
	 * @return array
	 */
	public static function template_types( array $template_types ): array {

		// Processing

			$template_types['search-post-type'] = array(
				'title'       => esc_html_x( 'Search Post Type', 'Template name', 'webmandesign-theme-textdomain' ),
				'description' => esc_html__( 'Displays search results for a specific post type search.', 'webmandesign-theme-textdomain' ),
			);


		// Output

			return $template_types;

	} // /template_types

	/**
	 * Adds post type specific Search template(s) to template hierarchy.
	 *
	 * @since 1.0.0
	 *
	 * @param string[] $templates A list of template candidates, in descending order of priority.
	 *
	 * @return array
	 */
	public static function template_hierarchy( array $templates ): array {

		// Variables

			$post_type = get_query_var( 'post_type', 'any' );

			/**
			 * Filters condition to add new search templates.
			 *
			 * @since 1.0.0
			 *
			 * @param bool   $condition
			 * @param string $post_type
			 */
			$condition = (bool) apply_filters(
				'webmandesign/theme/hook/search_template_hierarchy/condition',
				! empty( $post_type ) && 'any' !== $post_type,
				$post_type
			);


		// Processing

			if ( $condition ) {

				// Fallback template for any (or multiple) post type(s) search results.
				array_unshift( $templates, 'search-post-type.html' );

				// Specific post type search results template.
				if ( 1 === count( (array) $post_type ) ) {
					array_unshift( $templates, 'search-' . current( (array) $post_type ) . '.html' );
				}
			}


		// Output

			return $templates;

	} // /template_hierarchy

	/**
	 * Modifies search form.
	 *
	 * @since 1.0.0
	 *
	 * @param string $html  The rendered block or search form content.
	 * @param array  $block The block being rendered.
	 *
	 * @return string
	 */
	public static function render__search_form( string $html, array $block = array() ): string {

		// Variables

			$post_type = get_query_var( 'post_type', 'any' );


		// Requirements check

			if (
				empty( $post_type )
				|| 'any' === $post_type
				|| stripos( $html, ' name="post_type' )
			) {
				return $html;
			}


		// Processing

			if ( is_array( $post_type ) ) {

				$input = implode(
					'',
					array_map(
						fn( $item ) => (
							'<input '
							. 'type="hidden" '
							. 'name="post_type[]" '
							. 'value="' . esc_attr( $item ) . '" '
							. '/>'
						),
						array_filter( (array) $post_type )
					)
				);

			} else {

				$input =
					'<input '
					. 'type="hidden" '
					. 'name="post_type" '
					. 'value="' . esc_attr( $post_type ) . '" '
					. '/>';
			}


		// Output

			return str_replace(
				'</form>',
				$input . '</form>',
				$html
			);

	} // /render__search_form

}
