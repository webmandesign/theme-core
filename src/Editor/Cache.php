<?php
/**
 * Editor: Cache class.
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Update\Upgrade,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Cache implements Component_Interface {

	/**
	 * Theme JSON new data soft cache.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	public static array $data = array();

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

				add_action( 'customize_save_after',            __CLASS__ . '::flush' );
				add_action( 'save_post_' . 'wp_global_styles', __CLASS__ . '::flush' );
				add_action( 'switch_theme',                    __CLASS__ . '::flush' );
				add_action( Upgrade::get_hook_name(),          __CLASS__ . '::flush' );

	} // /init

	/**
	 * Returns data from cache.
	 *
	 * @since 1.0.0
	 *
	 * @param string $scope
	 *
	 * @return null|array
	 */
	public static function get( string $scope = '' ): ?array {

		// Requirements check

			if ( isset( self::$data[ $scope ] ) ) {
				return (array) self::$data[ $scope ];
			}


		// Variables

			self::$data = array_filter( (array) get_transient( self::get_transient_name() ) );


		// Processing

			return self::$data[ $scope ] ?? null;

	} // /cache_get

	/**
	 * Saves data to cache.
	 *
	 * @since 1.0.0
	 *
	 * @param string $scope
	 * @param array  $data  Array of theme JSON data to cache.
	 *
	 * @return void
	 */
	public static function set( string $scope, array $data ) {

		// Processing

			self::$data[ $scope ] = array_filter( (array) $data );

			set_transient( self::get_transient_name(), self::$data );

	} // /cache_set

	/**
	 * Flushes cached data.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function flush() {

		// Processing

			delete_transient( self::get_transient_name() );

	} // /cache_flush

	/**
	 * Returns name of cached theme JSON data transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_cache_theme_json';

	} // /get_transient_name

}
