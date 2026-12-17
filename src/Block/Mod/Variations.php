<?php
/**
 * Block: Variations component.
 *
 * @package WebManDesign/Theme_Core/Block/Mod
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Mod;

use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Variations implements Component_Interface {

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

				add_action( 'enqueue_block_editor_assets', __CLASS__ . '::scripts' );

	} // /init

	/**
	 * Enqueues editor scripts for registering block variations.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function scripts() {

		// Processing

			Factory::script_enqueue( array(
				'path' => Support::get( 'assets.js.block-variations' ),
				'deps' => array(
					'wp-blocks',
					'wp-dom-ready',
					'wp-i18n',
				),
			) );

	} // /scripts

}
