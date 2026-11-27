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
			foreach ( self::get_replaces() as $texts => $icon ) {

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

					$content = str_replace(
						$match[0],
						wp_get_icon( $match[1] ),
						$content
					);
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
	 * @return string
	 */
	public static function get_replaces(): array {

		// Output

			/**
			 * Filters list of text to SVG icon replacements.
			 *
			 * @since 1.0.0
			 *
			 * @param array $replace Text string (key, can contain multiple string values separated with `|`)
			 *                       and SVG arrow (value) pairs used in string replace. Actual SVG code can
			 *                       be replaced with `{i:icon-name}` to display `wp_get_icon()` icon.
			 */
			return (array) apply_filters( 'webmandesign/theme/icon/replaces', array(

				/*
				 * Using bold Phosphor arrow icons.
				 * @link https://icon-sets.iconify.design/ph/?icon-filter=arrow&suffixes=Bold
				 */

				// '←|&larr;' => '{i:arrow-left}',
				'←|&larr;' => 'icon-arrow-left',
				// '→|&rarr;' => '{i:arrow-right}',
				'→|&rarr;' => 'icon-arrow-right',
				// '↑|&uarr;' => '{i:arrow-up}',
				'↑|&uarr;' => 'icon-arrow-up',
				// '↓|&darr;' => '{i:arrow-down}',
				'↓|&darr;' => 'icon-arrow-down',

				// '↖|&#8598;' => '{i:arrow-up-left}',
				'↖|&#8598;' => 'icon-arrow-up-left',
				// '↗|&#8599;' => '{i:arrow-up-right}',
				'↗|&#8599;' => 'icon-arrow-up-right',
				// '↘|&#8600;' => '{i:arrow-down-right}',
				'↘|&#8600;' => 'icon-arrow-down-right',
				// '↙|&#8601;' => '{i:arrow-down-left}',
				'↙|&#8601;' => 'icon-arrow-down-left',

				// '«|&laquo;' => '{i:previous}',
				'«|&laquo;' => 'icon-previous',
				// '»|&raquo;' => '{i:next}',
				'»|&raquo;' => 'icon-next',

				// '{i:>}|{I:>}' => '{i:chevron-right}',
				'{i:>}|{I:>}' => 'icon-chevron-right',
				// '{i:<}|{I:<}' => '{i:chevron-left}',
				'{i:<}|{I:<}' => 'icon-chevron-left',
			) );

	} // /get_replaces

}
