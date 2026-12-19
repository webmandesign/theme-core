<?php
/**
 * Entry: Page template component.
 *
 * @package WebManDesign/Theme_Core/Entry
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Entry;

use WP_Theme_JSON_Data;
use WP_Theme_JSON_Data_Gutenberg;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Entry\Page_Template\Sidebar,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Page_Template implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Variables

			$supported_page_templates = (array) Support::get( 'page_templates' );


		// Processing

			if ( in_array( 'custom-with-sidebar', $supported_page_templates ) ) {
				Sidebar::init();
			}

			// Filters

				add_filter( 'wp_theme_json_data_theme', __CLASS__ . '::public_post_type_custom_templates' );

				add_filter( 'block_editor_settings_all', __CLASS__ . '::default_custom_template_content' );

	} // /init

	/**
	 * Enables block custom templates for public post types.
	 *
	 * @since 1.0.0
	 *
	 * @param WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg $theme_json
	 *
	 * @return WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg
	 */
	public static function public_post_type_custom_templates(
		WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg $theme_json
	): WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg {

		// Variables

			$data = $theme_json->get_data();


		// Requirements check

			if ( empty( $data['customTemplates'] ) ) {
				return $theme_json;
			}


		// Processing

			$data['customTemplates'] = array_map(
				function( array $custom_template ): array {

					if (
						! empty( $custom_template['postTypes'] )
						&& 'public-post-types' === $custom_template['postTypes'][0]
					) {

						// If using magic value ("public-post-types"), assign to every public post type.
						$custom_template['postTypes'] = get_post_types( array( 'public' => true ) );

						// Except maybe `attachment` post type.
						unset( $custom_template['postTypes']['attachment'] );

						$custom_template['postTypes'] = array_values( $custom_template['postTypes'] );
					}

					return $custom_template;
				},
				$data['customTemplates']
			);

			$data = array(
				'version'         => $data['version'],
				'customTemplates' => $data['customTemplates'],
			);


		// Output

			return $theme_json->update_with( $data );

	} // /public_post_type_custom_templates

	/**
	 * Sets default custom page template content.
	 *
	 * Content for custom page template created from page edit screen.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings See `block_editor_settings_all` hook for array structure.
	 *
	 * @return array
	 */
	public static function default_custom_template_content( array $settings ): array {

		// Processing

			$settings['defaultBlockTemplate'] =
				'<!-- wp:post-content {
					"style": {
						"spacing": {
							"padding": {
								"top": "var:preset|spacing|content",
								"bottom": "var:preset|spacing|content"
							}
						}
					},
					"layout": {
						"type": "constrained"
					}
				} /-->';


		// Output

			return $settings;

	} // /default_custom_template_content

}
