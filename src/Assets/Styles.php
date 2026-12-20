<?php
/**
 * Assets: Theme styles component.
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets;

use WebManDesign\Theme\{
	Component_Interface,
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

				add_action( 'wp_enqueue_scripts', __CLASS__ . '::register_inline', 0 );
				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_inline', 99 );

				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_global' );
				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_child_theme', 99 );

			// Filters

				add_filter( 'webmandesign/theme/hook/esc/css', 'wp_strip_all_tags' );

	} // /init

	/**
	 * Returns inline style handle.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_handle_inline(): string {

		// Output

			return Support::get( 'theme-slug' );

	} // /get_handle_inline

	/**
	 * Registers placeholder for adding inline styles.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register_inline() {

		// Processing

			wp_register_style( self::get_handle_inline(), '' );

	} // /register_inline

	/**
	 * Enqueues placeholder for adding inline styles.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_inline() {

		// Processing

			wp_enqueue_style( self::get_handle_inline() );

	} // /enqueue_inline

	/**
	 * Enqueues global theme stylesheet.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_global() {

		// Processing

			Factory::style_enqueue( array(
				'path' => Support::get( 'assets.css.global' ),
			) );

	} // /enqueue_global

	/**
	 * Enqueues child theme `style.css` file.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_child_theme() {

		// Processing

			if (
				is_child_theme()
				&& get_theme_support( 'child-theme-stylesheet' )
			) {

				$handle = Factory\Args::get_handle( 'child-theme' );

				wp_enqueue_style(
					$handle,
					get_stylesheet_uri(),
					array(),
					filemtime( get_theme_file_path( 'style.css' ) )
				);

				// Register the path so WordPress can inline the stylesheet when it's small.
				wp_style_add_data(
					$handle,
					'path',
					get_theme_file_path( 'style.css' )
				);
			}

	} // /enqueue_child_theme

}
