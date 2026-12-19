<?php
/**
 * Customize: Colors component.
 *
 * @package WebManDesign/Theme_Core/Customize
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Customize;

use WP_Theme_JSON_Resolver;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Update\Upgrade,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Colors implements Component_Interface {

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

				add_action( 'customize_save_after',            __CLASS__ . '::transient_cache_flush' );
				add_action( 'save_post_' . 'wp_global_styles', __CLASS__ . '::transient_cache_flush' );
				add_action( 'switch_theme',                    __CLASS__ . '::transient_cache_flush' );
				add_action( Upgrade::get_hook_name(),          __CLASS__ . '::transient_cache_flush' );

	} // /init

	/**
	 * Returns array of website color palettes.
	 *
	 * IMPORTANT:
	 * Have to use `WP_Theme_JSON_Resolver` here instead of `Tool\Get::option()`
	 * as this method may be called before `init.10` hook (which WordPress uses
	 * to set merged global styles).
	 * @see Editor\Block\Abstract_JSON_Settings_Color::set_color_palette()
	 *
	 * @since 1.0.0
	 *
	 * @param string $scope A palette scope to return.
	 *
	 * @return array
	 */
	public static function get_palette( string $scope = '' ): array {

		// Variables

			$palette = get_transient( self::get_transient_name() );


		// Processing

			if ( ! is_array( $palette ) ) {

				// Using `get_raw_data()` as we also need `black` and `white` color values from default WP palette.
				$data_raw = WP_Theme_JSON_Resolver::get_user_data()->get_raw_data();
				$palette  = array(
					// Order is important here to override WP black and white colors by the theme.
					'custom'  => array(), // User added colors.
					'theme'   => array(), // (User modified) theme colors.
					'default' => array(), // (User modified) WP default colors.
					'data'    => array(), // Raw source data.
				);

				// First get user modified palettes.
				foreach ( $palette as $scope => $value ) {
					if ( ! empty( $data_raw['settings']['color']['palette'][ $scope ] ) ) {
						$palette['data'][ $scope ] = (array) $data_raw['settings']['color']['palette'][ $scope ];
						$palette[ $scope ]         = array_column( $palette['data'][ $scope ], 'color', 'slug' );
					}
				}

				// User hasn't modified theme palette, get it from theme.
				if ( empty( $palette['theme'] ) ) {
					$data_raw = WP_Theme_JSON_Resolver::get_theme_data()->get_raw_data();

					if ( ! empty( $data_raw['settings']['color']['palette']['theme'] ) ) {
						$palette['data']['theme'] = (array) $data_raw['settings']['color']['palette']['theme'];
						$palette['theme']         = array_column( $palette['data']['theme'], 'color', 'slug' );
					}
				}

				// User hasn't modified WordPress core palette, get it from core.
				if ( empty( $palette['default'] ) ) {
					$data_raw = WP_Theme_JSON_Resolver::get_core_data()->get_raw_data();

					if ( ! empty( $data_raw['settings']['color']['palette']['default'] ) ) {
						$palette['data']['default'] = (array) $data_raw['settings']['color']['palette']['default'];
						$palette['default']         = array_column( $palette['data']['default'], 'color', 'slug' );
					}
				}

				set_transient( self::get_transient_name(), $palette );
			}

			if ( isset( $palette[ $scope ] ) ) {
				$palette = (array) $palette[ $scope ];
			} else {
				unset( $palette['data'] );
			}


		// Output

			/**
			 * Filters array of website color palettes.
			 *
			 * @since 1.0.0
			 *
			 * @param array $palette {
			 *     @type array $custom {
			 *         Array of palette color slug and value pairings. From user customized values.
			 *
			 *         @type string $slug Value of the color (by slug).
			 *     }
			 *     @type array $theme {
			 *         Array of palette color slug and value pairings. From theme palette.
			 *
			 *         @type string $slug Value of the color (by slug).
			 *     }
			 *     @type array $default {
			 *         Array of palette color slug and value pairings. WordPress default palette.
			 *
			 *         @type string $slug Value of the color (by slug).
			 *     }
			 *     @type array $data Array of theme JSON source data used to produce arrays above.
			 * }
			 */
			return (array) apply_filters( 'webmandesign/theme/hook/colors/palette', $palette );

	} // /get_palette

	/**
	 * Returns array of allowed accent color slugs.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_slugs_accent(): array {

		// Output

			/**
			 * Filters allowed accent color slugs.
			 *
			 * By default the theme accent colors use `accent-#` slugs.
			 * Check the CSS code for the number of automatic accent color styles.
			 *
			 * @since 1.0.0
			 *
			 * @param array $slugs List of accent color slugs.
			 */
			return (array) apply_filters( 'webmandesign/theme/hook/colors/accents', array() );

	} // /get_slugs_accent

	/**
	 * Flushes the transient of cached color palette.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function transient_cache_flush() {

		// Processing

			delete_transient( self::get_transient_name() );

	} // /transient_cache_flush

	/**
	 * Returns name of cached color palette transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_cache_color_palette';

	} // /get_transient_name

}
