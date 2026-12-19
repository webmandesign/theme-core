<?php
/**
 * Editor: Theme JSON modifier abstract component.
 *
 * @uses WebManDesign\Theme\Customize\Colors::get_palette()
 *
 * @package WebManDesign/Theme_Core/Editor/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor\Block;

use WP_Theme_JSON_Data;
use WP_Theme_JSON_Data_Gutenberg;
use WebManDesign\Theme\{
	Component_Interface,
	Customize\Colors,
	Editor\Cache,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_JSON_Settings_Color implements Component_Interface {

	/**
	 * Color palette slug and value pairs soft cache.
	 * (Has to keep this here to set it just once!)
	 *
	 * @since 1.0.0
	 * @var array
	 */
	public static array $color_palette = array();

	/**
	 * Color palette slug and name/label pairs soft cache.
	 * (Has to keep this here to set it just once!)
	 *
	 * @since 1.0.0
	 * @var array
	 */
	public static array $color_names = array();

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init(): void {

		// Processing

			// Actions

				add_action( 'after_setup_theme', static::class . '::set_color_palette', 99 );

			// Filters

				add_filter( 'wp_theme_json_data_theme', static::class . '::replace', static::get_priority() );

	} // /init

	/**
	 * Sets color palette soft cache.
	 *
	 * This needs to be hooked where:
	 * - it does not triggers `_load_textdomain_just_in_time` issue (during theme activation),
	 * - it makes the palette ready for `wp_theme_json_data_theme/user` hooks.
	 *
	 * IMPORTANT:
	 * Do not run this on `slef::init()` as it would cause infinite loop!
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function set_color_palette() {

		// Processing

			/*
			 * This gets the (user customized) theme colors.
			 *
			 * Have to be outside `wp_theme_json_data_theme/user`
			 * hooks to prevent infinite loop.
			 */
			self::$color_palette = (array) ( Colors::get_palette( 'theme' ) ?? array() );
			self::$color_palette = array_filter( self::$color_palette );

			/*
			 * We also need actual color names (labels) for Gradients.
			 * @see Gradients::get_modified()
			 */
			self::$color_names = Colors::get_palette( 'data' );
			self::$color_names = (array) ( self::$color_names['theme'] ?? array() );
			self::$color_names = array_column( self::$color_names, 'name', 'slug' );

	} // /set_color_palette

	/**
	 * Replaces specific JSON `settings.color` data with modified value.
	 *
	 * @since 1.0.0
	 *
	 * @param WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg $theme_json
	 *
	 * @return WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg
	 */
	public static function replace(
		WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg $theme_json
	): WP_Theme_JSON_Data|WP_Theme_JSON_Data_Gutenberg {

		// Requirements check

			/*
			 * This is required check as after resetting modified global
			 * styles in Site Editor, this runs in the background without
			 * obtaining proper color palette values and thus saving cache
			 * with wrong (non-replaced) data.
			 *
			 * This check forces rerun and caching of the correct data.
			 */
			if ( empty( static::$color_palette ) ) {
				return $theme_json;
			}

			$cahe_key = static::get_key() . '.' . __FUNCTION__; //?

			if ( is_array( Cache::get( $cahe_key ) ) ) {
				// Update is important here for WordPress global CSS.
				return $theme_json->update_with( Cache::get( $cahe_key ) );
			}


		// Variables

			$data = $theme_json->get_data();

			// No need to continue if we have nothing to modify.
			if ( empty( $data['settings']['color'][ static::get_key() ]['theme'] ) ) {
				Cache::set( $cahe_key, array() );
				return $theme_json;
			}


		// Processing

			$scoped_data = static::get_modified(
				(array) $data['settings']['color'][ static::get_key() ]['theme']
			);

			$data = array(
				'version'  => $data['version'],
				'settings' => array(
					'color' => array(
						static::get_key() => $scoped_data,
					),
				),
			);

			Cache::set( $cahe_key, $data );


		// Output

			return $theme_json->update_with( $data );

	} // /replace

	/**
	 * Returns filter hook priority.
	 *
	 * @since 1.0.0
	 *
	 * @return int
	 */
	public static function get_priority(): int {

		// Output

			return match ( static::get_key() ) {
				'palette'   => 20,
				'gradients' => 30,
				'duotone'   => 40,

				default => 15,
			};

	} // /get_priority

	/**
	 * Returns modified scoped JSON `settings.color` data.
	 *
	 * @since 1.0.0
	 *
	 * @param array $scoped_data List of specific/scoped theme JSON data from `settings.color.SCOPE`.
	 *
	 * @return array
	 */
	abstract public static function get_modified( array $scoped_data ): array;

	/**
	 * Returns JSON `settings.color` scope key.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	abstract public static function get_key(): string;

}
