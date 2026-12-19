<?php
/**
 * Accessibility: Logo component.
 *
 * @package WebManDesign/Theme_Core/Accessibility
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\A11y;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Logo implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Filters

				add_filter( 'get_custom_logo_image_attributes', __CLASS__ . '::alt_attribute', 10, 2 );

	} // /init

	/**
	 * Enables logo image alt attribute on homepage.
	 *
	 * @link https://developer.wordpress.org/reference/hooks/get_custom_logo_image_attributes/
	 *
	 * @since 1.0.0
	 *
	 * @param array $custom_logo_attr Custom logo image attributes.
	 * @param int   $custom_logo_id   Custom logo attachment ID.
	 *
	 * @return array
	 */
	public static function alt_attribute( array $custom_logo_attr, int $custom_logo_id ): array {

		// Requirements check

			if (
				! is_front_page()
				|| is_paged()
			) {
				return $custom_logo_attr;
			}


		// Processing

			if (
				(bool) get_theme_support( 'custom-logo', 'unlink-homepage-logo' )
				&& empty( $custom_logo_attr['alt'] )
			) {
				$custom_logo_attr['alt'] = get_post_meta( $custom_logo_id, '_wp_attachment_image_alt', true );
			}


		// Output

			return $custom_logo_attr;

	} // /alt_attribute

}
