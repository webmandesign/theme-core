<?php
/**
 * Entry: Summary (excerpt) component.
 *
 * @package WebManDesign/Theme_Core/Entry
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Entry;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Icon,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Summary implements Component_Interface {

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

			add_post_type_support( 'page', 'excerpt' );

			// Filters

				add_filter( 'excerpt_more', __CLASS__ . '::get_excerpt_more' );

				add_filter( 'render_block_core/post-excerpt', __CLASS__ . '::render__empty',          $priority, 2 );
				add_filter( 'render_block_core/post-excerpt', __CLASS__ . '::render__auto_generated', $priority, 2 );
				add_filter( 'render_block_core/post-excerpt', Icon::class . '::replace',              $priority    );

	} // /init

	/**
	 * Returns excerpt more string.
	 *
	 * Returns horizontal ellipsis (…).
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_excerpt_more(): string {

		// Output

			return '&hellip;';

	} // /get_excerpt_more

	/**
	 * Modifies block output: Removes excerpt when it is empty (even a space counts as empty).
	 *
	 * Preventing HTML output for faux empty excerpt. Such as when a single empty
	 * space is rendered as excerpt in search results for Page content type.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__empty( string $block_content, array $block ): string {

		// Processing

			if ( empty( trim( wp_strip_all_tags( $block_content ) ) ) ) {
				$block_content = '';
			}


		// Output

			return $block_content;

	} // /render__empty

	/**
	 * Modifies block output: Removes auto-generated excerpt.
	 *
	 * Does not display auto-generated excerpt when:
	 * 1. Used as page summary on the singular page.
	 * 2. Block is set to display custom excerpt only.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__auto_generated( string $block_content, array $block ): string {

		// Requirements check

			if ( empty( $block_content ) ) {
				return $block_content;
			}


		// Processing

			if ( ! has_excerpt() ) {

				$class = $block['attrs']['className'] ?? '';

				if (
					( false !== stripos( $class, 'page-summary' ) && Component::is_singular() ) // 1.
					|| ( false !== stripos( $class, 'custom-only' ) || ! empty( $block['attrs']['customOnly'] ) ) // 2.
				) {
					$block_content = '';
				}
			}


		// Output

			return $block_content;

	} // /render__auto_generated

}
