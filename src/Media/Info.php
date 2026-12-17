<?php
/**
 * Media: Info component.
 *
 * @package WebManDesign/Theme_Core/Media
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Media;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Info implements Component_Interface {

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

				add_action( 'admin_init', __CLASS__ . '::recommended_sizes' );

	} // /init

	/**
	 * Registers recommended image sizes info display.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function recommended_sizes() {

		// Processing

			add_settings_field(
				'recommended-image-sizes',
				'',
				__CLASS__ . '::recommended_sizes_content',
				'media',
				'default',
				array()
			);

			register_setting(
				'media',
				'recommended-image-sizes',
				'esc_attr'
			);

	} // /recommended_sizes

	/**
	 * Displays recommended image sizes info.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function recommended_sizes_content() {

		// Processing

			get_template_part( 'parts/admin/media', 'image-sizes' );

	} // /recommended_sizes_content

}
