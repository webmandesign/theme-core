<?php
/**
 * Theme update: Upgrade action.
 *
 * @package WebManDesign/Theme_Core/Update
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Update;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Upgrade implements Component_Interface {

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

				add_action( 'init', __CLASS__ . '::action' );

	} // /init

	/**
	 * Does custom action on theme version change.
	 *
	 * Also updates theme version transient cache.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function action() {

		// Variables

			$template        = Support::get( 'template' );
			$stylesheet      = get_stylesheet();
			$current_version = get_site_transient( self::get_transient_name() );
			$new_version     = array(
				$template => wp_get_theme( $template )->get( 'Version' ),
				'child'   => array(
					$stylesheet => wp_get_theme()->get( 'Version' ),
				),
			);


		// Processing

			if (
				empty( $current_version )
				|| is_string( $current_version ) // Upgrade old values.
			) {
				$current_version = array(
					$template => '',
					'child'   => array(
						$stylesheet => '',
					),
				);
			}

			if ( empty( $current_version['child'][ $stylesheet ] ) ) {
				$current_version['child'][ $stylesheet ] = '';
			}

			if (
				$new_version[ $template ] != $current_version[ $template ]
				|| $new_version['child'][ $stylesheet ] != $current_version['child'][ $stylesheet ]
			) {

				/**
				 * Fires when theme is being upgraded.
				 *
				 * @since 1.0.0
				 *
				 * @param string $new_version
				 * @param string $current_version
				 */
				do_action( self::get_hook_name(), $new_version, $current_version );

				// Keep it this way as there can be multiple child themes on WP network.
				$current_version[ $template ] = $new_version[ $template ];
				$current_version['child'][ $stylesheet ] = $new_version['child'][ $stylesheet ];

				set_site_transient( self::get_transient_name(), $current_version );
			}

	} // /action

	/**
	 * Returns theme upgrade action hook name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_hook_name(): string {

		// Processing

			return Support::get( 'template' ) . '/upgrade';

	} // /get_hook_name

	/**
	 * Returns name of cached theme version transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_cache_version';

	} // /get_transient_name

}
