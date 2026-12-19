<?php
/**
 * Welcome: Admin page component.
 *
 * @package WebManDesign/Theme_Core/Welcome
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Welcome;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Get,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Page implements Component_Interface {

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

				add_action( 'admin_menu', __CLASS__ . '::admin_menu' );

	} // /init

	/**
	 * Adds screen to admin menu.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function admin_menu() {

		// Variables

			$icon_style = 'style="'
				. 'width: 1.5em;'
				. 'margin-block-start: -.2em;'
				. 'margin-inline-end: .2em;'
				. 'vertical-align: middle;'
				. 'fill: currentColor;'
				. '"';

			$icon = str_replace(
				'<svg ',
				"<svg {$icon_style} aria-hidden='true' ",
				Get::SVG( 'phosphor-hand-waving' )
			);


		// Processing

			add_theme_page(
				esc_html__( 'Welcome', 'webmandesign-theme-textdomain' ),
				$icon . ' ' .esc_html__( 'Welcome', 'webmandesign-theme-textdomain' ),
				'edit_theme_options',
				self::get_slug(),
				__CLASS__ . '::render'
			);

	} // /admin_menu

	/**
	 * Renders screen content.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function render() {

		// Output

			?>

			<div class="wrap welcome__container">

				<?php

				/**
				 * Fires immediately after "Welcome" page wrapper opening tag.
				 *
				 * And before "Welcome" page sections are included.
				 *
				 * @since 1.0.0
				 */
				do_action( 'webmandesign/theme/hook/welcome/render/top' );

				foreach ( self::get_sections() as $slug => $label ) {
					get_template_part( 'parts/admin/welcome', $slug );
				}

				/**
				 * Fires immediately before "Welcome" page wrapper close tag.
				 *
				 * And after "Welcome" page sections are included.
				 *
				 * @since 1.0.0
				 */
				do_action( 'webmandesign/theme/hook/welcome/render/bottom' );

				?>

			</div>

			<?php

	} // /render

	/**
	 * Gets array of "Welcome" screen sections.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_sections(): array {

		// Output

			/**
			 * Filters "Welcome" screen sections setup array.
			 *
			 * @example
			 *     array(
			 *         'header' => false,
			 *         'guide'  => __( 'Quickstart' ),
			 *         'footer' => false,
			 *     )
			 *
			 * @since 1.0.0
			 *
			 * @param array $sections {
			 *     Array of section slug/ID and on-page navigation label pairings.
			 *
			 *     @type bool|string $slug Sets label text.
			 *                             `false` value removes the section from on-page navigation.
			 * }
			 */
			return (array) apply_filters( 'webmandesign/theme/hook/welcome/sections', array() );

	} // /get_sections

	/**
	 * Gets admin "Welcome" screen slug.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_slug(): string {

		// Output

			return Support::get( 'template' ) . '-welcome';

	} // /get_slug

}
