<?php
/**
 * Demo value component.
 *
 * @package WebManDesign/Theme_Core/Demo
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Demo;

use WebManDesign\Theme\{
	Component_Interface,
	Customize\Colors,
	Support,
	Tool\Color,
	Tool\Get,
	Update\Upgrade,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Value implements Component_Interface {

	/**
	 * Helper: soft cache for `get()` method.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	private static array $value = array(
		'_colors' => null,
		'_layout' => null,
	);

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

				add_action( 'after_setup_theme', __CLASS__ . '::set_variables', 20 );

				add_action( 'customize_save_after',            __CLASS__ . '::transient_cache_flush' );
				add_action( 'save_post_' . 'wp_global_styles', __CLASS__ . '::transient_cache_flush' );
				add_action( 'switch_theme',                    __CLASS__ . '::transient_cache_flush' );
				add_action( Upgrade::get_hook_name(),          __CLASS__ . '::transient_cache_flush' );

	} // /init

	/**
	 * Returns value of theme option (based on condition).
	 *
	 * @since 1.0.0
	 *
	 * @param string $option
	 * @param string $condition
	 * @param string $value_true
	 * @param string $value_false
	 *
	 * @return null|int|string
	 */
	public static function get(
		string $option,
		string $condition   = '',
		string $value_true  = '',
		string $value_false = ''
	): null|int|string {

		// Variables

			if ( in_array( self::$value['_colors'], array( null, false ), strict: true ) ) {

				self::$value['_colors'] = (array) Colors::get_palette( 'theme' ) ?? array();
				self::$value['_layout'] = (array) Get::option( 'settings.layout' );

				// If transient is not altered with a filter hook, we can cache the data.
				if ( ! has_filter( 'pre_transient_' . self::get_transient_name() ) ) {
					set_transient(
						self::get_transient_name(),
						array(
							'_colors' => (array) self::$value['_colors'],
							'_layout' => (array) self::$value['_layout'],
						)
					);
				}
			}


		// Requirements check

			// Return cached value if we have one.
			if ( ! empty( $condition ) ) {

				$opt_con     = $option . '.' . $condition;
				$opt_con_val = $opt_con . '.' . $value_true . '.' . $value_false;

				if ( isset( self::$value['_cache'][ $opt_con_val ] ) ) {
					return self::$value['_cache'][ $opt_con_val ];
				} elseif ( isset( self::$value['_cache'][ $opt_con ] ) ) {
					return ( (bool) self::$value['_cache'][ $opt_con ] ) ? ( $value_true ) : ( $value_false );
				}
			} else {

				if ( isset( self::$value['_cache'][ $option ] ) ) {
					return self::$value['_cache'][ $option ];
				}
			}


		// Processing

			// Get the option value.
			$output = match ( true ) {
				default => null,

				// Colors.
				str_starts_with( $option, 'c/' ) => self::$value['_colors'][ substr( $option, 2 ) ] ?? '',

				// Layout.
				( 'l/contentSize' === $option ) => absint( self::$value['_layout']['contentSize'] ?? 0 ),
				( 'l/wideSize'    === $option ) => absint( self::$value['_layout']['wideSize']    ?? 0 ),
			};

			// Process the option value.
			if ( ! empty( $condition ) ) {

				$evaluation = match ( $condition ) {
					default => true,

					// Color darkness check (for contrast related output values).
					'is_dark'  => Color::is_dark(  (string) $output ),
					'is_light' => Color::is_light( (string) $output ),
				};

				$output = ( (bool) $evaluation ) ? ( $value_true ) : ( $value_false );
			}

			// Prepare the output.
			if ( ! is_int( $output ) ) {
				$output = (string) $output;
			}

			// Cache the output.
			if ( ! empty( $condition ) ) {
				self::$value['_cache'][ $opt_con ]     = $evaluation;
				self::$value['_cache'][ $opt_con_val ] = $output;
			} else {
				self::$value['_cache'][ $option ] = $output;
			}


		// Output

			return $output;

	} // /get

	/**
	 * Sets the class helper variables.
	 *
	 * Hooking this onto `after_setup_theme` allows modifications.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function set_variables() {

		// Variables

			// Get (transient) cached data.
			$demo_values = get_transient( self::get_transient_name() );


		// Processing

			self::$value['_colors'] = $demo_values['_colors'] ?? false;
			self::$value['_layout'] = $demo_values['_layout'] ?? false;

	} // /set_variables

	/**
	 * Flushes the transient of cached demo values.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function transient_cache_flush() {

		// Processing

			delete_transient( self::get_transient_name() );

	} // /transient_cache_flush

	/**
	 * Returns name of cached demo values transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_cache_demo_values';

	} // /get_transient_name

}
