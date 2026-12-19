<?php
/**
 * Customize: Styles component.
 *
 * @package WebManDesign/Theme_Core/Customize
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Customize;

use WebManDesign\Theme\{
	Component_Interface,
	Assets,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Styles implements Component_Interface {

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

				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_inline', 20 );

	} // /init

	/**
	 * Enqueues inline customized (PHP generated) styles.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_inline() {

		// Variables

			$css = self::get_css();


		// Processing

			if ( ! empty( $css ) ) {
				wp_add_inline_style(
					Assets\Styles::get_handle_inline(),
					Assets\Factory::esc_css( $css, 'customize-styles' )
				);
			}

	} // /enqueue_inline

	/**
	 * Returns PHP customized CSS (based on scope).
	 *
	 * @since 1.0.0
	 *
	 * @param string $scope CSS code scope for optional filtering.
	 *
	 * @return string
	 */
	public static function get_css( string $scope = 'global' ): string {

		// Variables

			$scope = sanitize_key( $scope );

			/**
			 * Filters scoped PHP generated CSS.
			 *
			 * Dynamic part of the hook name: value of `$scope` variable.
			 *
			 * @since 1.0.0
			 *
			 * @param string $css CSS code.
			 */
			$css = (string) apply_filters( "webmandesign/theme/customize/css/{$scope}", '' );


		// Output

			/**
			 * Filters PHP generated CSS.
			 *
			 * @since 1.0.0
			 *
			 * @param string $css   CSS code.
			 * @param string $scope CSS code scope for optional filtering.
			 */
			return (string) apply_filters( 'webmandesign/theme/hook/customize/css', $css, $scope );

	} // /get_css

}
