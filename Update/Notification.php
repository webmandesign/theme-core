<?php
/**
 * Theme update: Notification component.
 *
 * This only enables WordPress native theme update notification,
 * it does not enables custom theme auto-update functionality.
 * The theme still needs to be updated manually via WordPress
 * dashboard re-upload or via FTP.
 *
 * IMPORTANT:
 * Make sure to run this code even when Envato Market plugin is enabled
 * as we need to run the theme upgrade action hook!
 *
 * @package WebManDesign/Theme_Core/Update
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Update;

use WP_Error;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Notification implements Component_Interface {

	/**
	 * Time until cache transient expires, in seconds. (Time To Live)
	 *
	 * @since 1.0.0
	 * @var int
	 */
	private static int $transient_cache_ttl = 3 * DAY_IN_SECONDS;

	/**
	 * Soft cached retrieved remote data.
	 *
	 * @since 1.0.0
	 * @var null|array|WP_Error
	 */
	private static null|array|WP_Error $remote_data = null;

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Requirements check

			if (
				! current_user_can( 'update_themes' )
				// Skip theme update check for development versions.
				|| version_compare( Support::get( 'version' ), '1.0.0', '<' )
			) {
				return;
			}


		// Processing

			// Actions

				add_action( 'switch_theme',           __CLASS__ . '::transient_cache_flush' );
				add_action( Upgrade::get_hook_name(), __CLASS__ . '::transient_cache_flush' );

			// Filters

				add_filter( 'site_transient_' . 'update_themes', __CLASS__ . '::set' );

	} // /init

	/**
	 * Enables theme update notification when needed.
	 *
	 * Should be hooked onto `site_transient_update_themes`.
	 *
	 * @since 1.0.0
	 *
	 * @param bool|object $data Transient value.
	 *
	 * @return bool|object
	 */
	public static function set( bool|object $value ): bool|object {

		// Variables

			$theme       = Support::get( 'template' );
			$new_version = self::get_update_data();


		// Processing

			if (
				isset( $value->checked[ $theme ] )
				&& ! empty( $new_version )
				&& version_compare( Support::get( 'version' ), $new_version, '<' )
			) {

				// WordPress update data structure.
				$value->response[ $theme ] = array(
					'theme'       => $theme,
					'new_version' => esc_attr( $new_version ),
					'url'         => 'https://webmandesign.github.io/docs/' . Support::get( 'template' ) . '/#update',
					'package'     => false,
				);

				// Tell WordPress, there is a new theme update.
				set_site_transient( 'update_themes', $value );

				// Flush the transient cache.
				delete_site_transient( self::get_transient_name() );

				// We don't have to run this again.
				remove_filter( current_filter(), __METHOD__ );

			} elseif ( isset( $value->response[ $theme ] ) ) {

				/*
				 * We still need to remove a response obtained by WordPress
				 * update for this theme. It is to prevent false update to
				 * a WPORG theme with the same name (slug).
				 *
				 * Unfortunately, on WordPress network setup (multisite)
				 * this only works when the theme is active on main site.
				 */
				unset( $value->response[ $theme ] );
			}


		// Output

			return $value;

	} // /set

	/**
	 * Gets remote server theme update JSON data.
	 *
	 * @since 1.0.0
	 *
	 * @return bool|array Cache transient value or array of data.
	 */
	private static function get_update_data(): bool|array {

		// Variables

			// Get cached data from transient first.
			$data  = get_site_transient( self::get_transient_name() );
			$theme = Support::get( 'template' );


		// Processing

			if ( empty( $data ) ) {

				// This can be overridden with remote data.
				$ttl = self::$transient_cache_ttl;

				// Make sure to call remote server just once.
				if ( null === self::$remote_data ) {
					self::$remote_data = wp_remote_get( Support::get( 'update.version_url' ) );
				}

				if (
					! is_wp_error( self::$remote_data )
					&& isset( self::$remote_data['body'] )
				) {

					$data_remote = json_decode( self::$remote_data['body'], associative: true );

					// Controlling TTL with remote data.
					if ( isset( $data_remote['ttl'] ) ) {
						$ttl = $data_remote['ttl'];
					}

					// If the theme data exist, pull them out.
					if ( isset( $data_remote[ $theme ] ) ) {
						$data = $data_remote[ $theme ];
					}
				}

				// If no data received, set a dummy one to prevent remote data check before TTL.
				if ( empty( $data ) ) {
					$data = '0.0.0';
				}

				// Cache the data in transient.
				set_site_transient( self::get_transient_name(), $data, absint( $ttl ) );
			}


		// Output

			return $data;

	} // /get_update_data

	/**
	 * Flushes the transient of cached update data.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function transient_cache_flush() {

		// Processing

			delete_site_transient( self::get_transient_name() );

	} // /transient_cache_flush

	/**
	 * Returns name of cached theme update notification data transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_cache_update_data';

	} // /get_transient_name

}
