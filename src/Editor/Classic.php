<?php
/**
 * Editor: Classic editor component.
 *
 * DevNote:
 * This does not have to be an Abstract Component as it is not called by the Theme Core.
 * It needs to be called specifically in the actual theme code.
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor;

use WebManDesign\Theme\{
	Component_Interface,
	Customize\Styles,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Classic implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Filters

				add_filter( 'mce_buttons_2', __CLASS__ . '::button_styleselect' );

				add_filter( 'tiny_mce_before_init', __CLASS__ . '::add_style_formats' );
				add_filter( 'tiny_mce_before_init', __CLASS__ . '::enqueue_inline' );

	} // /init

	/**
	 * Enables TinyMCE `styleselect` button.
	 *
	 * @since 1.0.0
	 *
	 * @param array $buttons List of button keys.
	 *
	 * @return array
	 */
	public static function button_styleselect( array $buttons ): array {

		// Processing

			array_unshift( $buttons, 'styleselect' );


		// Output

			return $buttons;

	} // /button_styleselect

	/**
	 * Adds TinyMCE style formats (for `styleselect` button).
	 *
	 * @since 1.0.0
	 *
	 * @param array $mce_init TinyMCE settings.
	 *                        See `tiny_mce_before_init` hook info about array structure.
	 *
	 * @return array
	 */
	public static function add_style_formats( array $mce_init ): array {

		// Processing

			$mce_init['style_formats_merge'] = true;
			$mce_init['style_formats']       = wp_json_encode( array(

				array(
					'title' => esc_html_x( 'Theme', 'Editor format styles section title.', 'webmandesign-theme-textdomain' ),
					'items' => array(

						array(
							'title'    => esc_html__( '(L) Large font size', 'webmandesign-theme-textdomain' ),
							'selector' => 'p,h2,h3,h4',
							'classes'  => 'has-l-font-size',
						),

						array(
							'title'    => esc_html__( '(XL) Extra large font size', 'webmandesign-theme-textdomain' ),
							'selector' => 'p,h2,h3,h4',
							'classes'  => 'has-xl-font-size',
						),

						array(
							'title'    => esc_html__( 'UPPERCASE', 'webmandesign-theme-textdomain' ),
							'selector' => 'p,h2,h3,h4',
							'styles'   => array(
								'text-transform' => 'uppercase',
							),
						),

						array(
							'title'   => esc_html__( 'Paragraph with [D]ropcap', 'webmandesign-theme-textdomain' ),
							'block'   => 'p',
							'classes' => 'has-drop-cap',
						),
					),
				),
			) );


		// Output

			return $mce_init;

	} // /add_style_formats

	/**
	 * Enqueues classic editor inline styles.
	 *
	 * @since 1.0.0
	 *
	 * @param array $mce_init TinyMCE settings.
	 *                        See `tiny_mce_before_init` hook info about array structure.
	 *
	 * @return array
	 */
	public static function enqueue_inline( array $mce_init ): array {

		// Variables

			$css = '';


		// Processing

			// Enqueue WordPress global styles.
			$css .= wp_get_global_stylesheet( [ 'variables', 'styles' ] );

			// Enqueue WordPress custom font families/faces.
			ob_start();
			wp_print_font_faces();
			$css .= trim( wp_strip_all_tags( ob_get_clean() ) );

			// Enqueue custom theme inline styles.
			$css .= Styles::get_css( 'classic-editor' );

			if ( ! empty( $css ) ) {

				// Required inline CSS processing:

					// 1. Un-quote a quoted string (`\'` → `'`, `\\` → `\`).
					$css = stripslashes( $css );
					// 2. Replace apostrophe HTML entity (`&#x0027;`, `&#39;`) for the actual character.
					$css = preg_replace( '/&#(x)?0*(?(1)27|39);?/i', "'", $css );
					// 3. Remove carriage return, newline, and tab.
					$css = str_replace( array( "\r", PHP_EOL, "\t" ), '', $css );
					// 4. Quote string with slashes  (`'` → `\'`).
					$css = addslashes( $css );

				if ( ! isset( $mce_init['content_style'] ) ) {
					$mce_init['content_style'] = "{$css} ";
				} else {
					$mce_init['content_style'] .= " {$css} ";
				}
			}


		// Output

			return $mce_init;

	} // /enqueue_inline

}
