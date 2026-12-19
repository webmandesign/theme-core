<?php
/**
 * Block: Block Styles component.
 *
 * @package WebManDesign/Theme_Core/Block/Style
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Style;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

abstract class Abstract_Component implements Component_Interface {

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

				add_action( 'init', static::class . '::register' );

	} // /init

	/**
	 * Registers block styles.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register() {

		// Variables

			/**
			 * Filters Block Styles setup array.
			 *
			 * @example
			 *     array(
			 *         'css-class' => array(
			 *             'label'  => __( 'Block style label' ),
			 *             'blocks' => array( 'core/block-name', 'core/another-block-name' ) OR 'core/block-name',
			 *         ),
			 *     )
			 *
			 * @since 1.0.0
			 *
			 * @param array $styles {
			 *     Array of block style name and properties pairings.
			 *
			 *     @type array $name {
			 *         Block style properties. See `register_block_style()`.
			 *
			 *         @type string|string[] $blocks Additional custom property to set affected blocks.
			 *     }
			 * }
			 */
			$styles = (array) apply_filters( 'webmandesign/theme/hook/block_styles', static::set_styles() );


		// Processing

			foreach ( $styles as $name => $args ) {

				if ( empty( $args['blocks'] ) ) {
					continue;
				}

				$args['name'] = sanitize_html_class( $name );

				register_block_style( $args['blocks'], $args );
			}

	} // /register

	/**
	 * Sets Block Styles setup array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	abstract public static function set_styles(): array;

}
