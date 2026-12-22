<?php
/**
 * Demo text class.
 *
 * @package WebManDesign/Theme_Core/Demo
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Demo;

use WebManDesign\Theme\Security\Component as Security;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Text {

	/**
	 * Returns specific demo text.
	 *
	 * @since 1.0.0
	 *
	 * @param string $scope
	 *
	 * @return string
	 */
	public static function get( string $scope ): string {

		// Variables

			$output = '---';
			$scope  = explode( '/', $scope );

			/**
			 * Filters array of demo texts used in block patterns and starter content.
			 *
			 * @since 1.0.0
			 *
			 * @param array $texts Array of key and text pairings.
			 */
			$texts = (array) apply_filters( 'webmandesign/theme/hook/demo/texts', array(
				's'  => 'Quam primis hendrerit',
				'm'  => 'Dolor convallis odio at vivamus',
				'l'  => 'Lorem natoque risus sapien lobortis tristique',
			) );


		// Processing

			foreach ( $scope as $category ) {

				if ( isset( $texts[ $category ] ) ) {
					$texts = $texts[ $category ];

				} elseif (
					str_starts_with( $category, 'icon' )
					&& isset( $texts['icon'] )
				) {

					// Removes `icon.`, where `.` can be any character followed with a number.
					$size  = substr( $category, 5 );
					$texts = str_replace(
						'width="100" height="100"',
						'width="' . absint( $size ) . '" height="' . absint( $size ) . '"',
						$texts['icon']
					);
				}
			}

			if ( is_array( $texts ) ) {
				$texts = $texts[ array_rand( $texts ) ];
			}

			if ( is_string( $texts ) ) {
				$output = $texts;
			}


		// Output

			return $output;

	} // /get

	/**
	 * Echos (or returns) demo content text(s).
	 *
	 * @since 1.0.0
	 *
	 * @param int|string|array $args {
	 *     Multiple possible value types:
	 *     - (int) 5                   => Displays the specified number of sentences.
	 *     - (string) '30'             => Displays string of max number of characters.
	 *                                    (The number in string sets the string length.)
	 *     - (string) 'people/name'    => Displays specific text.
	 *     - (string) 'get=5&suffix=?' => Such string will be parsed into an array or args.
	 *     - (array)                   => Displays any of the above and sets additional args.
	 *
	 *     @type int|string|array $get     (int) and (string) value set the display as above.
	 *                                     (array) value displays specified set of texts.
	 *     @type string           $suffix  Optional string suffix. (Such as `?!.`.)
	 *     @type string           $context Optional context for filtering.
	 *     @type bool             $echo    Whether to echo or return the output.
	 * }
	 *
	 * @return void
	 */
	public static function render( int|string|array $args ) {

		// Variables

			if (
				! is_array( $args )
				&& ! str_contains( (string) $args, '=' )
			) {
				$args = array( 'get' => $args );
			}

			$args = wp_parse_args( $args, array(
				'get'     => null,
				'suffix'  => '',
				'context' => '',
				'echo'    => true,
			) );

			$output = array();
			$kses   = ( is_string( $args['get'] ) && str_starts_with( $args['get'], 'form' ) ) ? ( 'form' ) : ( 'inline' );
			$kses   = Security::KSES( $kses );


		// Processing

			if ( is_array( $args['get'] ) ) {
			// $args['get'] = [ 'l', 's', 'people/name' ]

				// Get all texts defined with multiple scopes in an array.
				foreach ( $args['get'] as $text ) {
					$output[] = self::get( $text ) . (string) $args['suffix'];
				}

			} elseif ( intval( $args['get'] ) ) {
			// $args['get'] = 5 -> 5 sentences from sequence
			// $args['get'] = '32' -> max 32 characters long string from sequence

				$sequence = array(
					's','l','m','l','m',
					's','l','m','l','m',
					's','l','m','l','m',
					's','l','m','l','m',
				);

				if (
					is_string( $args['get'] )
					&& empty( $args['suffix'] )
				) {
					$args['suffix'] = '.';
				}

				// Get specific number of various length sentences.
				$sentences = array_slice(
					$sequence,
					0,
					min( absint( $args['get'] ), count( $sequence ) )
				);
				foreach ( $sentences as $text ) {
					$output[] = self::get( $text ) . (string) $args['suffix'];
				}

				// Get specific number of characters, but don't cut words.
				if ( is_string( $args['get'] ) ) {
					$string = implode( ' ', $output );
					$output = array(
						substr(
							$string,
							0,
							strpos( wordwrap( $string, absint( $args['get'] ) - 1, PHP_EOL ), PHP_EOL )
						)
						. '…'
					);
				}

			} elseif ( is_string( $args['get'] ) ) {
			// $args['get'] = 'people/name'

				// Get direct text defined with string scope.
				$output = array( self::get( $args['get'] ) . (string) $args['suffix'] );
			}

			if (
				is_string( $args['context'] )
				&& ! empty( $args['context'] )
			) {
				$context = '/' . (string) $args['context'];
			} else {
				$context = '';
			}

			/**
			 * Filters array of demo text by context.
			 *
			 * @since 1.0.0
			 *
			 * @param array $output
			 * @param array $args
			 */
			$output = (array) apply_filters( 'webmandesign/theme/hook/demo/text' . $context, $output, $args );


		// Output

			if ( $args['echo'] ) {
				echo wp_kses( trim( implode( ' ', $output ) ), $kses );
			} else {
				return wp_kses( trim( implode( ' ', $output ) ), $kses );
			}

	} // /render

}
