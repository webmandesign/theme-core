<?php
/**
 * Loop: Block component.
 *
 * @package WebManDesign/Theme_Core/Loop
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Loop;

use WP_Block;
use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Entry\Component as Entry,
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

				add_filter( 'render_block_core/cover', __CLASS__ . '::render__cover_link', $priority + 99, 3 );

	} // /init

	/**
	 * Modifies block output: Cover block featured image link.
	 *
	 * @since 1.0.0
	 *
	 * @param string   $block_content The rendered content.
	 * @param array    $block         The block being rendered.
	 * @param WP_Block $instance      The block instance.
	 *
	 * @return string
	 */
	public static function render__cover_link(
		string   $block_content,
		array    $block,
		WP_Block $instance
	): string {

		// Processing

			if ( ! empty( $block['attrs']['useFeaturedImage'] ) ) {

				/**
				 * Filters Cover block link setup arguments (URL, label, and display condition).
				 *
				 * @since 1.0.0
				 *
				 * @param array    $args {
				 *     @type string $url       Link URL, href attribute value.
				 *     @type string $label     Link label, text.
				 *     @type string $condition Conditional check whether to output the link.
				 * }
				 * @param array    $block    The block being rendered.
				 * @param WP_Block $instance The block instance.
				 */
				$args = (array) apply_filters(
					'webmandesign/theme/hook/block/cover/link/args',
					array(
						'url'       => get_permalink( get_the_ID() ),
						'label'     => get_the_title( get_the_ID() ),
						'condition' => ! Entry::is_singular(),
					),
					$block,
					$instance
				);

				if ( ! (bool) $args['condition'] ) {
					return $block_content;
				}

				$tag  = $block['attrs']['tagName'] ?? 'div';
				$tag  = '</' . tag_escape( $tag ) . '>';
				$link =
					'<a href="' . esc_url( (string) $args['url'] ) . '" class="wp-block-cover__link">'
					. '<span class="screen-reader-text">'
					. esc_html( (string) $args['label'] )
					. '</span>'
					. '</a>';

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag();
				$html->add_class( 'has-post-link' );

				$block_content = substr( trim( $html->get_updated_html() ), 0, -1 * strlen( $tag ) ) . $link . $tag;
			}


		// Output

			return $block_content;

	} // /render__cover_link

}
