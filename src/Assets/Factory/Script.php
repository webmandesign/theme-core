<?php
/**
 * Assets: Factory script class.
 *
 * @package WebManDesign/Theme_Core/Assets/Factory
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets\Factory;

use WebManDesign\Theme\Support;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Script {

	/**
	 * Array of handles registered by the theme.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	private static array $handles = array();

	/**
	 * Enqueues the asset.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function enqueue( array $args = array() ) {

		// Variables

			$args = Args::set( $args );


		// Requirements check

			if ( empty( $args['handle'] ) ) {
				return;
			}


		// Processing

			if ( $args['register'] ) {

				// Register the script if it's not registered yet.
				if ( ! in_array( $args['handle'], self::$handles, strict: true ) ) {
					self::register( $args ); // Meta already set during registration.
				}

				wp_enqueue_script( $args['handle'] );

			} else {

				wp_enqueue_script(
					$args['handle'],
					$args['src'],
					$args['deps'],
					$args['ver'],
					$args['in_footer']
				);

				self::set_meta( $args );
			}

	} // /enqueue

	/**
	 * Registers the asset.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function register( array $args = array() ) {

		// Requirements check

			if (
				empty( $args['handle'] )
				|| wp_script_is( $args['handle'], 'registered' )
			) {
				return;
			}


		// Variables

			self::$handles[] = $args['handle'];

			$args = Args::set( $args );


		// Processing

			wp_register_script(
				$args['handle'],
				$args['src'],
				$args['deps'],
				$args['ver'],
				$args['in_footer']
			);

			self::set_meta( $args );

	} // /register

	/**
	 * Sets asset meta.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array documented at `WebManDesign\Theme\Assets\Factory\Args::set()` method DocBlock.
	 *
	 * @return void
	 */
	public static function set_meta( array $args = array() ) {

		// Processing

			foreach ( (array) $args['add_data'] as $key => $value ) {
				wp_script_add_data( $args['handle'], $key, $value );
			}

			foreach ( (array) $args['inline'] as $data ) {

				$inline_args = array(
					'data'     => $data['data'] ?? $data,
					'position' => $data['position'] ?? 'after',
				);

				wp_add_inline_script(
					$args['handle'],
					(string) $inline_args['data'],
					(string) $inline_args['position']
				);
			}

			foreach ( (array) $args['localize'] as $object_name => $l10n ) {
				wp_localize_script( $args['handle'], $object_name, $l10n );
			}

			/*
			 * @link https://developer.wordpress.org/reference/functions/wp_set_script_translations/
			 * @link https://make.wordpress.org/core/2018/11/09/new-javascript-i18n-support-in-wordpress/
			 * @link https://developer.wordpress.org/block-editor/how-to-guides/internationalization/#create-translation-file
			 * @link https://developer.wordpress.org/cli/commands/i18n/make-json/
			 * @link https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
			 */
			if ( in_array( 'wp-i18n', (array) $args['deps'] ) ) {
				wp_set_script_translations(
					$args['handle'],
					Support::get( 'theme-slug' ),
					get_template_directory() . '/languages'
				);
			}

	} // /set_meta

}
