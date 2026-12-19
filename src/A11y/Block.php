<?php
/**
 * Accessibility: Blocks modifications component.
 *
 * @package WebManDesign/Theme_Core/Accessibility
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\A11y;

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

				add_filter( 'render_block_core/button', __CLASS__ . '::render__button_aria_label', $priority, 2 );

				add_filter( 'render_block_core/cover', __CLASS__ . '::render__cover', $priority, 2 );

				add_filter( 'render_block_core/post-excerpt', __CLASS__ . '::render__read_more_link', $priority, 2 );

	} // /init

	/**
	 * Modifies block output: Applies button ARIA label attribute on the actual button link.
	 *
	 * Requires use of additional plugin to add ARIA labels to blocks,
	 * such as https://wordpress.org/plugins/attributes-for-blocks/ plugin.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__button_aria_label( string $block_content, array $block ): string {

		// Processing

			if ( stripos( $block_content, 'aria-label=' ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( 'div' );

				$aria_label = $html->get_attribute( 'aria-label' );

				if ( ! empty( $aria_label ) ) {

					$html->remove_attribute( 'aria-label' );

					$html->next_tag( 'a' );
					$html->set_attribute( 'aria-label', $aria_label );

					$block_content = $html->get_updated_html();
				}
			}


		// Output

			return $block_content;

	} // /render__button_aria_label

	/**
	 * Modifies block output: Fixes empty image alt text for Cover block `role="img"` element.
	 *
	 * Fixes issue reported by AXE evaluation tool (https://www.deque.com/axe/).
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__cover( string $block_content, array $block ): string {

		// Processing

			if ( str_contains( $block_content, 'role="img"' ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( array( 'class_name' => 'wp-block-cover__image-background' ) );

				if ( empty( $html->get_attribute( 'aria-label' ) ) ) {
					$html->set_attribute( 'aria-label', esc_attr_x( 'Background image', 'Aria label for Cover block background image with empty alternative text.', 'webmandesign-theme-textdomain' ) );

					$block_content = $html->get_updated_html();
				}
			}


		// Output

			return $block_content;

	} // /render__cover

	/**
	 * Modifies block output: Adding descriptive ARIA label to excerpt read more link.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__read_more_link( string $block_content, array $block ): string {

		// Variables

			$class_more_link = 'wp-block-post-excerpt__more-link';


		// Processing

			if ( stripos( $block_content, $class_more_link ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( array( 'class_name' => $class_more_link ) );
				$html->set_attribute(
					'aria-label',
					sprintf(
						/* translators: %s: Name of current post */
						__( 'Continue reading "%s"', 'webmandesign-theme-textdomain' ),
						the_title_attribute( array( 'echo' => false ) )
					)
				);

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /render__read_more_link

}
