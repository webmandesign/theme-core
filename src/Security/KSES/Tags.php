<?php
/**
 * KSES: Tags class.
 *
 * @package WebManDesign/Theme_Core/Security/KSES
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Security\KSES;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Tags {

	/**
	 * Returns block tags KSES setup array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_block(): array {

		// Output

			return array(

				'div' => array(),
				'h1'  => array(),
				'h2'  => array(),
				'h3'  => array(),
				'h4'  => array(),
				'h5'  => array(),
				'h6'  => array(),
				'li'  => array(),
				'ol'  => array(),
				'p'   => array(),
				'ul'  => array(),
			);

	} // /get_block

	/**
	 * Returns form tags KSES setup array.
	 *
	 * @since 1.0.0
	 *
	 * @param string $output
	 *
	 * @return array
	 */
	public static function get_form( string $output = 'form' ): array {

		// Variables

			$atts = Attributes::get( 'form' );
			$form = array(

				'form' => array(
					'accept'         => true,
					'accept-charset' => true,
					'action'         => true,
					'enctype'        => true,
					'method'         => true,
					'name'           => true,
					'target'         => true,
				),

				'button'   => $atts,
				'datalist' => array(),
				'input'    => $atts,
				'label'    => $atts,
				'optgroup' => $atts,
				'option'   => $atts,
				'select'   => $atts,
				'textarea' => $atts,
			);


		// Output

			if ( 'all' === $output ) {
				return array_merge(
					$form,
					self::get_inline(),
					self::get_block(),
					self::get_table()
				);
			} else {
				return $form;
			}

	} // /get_form

	/**
	 * Returns inline tags KSES setup array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_inline(): array {

		// Output

			return array(

				'a'      => Attributes::get( 'a' ),
				'abbr'   => array(),
				'b'      => array(),
				'br'     => array(),
				'code'   => array(),
				'del'    => array( 'datetime' => true, ),
				'dfn'    => array(),
				'em'     => array(),
				'i'      => array(),
				'mark'   => array(),
				'q'      => array( 'cite' => true, ),
				'small'  => array(),
				'span'   => array(),
				'strike' => array(),
				'strong' => array(),
				'u'      => array(),

				'img' => array(
					'alt'    => true,
					'height' => true,
					'src'    => true,
					'width'  => true,
				),

				'figure'     => array(),
				'figcaption' => array(),
			);

	} // /get_inline

	/**
	 * Returns SVG tags KSES setup array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_svg(): array {

		// Variables

			$atts = Attributes::get( 'svg' );


		// Output

			return array(

				'svg'      => $atts,

				'circle'   => $atts,
				'defs'     => array(),
				'ellipse'  => $atts,
				'g'        => $atts,
				'line'     => $atts,
				'mask'     => $atts,
				'path'     => $atts,
				'polygon'  => $atts,
				'polyline' => $atts,
				'rect'     => $atts,
				'symbol'   => $atts,
				'title'    => array(),
				'use'      => $atts,
			);

	} // /get_svg

	/**
	 * Returns table tags KSES setup array.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_table(): array {

		// Output

			return array(

				'caption'  => array(),
				'col'      => array(),
				'colgroup' => array(),
				'table'    => array(),
				'tbody'    => array(),
				'tfoot'    => array(),
				'thead'    => array(),

				'tr' => array(),
				'th' => array( 'colspan' => true, ),
				'td' => array( 'colspan' => true, ),
			);

	} // /get_table

}
