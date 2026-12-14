<?php
/**
 * Editor: Child theme component.
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor;

use WP_Theme_JSON_Data;
use WP_Theme_JSON_Data_Gutenberg;
use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Child_Theme implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

			// Filters

				/*
				 * We have to use `wp_theme_json_data_theme` hook here due to WordPress issue.
				 * @link @link  https://github.com/WordPress/gutenberg/issues/56920
				 */
				add_filter( 'wp_theme_json_data_theme', __CLASS__ . '::fix', 0 );

	} // /init

	/**
	 * Fixes `theme.json` data when using a child theme.
	 *
	 * Makes sure the parent theme `theme.json` data are also loaded.
	 *
	 * @link https://github.com/WordPress/gutenberg/issues/45811#issuecomment-1319599563
	 *
	 * (As of WordPress 6.9, this is still needed.)
	 *
	 * @since 1.0.0
	 *
	 * @param WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg $theme_json
	 *
	 * @return WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg
	 */
	public static function fix(
		WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg $theme_json
	): WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg {

		// Requirements check

			if ( ! is_child_theme() ) {
				return $theme_json;
			}


		// Output

			if ( file_exists( get_stylesheet_directory() . '/theme.json' ) ) {

				return $theme_json->update_with( array_replace_recursive(

					wp_json_file_decode(
						get_template_directory() . '/theme.json',
						array( 'associative' => true )
					),

					wp_json_file_decode(
						get_stylesheet_directory() . '/theme.json',
						array( 'associative' => true )
					)
				) );

			} else {

				return $theme_json->update_with(

					wp_json_file_decode(
						get_template_directory() . '/theme.json',
						array( 'associative' => true )
					)
				);
			}

	} // /fix

}
