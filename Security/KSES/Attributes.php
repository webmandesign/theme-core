<?php
/**
 * KSES: Attributes class.
 *
 * @package WebManDesign/Theme_Core/Security/KSES
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Security\KSES;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Attributes {

	/**
	 * Returns KSES tag attributes setup array.
	 *
	 * @since 1.0.0
	 *
	 * @param string $context
	 *
	 * @return array
	 */
	public static function get( string $context ): array {

		// Output

			switch ( $context ) {

				case 'a':
					return self::get_link();

				case 'form':
					return self::get_form();

				case 'svg':
					return self::get_svg();
			}

	} // /get

	/**
	 * Returns attributes for form tags.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_form(): array {

		// Output

			return array(
				'autocomplete' => true,
				'autocorrect'  => true,
				'autofocus'    => true,
				'checked'      => true,
				'cols'         => true,
				'disabled'     => true,
				'for'          => true,
				'label'        => true,
				'list'         => true,
				'max'          => true,
				'maxlength'    => true,
				'min'          => true,
				'minlength'    => true,
				'multiple'     => true,
				'name'         => true,
				'pattern'      => true,
				'placeholder'  => true,
				'readonly'     => true,
				'required'     => true,
				'rows'         => true,
				'selected'     => true,
				'size'         => true,
				'spellcheck'   => true,
				'step'         => true,
				'type'         => true,
				'value'        => true,
			);

	} // /get_form

	/**
	 * Returns attributes for link tag.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_link(): array {

		// Output

			return array(
				'href'   => true,
				'rel'    => true,
				'target' => true,
			);

	} // /get_link

	/**
	 * Returns attributes for SVG tags.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_svg(): array {

		// Output

			return array(
				'color'               => true,
				'cx'                  => true,
				'cy'                  => true,
				'd'                   => true,
				'fill'                => true,
				'fill-opacity'        => true,
				'fill-rule'           => true,
				'focusable'           => true,
				'height'              => true,
				'href'                => true,
				'mask'                => true,
				'maskContentUnits'    => true,
				'maskUnits'           => true,
				'opacity'             => true,
				'points'              => true,
				'preserveAspectRatio' => true,
				'r'                   => true,
				'refX'                => true,
				'refY'                => true,
				'rx'                  => true,
				'ry'                  => true,
				'stroke'              => true,
				'stroke-dasharray'    => true,
				'stroke-dashoffset'   => true,
				'stroke-linecap'      => true,
				'stroke-linejoin'     => true,
				'stroke-miterlimit'   => true,
				'stroke-opacity'      => true,
				'stroke-width'        => true,
				'transform'           => true,
				'viewBox'             => true,
				'viewbox'             => true,
				'width'               => true,
				'x'                   => true,
				'x1'                  => true,
				'x2'                  => true,
				'xlink:href'          => true,
				'xml:space'           => true,
				'xmlns'               => true,
				'xmlns:xlink'         => true,
				'y'                   => true,
				'y1'                  => true,
				'y2'                  => true,
			);

	} // /get_svg

}
