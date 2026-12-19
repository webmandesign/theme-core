<?php
/**
 * Accessibility: Skip links component.
 *
 * @package WebManDesign/Theme_Core/Accessibility
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\A11y;

use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Link implements Component_Interface {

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

				add_action( 'wp_body_open', __CLASS__ . '::the_top_of_page_anchor', -999 );

				// 1. Remove WordPress default skip links. (Both of these are requires as of WP7.1!)
				remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
				remove_action( 'wp_footer', 'the_block_template_skip_link' );
				// 2. Then introduce custom ones.
				add_action( 'wp_body_open', __CLASS__ . '::skip_links_menu', -10 );

	} // /init

	/**
	 * Echos top of the page anchor.
	 *
	 * Should be the first element on the page, before the skip links.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function the_top_of_page_anchor() {

		// Output

			echo '<a name="top"></a>' . PHP_EOL.PHP_EOL;

	} // /the_top_of_page_anchor

	/**
	 * Returns skip link HTML tag.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args {
	 *     @type string $id      Link href, HTML ID to link to. Will be prefixed with `#`.
	 *     @type string $label   Link label/name/text.
	 *     @type string $class   Optional. Link CSS class.
	 *     @type string $html    Optional. `%s` in the string will be replaced by the link HTML.
	 *     @type string $id_attr Optional. Link HTML ID attribute.
	 * }
	 *
	 * @return string
	 */
	public static function get_skip( array $args ): string {

		// Pre

			/**
			 * Filters skip link HTML tag premature output.
			 *
			 * Returning a non-false value short-circuits the output,
			 * returning the passed value instead.
			 *
			 * @since 1.0.0
			 *
			 * @param bool|string $pre  Default: false. If not false, method returns this value.
			 * @param array       $args Array of skip link args, described above in the method DocBlock.
			 */
			$pre = apply_filters( 'pre/webmandesign/theme/hook/a11y/link/get_skip', false, $args );

			if ( false !== $pre ) {
				return (string) $pre;
			}


		// Variables

			$args = array_map(
				fn( $value ) => (string) $value,
				wp_parse_args( $args, array(
					'id'      => 'content',
					'label'   => '',
					'class'   => '',
					'html'    => '%s',
					'id_attr' => '',
				) )
			);


		// Processing

			if ( empty( $args['label'] ) ) {
				$args['label'] = __( 'Skip to main content', 'webmandesign-theme-textdomain' );
			}

			if ( ! empty( $args['id_attr'] ) ) {
				$args['id_attr'] = ' id="' . esc_attr( trim( $args['id_attr'] ) ) . '"';
			}


		// Output

			return sprintf(
				$args['html'],
				'<a'
				. ' href="#' . esc_attr( trim( $args['id'] ) ) . '"'
				. ' class="' . esc_attr( trim( 'skip-link screen-reader-text ' . $args['class'] ) ) . '"'
				. $args['id_attr']
				. '>'
				. esc_html( $args['label'] )
				. '</a>'
			);

	} // /get_skip

	/**
	 * Echos skip link HTML tag.
	 *
	 * @since 1.0.0
	 *
	 * @param array $args Array of skip link args, described in `self::get_skip()` DocBlock.
	 *
	 * @return void
	 */
	public static function the_skip( array $args ) {

		// Output

			echo self::get_skip( $args );

	} // /the_skip

	/**
	 * Loads a template part displaying skip links menu.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function skip_links_menu() {

		// Output

			get_template_part( 'parts/a11y/menu', 'skip-links' );

	} // /skip_links_menu

}
