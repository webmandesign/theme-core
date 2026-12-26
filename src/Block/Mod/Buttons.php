<?php
/**
 * Block: Button mods component.
 *
 * @package WebManDesign/Theme_Core/Block/Mod
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Mod;

use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory\Args,
	Customize\CSS_Selector,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Buttons implements Component_Interface {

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

				add_filter( 'webmandesign/theme/hook/asset/args', __CLASS__ . '::script_args' );

				add_filter( 'block_type_metadata_settings', __CLASS__ . '::block_settings', 10, 2 );

				add_filter( 'wp_theme_json_get_style_nodes', __CLASS__ . '::get_nodes_button' );

	} // /init

	/**
	 * Modifies editor script arguments.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args
	 *
	 * @return array
	 */
	public static function script_args( array $args ): array {

		// Requirements check

			$handle = Args::get_handle( 'block-mods' );

			if (
				empty( $args['handle'] )
				|| $handle !== $args['handle']
			) {
				return $args;
			}


		// Variables

			$var = Support::get( 'themeSlug' ) . 'ModsButtonSelectors';


		// Processing

			// The `$args['inline']` item key is set to prevent duplication.
			$args['inline'][ $var ] = array(
				'position' => 'before',
				'data'     =>
					'const ' . $var . ' = "'
					. addslashes( implode( ',', (array) CSS_Selector::get( 'button' ) ) )
					. '";',
			);


		// Output

			return $args;

	} // /script_args

	/**
	 * Modifies block settings.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings Array of determined settings for registering a block type.
	 * @param array $metadata Metadata provided for registering a block type.
	 *
	 * @return array
	 */
	public static function block_settings( array $settings, array $metadata ): array {

		// Processing

			if ( 'core/button' === $metadata['name'] ) {

				/*
				 * IMPORTANT:
				 * No need to set this up in JS, it works when set just here.
				 *
				 * We can actually replace the default value as we already
				 * have the (simplified) selector among our button selectors:
				 * - default = '.wp-block-button .wp-block-button__link',
				 * - ours    = '.wp-block-button__link'.
				 *
				 * @link https://github.com/WordPress/gutenberg/blob/trunk/packages/block-library/src/button/block.json
				 */
				if ( isset( $settings['selectors']['root'] ) ) {
					$settings['selectors']['root'] = addslashes( implode( ',', (array) CSS_Selector::get( 'button' ) ) );
				}
			}


		// Output

			return $settings;

	} // /block_settings

	/**
	 * Modifies WordPress global styles Button selectors.
	 *
	 * @since 1.0.0
	 *
	 * @param array $nodes
	 *
	 * @return array
	 */
	public static function get_nodes_button( array $nodes ): array {

		// Variables

			$buttons = (array) CSS_Selector::get( 'button' );
			$states  = array(
				'',
				':active',
				':focus',
				':focus-visible',
				':hover',
			);


		// Processing

			foreach ( $states as $state ) {

				$search_key = array_search(
					// Default button node(s) we are searching for.
					array(
						'path'     => explode( '.', 'styles.elements.button' ),
						'selector' => implode( ', ', array(
							'.wp-element-button' . $state,
							'.wp-block-button__link' . $state,
						) ),
					),
					$nodes
				);

				if ( false !== $search_key ) {

					/*
					 * WordPress appends pseudo-class to each selector in the list.
					 * We optimize the code by using `:where()` wrapper.
					 */
					// $selector = implode( ',', array_map( fn( $selector ) => $selector . $state, $buttons ) ); // WP default way.
					$selector = ':where(' . implode( ',', $buttons ) . ')' . $state;

					/*
					 * We can actually replace the default value as we already
					 * have the selector among our button selectors:
					 * - default = '.wp-element-button, .wp-block-button__link'.
					 *
					 * @link https://developer.wordpress.org/reference/hooks/wp_theme_json_get_style_nodes/
					 * @link https://developer.wordpress.org/reference/classes/wp_theme_json/get_style_nodes/
					 * @link https://github.com/WordPress/wordpress-develop/blob/trunk/src/wp-includes/class-wp-theme-json.php -> const ELEMENTS
					 */
					$nodes[ $search_key ]['selector'] = addslashes( $selector );
				}
			}


		// Output

			return $nodes;

	} // /get_nodes_button

}
