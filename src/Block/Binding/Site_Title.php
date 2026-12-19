<?php
/**
 * Block bindings: Site title component.
 *
 * Binding site title source as WordPress does not support
 * `fitText` on Site Title block yet (as of version 7.1).
 * Props Metis theme by Automattic.
 * @link https://github.com/WordPress/metis/blob/trunk/functions.php
 *
 * @package WebManDesign/Theme_Core/Block/Binding
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Binding;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Site_Title implements Component_Interface {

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

				add_action( 'init', __CLASS__ . '::register_source' );

				add_action( 'enqueue_block_editor_assets', __CLASS__ . '::editor_script' );

	} // /init

	/**
	 * Returns prefixed binding source name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_source_name(): string {

		// Processing

			return Support::get( 'theme-slug' ) . '/site-title';

	} // /get_source_name

	/**
	 * Registers site title binding source.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register_source() {

		// Processing

			register_block_bindings_source(
				self::get_source_name(),
				array(
					'label'              => _x( 'Site Title', 'Block binding source label.', 'webmandesign-theme-textdomain' ),
					'get_value_callback' => fn() => esc_html( get_bloginfo( 'name' ) ),
				)
			);

	} // /register_source

	/**
	 * Enqueues editor script.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function editor_script() {

		// Processing

			wp_add_inline_script(
				'wp-blocks',
				"wp.blocks.registerBlockBindingsSource && wp.blocks.registerBlockBindingsSource({"
				. "name:'" . self::get_source_name() . "',"
				. "getValues:function(o){"
					. "var b=o.select('core').getEntityRecord('root','__unstableBase');"
					. "return {content:(b&&b.name)||''};"
				. "}"
				. "});"
			);

	} // /editor_script

}
