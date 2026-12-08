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
	 * @param string $id      Link target element ID.
	 * @param string $text    Link text.
	 * @param string $class   Additional link CSS classes.
	 * @param string $html    Output html, use "%s" for the actual link output.
	 * @param string $id_attr Link `id` attribute.
	 *
	 * @return string
	 */
	public static function get_skip( string $id = 'content', string $text = '', string $class = '', string $html = '%s', string $id_attr = '' ): string {

		// Pre

			/**
			 * Filters skip link HTML tag premature output.
			 *
			 * Returning a non-false value short-circuits the output,
			 * returning the passed value instead.
			 *
			 * @since 1.0.0
			 *
			 * @param bool|string $pre     Default: false. If not false, method returns this value.
			 * @param string      $id      Link target element ID.
			 * @param string      $text    Link text.
			 * @param string      $class   Additional link CSS classes.
			 * @param string      $html    Output html, use "%s" for actual link output.
			 * @param string      $id_attr Link `id` attribute.
			 */
			$pre = apply_filters( 'pre/webmandesign/theme/a11y/link/get_skip', false, $id, $text, $class, $html, $id_attr );

			if ( false !== $pre ) {
				return (string) $pre;
			}


		// Processing

			if ( empty( $text ) ) {
				$text = __( 'Skip to main content', 'theme-core-textdomain' );
			}

			if ( ! empty( $id_attr ) ) {
				$id_attr = ' id="' . esc_attr( trim( $id_attr ) ) . '"';
			}


		// Output

			return sprintf(
				$html,
				'<a'
				. ' href="#' . esc_attr( trim( $id ) ) . '"'
				. ' class="' . esc_attr( trim( 'skip-link screen-reader-text ' . $class ) ) . '"'
				. $id_attr
				. '>'
				. esc_html( $text )
				. '</a>'
			);

	} // /get_skip

	/**
	 * Echos skip link HTML tag.
	 *
	 * @since 1.0.0
	 *
	 * @param string $id      Link target element ID.
	 * @param string $text    Link text.
	 * @param string $class   Additional link CSS classes.
	 * @param string $html    Output html, use "%s" for the actual link output.
	 * @param string $id_attr Link `id` attribute.
	 *
	 * @return void
	 */
	public static function the_skip( string $id = 'content', string $text = '', string $class = '', string $html = '%s', string $id_attr = '' ) {

		// Output

			echo self::get_skip(
				$id,
				$text,
				$class,
				$html,
				$id_attr
			);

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
