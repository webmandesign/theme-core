<?php
/**
 * Menu: Blocks modifications component.
 *
 * @package WebManDesign/Theme_Core/Menu
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Menu;

use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory\Args,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Block implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Variables

			$priority = absint( Support::get( 'priority_render' ) );


		// Processing

			// Filters

				add_filter( 'render_block_core/navigation', __CLASS__ . '::render__page_list',  $priority, 2 );
				add_filter( 'render_block_core/navigation', __CLASS__ . '::render__navigation', $priority, 2 );

				add_filter( 'render_block_core/navigation-submenu', __CLASS__ . '::render__page_list', $priority, 2 );

	} // /init

	/**
	 * Modifies block output: Converts Page List to Navigation block classes and styles.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__page_list( string $block_content, array $block ): string {

		// Requirements check

			if ( empty( trim( $block_content ) ) ) {
				return $block_content;
			}


		// Processing

			// Modify and style page list menu fallback.
			if ( stripos( $block_content, 'wp-block-page' ) ) {

				$block_content = str_replace(
					array(
						'wp-block-page-list',
						'wp-block-page',
					),
					array(
						'wp-block-navigation__container wp-block-page-list',
						'mod-wp-block-page',
					),
					$block_content
				);

				/*
				 * For stylesheet handle names:
				 * @see Block\Assets::styles()
				 */
				wp_enqueue_style( Args::get_handle( str_replace( '/', '--', 'block--core/navigation-link' ) ) );
				wp_enqueue_style( Args::get_handle( str_replace( '/', '--', 'block--core/navigation-submenu' ) ) );
			}


		// Output

			return $block_content;

	} // /render__page_list

	/**
	 * Modifies block output: Navigation menu block.
	 *
	 * Adding class and ID attributes.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__navigation( string $block_content, array $block ): string {

		// Requirements check

			if ( empty( trim( $block_content ) ) ) {
				return $block_content;
			}


		// Processing

			$html = new WP_HTML_Tag_Processor( $block_content );

			// Navigation container can be `<nav>` or `<div>` (in custom menu overlay),
			// so we need to target the first element (with the class).
			// (The class is actually being used also on actual menu `<ul>`...)
			$html->next_tag(
				array(
					'class_name' => 'wp-block-navigation',
				)
			);

			// Set class based on responsive overlay menu status (enabled by default).
			if (
				! isset( $block['attrs']['overlayMenu'] )
				|| 'never' !== $block['attrs']['overlayMenu']
			) {

				$html->add_class( 'has-overlay-menu' );

				if ( ! empty( $block['attrs']['overlay'] ) ) {
					$html->add_class( 'has-overlay-menu-custom' );
				}

			} else {
				$html->add_class( 'no-overlay-menu' );
			}

			// Set IDs for the navigation (for skip links).
			if ( ! empty( $block['attrs']['anchor'] ) ) {

				// Apply custom ID to overlay navigation toggle button.
				// (We need to target both desktop and mobile navigation
				// as there might be overlay navigation displayed on large
				// screens too (instead of classic navigational menu).)
				if ( in_array(
					$block['attrs']['anchor'],
					array(
						'site-navigation',
						'site-navigation-mobile',
					)
				) ) {

					$html->next_tag(
						array(
							'class_name' => 'wp-block-navigation__responsive-container-open',
						)
					);

					$html->set_attribute( 'id', $block['attrs']['anchor'] . '-toggle' );
				}
			}

			$block_content = $html->get_updated_html();


		// Output

			return $block_content;

	} // /render__navigation

}
