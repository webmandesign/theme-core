<?php
/**
 * Editor: Site Editor component.
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor\Block;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Get,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Site implements Component_Interface {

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

				add_action( 'admin_menu', __CLASS__ . '::add_admin_menu_items' );

	} // /init

	/**
	 * Adds additional admin menu links.
	 *
	 * @since 1.0.0
	 *
	 * @global array $submenu
	 *
	 * @return void
	 */
	public static function add_admin_menu_items() {

		// Variables

			global $submenu;

			$prefix = Support::get( 'theme_slug' );
			$items  = array(

				'navigation' => array(
					'label' => Get::SVG( 'wp-navigation' ) . ' ' . __( 'Navigation', 'webmandesign-theme-textdomain' ),
					'url'   => admin_url( 'site-editor.php?path=/navigation' ),
				),

				'template_parts' => array(
					'label' => Get::SVG( 'wp-template-parts' ) . ' ' . _x( 'Parts', 'Template Parts', 'webmandesign-theme-textdomain' ),
					'url'   => admin_url( 'site-editor.php?postType=wp_template_part' ),
				),

				'templates' => array(
					'label' => Get::SVG( 'wp-templates' ) . ' ' . __( 'Templates', 'webmandesign-theme-textdomain' ),
					'url'   => admin_url( 'site-editor.php?postType=wp_template' ),
				),

				'patterns' => array(
					'label' => Get::SVG( 'wp-patterns' ) . ' ' . __( 'Patterns', 'webmandesign-theme-textdomain' ),
					'url'   => admin_url( 'site-editor.php?postType=wp_block' ),
				),
			);

			$icon_style = 'style="'
				. 'width: 1.5em;'
				. 'margin-block-start: -.2em;'
				. 'vertical-align: middle;'
				. 'fill: currentColor;'
				. '"';


		// Processing

			$i = 1;
			foreach ( $items as $id => $args ) {

				$args['label'] = str_replace(
					'<svg ',
					"<svg {$icon_style} ",
					$args['label']
				);

				add_theme_page(
					$args['label'],
					$args['label'],
					'edit_theme_options',
					"{$prefix}_navigation_options_{$id}",
					'__return_empty_string',
					++$i
				);

				// Changing our custom admin menu item target.
				if (
					! empty( $submenu['themes.php'][$i][2] )
					&& "{$prefix}_navigation_options_{$id}" === $submenu['themes.php'][$i][2]
				) {
					$submenu['themes.php'][$i][2] = esc_url( $args['url'] );
				}
			}

	} // /add_admin_menu_items

}
