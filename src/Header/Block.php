<?php
/**
 * Header: Blocks modifications component.
 *
 * @package WebManDesign/Theme_Core/Header
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Header;

use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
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

				add_filter( 'render_block_core/template-part', __CLASS__ . '::render__site_header', $priority, 2 );

	} // /init

	/**
	 * Modifies block output: Adds HTML attributes to site header template part.
	 *
	 * Automatic site header template part class and ID.
	 * Useful for plugins such as WooCommerce.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__site_header( string $block_content, array $block ): string {

		// Processing

			if (
				isset( $block['attrs']['slug'] )
				&& str_starts_with( (string) $block['attrs']['slug'], 'header' )
			) {

				if (
					empty( $block['attrs']['className'] )
					|| empty( $block['attrs']['anchor'] )
				) {

					$block_style = 'is-style-site-header';
					$class       = $block['attrs']['className'] ?? '';
					$html        = new WP_HTML_Tag_Processor( $block_content );

					$html->next_tag();

					if ( empty( $class ) ) {
						$class = $block_style;
						$html->add_class( $class );
					}

					if (
						empty( $block['attrs']['anchor'] )
						&& false !== stripos( $class, $block_style )
					) {
						$html->set_attribute( 'id', 'masthead' );
					}

					$block_content = $html->get_updated_html();
				}
			}


		// Output

			return $block_content;

	} // /render__site_header

}
