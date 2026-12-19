<?php
/**
 * Assets: Factory style class.
 *
 * @package WebManDesign/Theme_Core/Assets/Factory
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets\Factory;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Style {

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

				// Register the style if it's not registered yet.
				if ( ! in_array( $args['handle'], self::$handles, strict: true ) ) {
					self::register( $args ); // Meta already set during registration.
				}

				wp_enqueue_style( $args['handle'] );

			} else {

				wp_enqueue_style(
					$args['handle'],
					$args['src'],
					$args['deps'],
					$args['ver'],
					$args['media']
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
				|| wp_style_is( $args['handle'], 'registered' )
			) {
				return;
			}


		// Variables

			self::$handles[] = $args['handle'];

			$args = Args::set( $args );


		// Processing

			wp_register_style(
				$args['handle'],
				$args['src'],
				$args['deps'],
				$args['ver'],
				$args['media']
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
				wp_style_add_data( $args['handle'], $key, $value );
			}

			foreach ( (array) $args['inline'] as $context => $data ) {
				$context = ( is_string( $context ) ) ? ( $context ) : ( '' );
				wp_add_inline_style(
					$args['handle'],
					self::esc_css( (string) $data, $context )
				);
			}

	} // /set_meta

}
