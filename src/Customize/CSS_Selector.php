<?php
/**
 * Customize: CSS selector class.
 *
 * @package WebManDesign/Theme_Core/Customize
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Customize;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class CSS_Selector {

	/**
	 * Returns theme CSS selectors based on scope.
	 *
	 * @since 1.0.0
	 *
	 * @param string $scope Default: 'button'.
	 *
	 * @return array
	 */
	public static function get( string $scope = 'button' ): array {

		// Variables

			$selectors = array(

				/*
				 * Button CSS selectors.
				 *
				 * @see SCSS setup files for button selectors list.
				 */
				'button' => array(

					// Default WordPress button selectors:
					'.wp-element-button',
					'.wp-block-button__link',

					// Other buttons:

						'.button',

						'.page-numbers:not(.current,.dots)',
						'.post-page-numbers:not(.current,.dots)',

						'.wp-block-file__button',

						'.wp-block-query-pagination-previous',
						'.wp-block-query-pagination-next',

						'.wp-block-comments-pagination-previous',
						'.wp-block-comments-pagination-next',

						// '.wp-block-search .wp-block-search__button',

					// `form` selector is required to prevent styling MEJS buttons, for example.
					'form :where(button,[type=button],[type=reset],[type=submit]):not([class*=wp-block-])',
				),
			);


		// Processing

			if ( ! empty( $selectors[ $scope ] ) ) {
				$selectors = (array) $selectors[ $scope ];
			} else {
				$selectors = array();
			}

			/**
			 * Filters scoped theme CSS selectors.
			 *
			 * @since 1.0.0
			 *
			 * @param array $selectors {
			 *     @type array $scope List of scoped CSS selectors.
			 * }
			 */
			$selectors = (array) apply_filters(
				'webmandesign/theme/hook/css_selector/' . str_replace( '-', '_', sanitize_key( $scope ) ),
				$selectors
			);


		// Output

			return $selectors;

	} // /get

}
