<?php
/**
 * Icon class.
 *
 * Contains methods
 * - to replace text string (arrows) with SVG icon.
 *
 * @package WebManDesign/Theme_Core/Tool
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Tool;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Icon {

	/**
	 * Replaces text string (arrows, chevrons) with actual SVG icon.
	 *
	 * @since 1.0.0
	 *
	 * @param string $content
	 *
	 * @return string
	 */
	public static function replace( string $content ): string {

		// Processing

			// Replace text string for the SVG code or `{i:name}` icon pattern.
			foreach ( self::get_substitutes() as $texts => $icon ) {

				$texts       = explode( '|', $texts );
				$can_process = false;

				foreach ( $texts as $string ) {
					if ( str_contains( $content, $string ) ) {
						$can_process = true;
						break;
					}
				}

				if ( $can_process ) {
					if ( ! str_starts_with( $icon, '<svg ' ) ) {
						$icon = Get::SVG( $icon );
					}

					$content = str_replace( $texts, $icon, $content );
				}
			}

			// Replace `{i:name}` icon pattern for the actual SVG icon.
			if ( false !== stripos( $content, '{i:' ) ) {

				preg_match_all(
					'/{i\\:(.*?)}/mi',
					$content,
					$matches,
					PREG_SET_ORDER
				);

				foreach ( $matches as $match ) {

					if ( false === stripos( $match[1], '/' ) ) {
						$match[1] = 'core/' . strtolower( $match[1] );
					}

					$content = str_replace( $match[0], wp_get_icon( $match[1] ), $content );
				}
			}

			// Modify SVG icon code.
			$content = str_replace(
				'<svg ',
				'<svg '
				. 'aria-hidden="true" '
				. 'class="svg-icon--inline" '
				. 'width="1em" '
				. 'height="1em" ',
				$content
			);


		// Output

			return $content;

	} // /replace

	/**
	 * Returns array of text and SVG icon replace pairs.
	 *
	 * @since 1.0.0
	 *
	 * @param string $content
	 *
	 * @return array
	 */
	public static function get_substitutes(): array {

		// Output

			/**
			 * Filters list of text to SVG icon replacements.
			 *
			 * @since 1.0.0
			 *
			 * @param array $replace Array of string to replace and replacement string pairings.
			 *                       String to replace (key) can contain multiple values separated with `|`.
			 *                       Replacement string can contain actual SVG code or `{i:icon-name}` to
			 *                       display a `wp_get_icon()` icon.
			 */
			return (array) apply_filters( 'webmandesign/theme/hook/icon/substitutes', array(

				// '←|&larr;' => '{i:arrow-left}',
				'←|&larr;' => 'phosphor-arrow-left',
				// '→|&rarr;' => '{i:arrow-right}',
				'→|&rarr;' => 'phosphor-arrow-right',
				// '↑|&uarr;' => '{i:arrow-up}',
				'↑|&uarr;' => 'phosphor-arrow-up',
				// '↓|&darr;' => '{i:arrow-down}',
				'↓|&darr;' => 'phosphor-arrow-down',

				// '↖|&#8598;' => '{i:arrow-up-left}',
				'↖|&#8598;' => 'phosphor-arrow-up-left',
				// '↗|&#8599;' => '{i:arrow-up-right}',
				'↗|&#8599;' => 'phosphor-arrow-up-right',
				// '↘|&#8600;' => '{i:arrow-down-right}',
				'↘|&#8600;' => 'phosphor-arrow-down-right',
				// '↙|&#8601;' => '{i:arrow-down-left}',
				'↙|&#8601;' => 'phosphor-arrow-down-left',

				// '«|&laquo;' => '{i:previous}',
				'«|&laquo;' => 'phosphor-caret-double-left',
				// '»|&raquo;' => '{i:next}',
				'»|&raquo;' => 'phosphor-caret-double-right',

				// '{i:>}|{i:&gt;}|{I:>}|{I:&gt;}' => '{i:chevron-right}',
				'{i:>}|{i:&gt;}|{I:>}|{I:&gt;}' => 'phosphor-caret-right',
				// '{i:<}|{i:&lt;}|{I:<}|{I:&lt;}' => '{i:chevron-left}',
				'{i:<}|{i:&lt;}|{I:<}|{I:&lt;}' => 'phosphor-caret-left',
			) );

	} // /get_substitutes

}
