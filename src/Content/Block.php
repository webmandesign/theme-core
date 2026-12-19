<?php
/**
 * Content: Blocks modifications component.
 *
 * @package WebManDesign/Theme_Core/Content
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Content;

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

				add_filter( 'render_block_core/heading',     __CLASS__ . '::render__h1_paged', $priority, 2 );
				add_filter( 'render_block_core/post-title',  __CLASS__ . '::render__h1_paged', $priority, 2 );
				add_filter( 'render_block_core/query-title', __CLASS__ . '::render__h1_paged', $priority, 2 );

	} // /init

	/**
	 * Modifies block output: Adds paged info to H1 headings.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__h1_paged( string $block_content, array $block ): string {

		// Processing

			if (
				! empty( $block['attrs']['level'] )
				&& 1 == $block['attrs']['level']
			) {

				if ( $paged_suffix = self::get_paged_info() ) {
					$block_content = str_replace(
						'</h1>',
						$paged_suffix . '</h1>',
						$block_content
					);
				}
			}


		// Output

			return $block_content;

	} // /render__h1_paged

	/**
	 * Returns paged info as HTML.
	 *
	 * @global int $page
	 * @global int $paged
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_paged_info(): string {

		// Pre

			/**
			 * Filters paged info HTML premature output.
			 *
			 * Returning a non-false value short-circuits the output,
			 * returning the passed value instead.
			 *
			 * @since 1.0.0
			 *
			 * @param bool|string $pre Default: false. If not false, method returns this value.
			 */
			$pre = apply_filters( 'pre/webmandesign/theme/hook/content/get_paged_info', false );

			if ( false !== $pre ) {
				return (string) $pre;
			}


		// Variables

			global $page, $paged;

			$output    = '';
			$paginated = max( absint( $page ), absint( $paged ) );


		// Processing

			if ( 1 < $paginated ) {
				$output =
					'<span class="page-number">'
					. ' '
					. sprintf(
						/* translators: Paginated content title suffix. %d: page number. */
						esc_html__( '(page %d)', 'webmandesign-theme-textdomain' ),
						number_format_i18n( $paginated )
					)
					. '</span>';
			}


		// Output

			return $output;

	} // /get_paged_info

}
