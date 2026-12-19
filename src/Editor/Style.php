<?php
/**
 * Editor: Style component (`add_editor_style()`).
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Style implements Component_Interface {

	/**
	 * Soft cache for stylesheet versioning check.
	 *
	 * @link https://developer.wordpress.org/reference/functions/add_editor_style/#comment-5332 (section "# Local Development + SSL")
	 *
	 * @since 1.0.0
	 * @var null|bool
	 */
	private static ?bool $versioning_allowed = null;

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

				add_action( 'init', __CLASS__ . '::register' );

				add_action( 'customize_save_after',            __CLASS__ . '::save_customized_timestamp' );
				add_action( 'save_post_' . 'wp_global_styles', __CLASS__ . '::save_customized_timestamp' );

	} // /init

	/**
	 * Improves WordPress' native `add_editor_style()` by adding stylesheet version.
	 *
	 * @since 1.0.0
	 *
	 * @param string|array $stylesheets List of stylesheet files.
	 *
	 * @return void
	 */
	public static function add( $stylesheets ) {

		// Variables

			$stylesheets = (array) $stylesheets;
			$version     = 'v' . Support::get( 'version' ) . '.' . (string) ( get_transient( self::get_transient_name() ) ?: 0 );


		// Processing

			foreach ( $stylesheets as $key => $file ) {

				$file = Support::get( 'path.css' ) . $file;

				/*
				 * Making sure we pass theme version to flush WP cache on theme update.
				 *
				 * This is switchable due to the SSL issue in local dev environment.
				 * @link https://developer.wordpress.org/reference/functions/add_editor_style/#comment-5332
				 *
				 * We also do the automatic check (see "TEST" below) for versioning, but still allowing
				 * using this optional theme core support setting to force non-versioned stylesheets
				 * (and bypassing the test) for more optimized dev environment.
				 */
				if ( (bool) Support::get( 'assets.editor_versioning' ) ) {

					$file_versioned = esc_url_raw(
						add_query_arg(
							'ver',
							$version,
							get_theme_file_uri( $file )
						)
					);

					/*
					 * TEST:
					 * Automatic check if we can use versioning.
					 * (Reducing the load by using admin area only.)
					 *
					 * Check `get_block_editor_theme_styles()` for why we do this.
					 * @link https://developer.wordpress.org/reference/functions/get_block_editor_theme_styles/
					 * @link https://developer.wordpress.org/reference/functions/add_editor_style/#comment-5332
					 *
					 * We also soft cache the result to prevent multiple calls.
					 */
					if ( is_null( self::$versioning_allowed ) && is_admin() ) {
						self::$versioning_allowed = ! is_wp_error( wp_remote_get( $file_versioned ) );
					}

					if ( self::$versioning_allowed ) {
						$file = $file_versioned;
					}
				}

				$stylesheets[ $key ] = $file;
			}

			add_editor_style( $stylesheets );

	} // /add

	/**
	 * Adds global (classic and block) editor stylesheet.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register() {

		// Processing

			self::add( 'editor.css' );

	} // /register

	/**
	 * Saves theme customization timestamp in a transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function save_customized_timestamp() {

		// Processing

			set_transient( self::get_transient_name(), esc_attr( gmdate( 'ymdHis' ) ) );

	} // /save_customized_timestamp

	/**
	 * Returns name of customized timestamp transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_customized_timestamp';

	} // /get_transient_name

}
