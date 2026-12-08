<?php
/**
 * Block: Template Part render component.
 *
 * @package WebManDesign/Theme_Core/Block/Template_Part
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Template_Part;

use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Render implements Component_Interface {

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

				add_filter( 'render_block_core/template-part', __CLASS__ . '::template_part', $priority, 2 );

	} // /init

	/**
	 * Modifies block output: Sets ID attribute, removes empty Template Part.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function template_part( string $block_content, array $block ): string {

		// Variables

			$html = new WP_HTML_Tag_Processor( $block_content );


		// Processing

			$html->next_tag(); // This is the actual Template Part block wrapper.

			// Setting wrapper tag ID attribute.
			if ( ! empty( $block['attrs']['anchor'] ) ) {
				$html->set_attribute( 'id', (string) $block['attrs']['anchor'] );
			}

			// Checking for no inner HTML tag.
			if ( empty( $html->next_tag() ) ) {
				$block_content = '';
			} else {
				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /template_part

}
