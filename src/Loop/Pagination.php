<?php
/**
 * Loop: Pagination component.
 *
 * @package WebManDesign/Theme_Core/Loop
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Loop;

use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Icon,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Pagination implements Component_Interface {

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

				add_filter( 'paginate_links_output', __CLASS__ . '::paginate_links', 10, 2 );
				add_filter( 'paginate_links_output', Icon::class . '::replace' );

				add_filter( 'render_block_core/comments-pagination-next',     __CLASS__ . '::render__arrows', $priority );
				add_filter( 'render_block_core/comments-pagination-previous', __CLASS__ . '::render__arrows', $priority );
				add_filter( 'render_block_core/query-pagination-next',        __CLASS__ . '::render__arrows', $priority );
				add_filter( 'render_block_core/query-pagination-previous',    __CLASS__ . '::render__arrows', $priority );

				add_filter( 'render_block_core/comments-pagination-numbers', __CLASS__ . '::render__pagination', $priority, 2 );
				add_filter( 'render_block_core/query-pagination-numbers',    __CLASS__ . '::render__pagination', $priority, 2 );

	} // /init

	/**
	 * Modifies `paginate_links()` output.
	 *
	 * @link https://developer.wordpress.org/reference/functions/paginate_links/
	 *
	 * @since 1.0.0
	 *
	 * @param string $html
	 * @param array  $args See `paginate_links_output` hook for array structure.
	 *
	 * @return string
	 */
	public static function paginate_links( string $html, array $args = array() ): string {

		// Processing

			if (
				// No need to modify HTML if we already did.
				false === stripos( $html, 'data-page=' )
				// Do not modify `core/query-pagination-numbers`, only `paginate_links()` (which contains next/prev links).
				&& (
					false !== stripos( $html, 'prev page-numbers' )
					|| false !== stripos( $html, 'next page-numbers' )
				)
			) {

				if (
					empty( $args['type'] )
					|| 'plain' === $args['type']
				) {
					$html = '<div class="pagination-numbers pagination">' . $html . '</div>';
				}

				$html = self::html( $html );
			}


		// Output

			return str_replace(
				"<ul class='page-numbers'>",
				"<ul class='page-numbers-list'>",
				$html
			);

	} // /paginate_links

	/**
	 * Modifies HTML: Arrow icons.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 *
	 * @return string
	 */
	public static function render__arrows( string $block_content = '' ): string {

		// Processing

			if ( stripos( $block_content, 'is-arrow' ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag();
				$html->add_class( 'has-arrow' );

				$block_content = Icon::replace( $html->get_updated_html() );
			}


		// Output

			return $block_content;

	} // /render__arrows

	/**
	 * Modifies block output: Adds ARIA labels and current page info.
	 *
	 * We need to modify output HTML as there is no filter for `paginate_links()` args.
	 * @link https://developer.wordpress.org/reference/functions/paginate_links/
	 *
	 * @since 1.0.0
	 *
	 * @global WP_Query $wp_query
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__pagination( string $block_content, array $block ): string {

		// Requirements check

			if ( empty( trim( $block_content ) ) ) {
				return $block_content;
			}


		// Processing

			if ( 'core/query-pagination-numbers' === $block['blockName'] ) {
				$total   = $GLOBALS['wp_query']->max_num_pages ?? 1;
				$current = absint( max( get_query_var( 'paged' ), 1 ) );

			} elseif ( 'core/comments-pagination-numbers' === $block['blockName'] ) {

				global $wp_query;

				$post_id  = get_the_ID();
				$comments = $wp_query->comments ?? array();

				// If comments aren't set yet, query them manually.
				if ( empty( $comments ) && $post_id ) {

					$comments = get_comments( array(
						'post_id' => $post_id,
						'status'  => 'approve',
					) );

					$wp_query->comments      = $comments;
					$wp_query->comment_count = count( $comments );
				}

				$total   = get_comment_pages_count();
				$current = absint( max( get_query_var( 'cpage' ), 1 ) );
			}

			$block_content = self::html( $block_content, $total, $current );


		// Output

			return $block_content;

	} // /render__pagination

	/**
	 * Modifies HTML: Adds (current) page info.
	 *
	 * @since 1.0.0
	 *
	 * @param string $content
	 * @param int    $total
	 * @param int    $current
	 *
	 * @return string
	 */
	public static function html(
		string $content = '',
		int    $total   = -1,
		int    $current = -1
	): string {

		// Variables

			if ( -1 === $total ) {
				$total = $GLOBALS['wp_query']->max_num_pages ?? 1;
			}

			if ( -1 === $current ) {
				$current = absint( max( get_query_var( 'paged' ), 1 ) );
			}


		// Processing

			if (
				$total > 0
				&& $current > 0
			) {

				/*
				 * Improving accessibility of page numbers
				 * by adding "Page: " label before a page number.
				 */
				preg_match_all(
					'/>\d+</',
					$content,
					$matches,
					PREG_SET_ORDER
				);
				foreach ( $matches as $match ) {
					$content = str_replace(
						$match[0],
						// The HTML here is correct:
						'><span class="screen-reader-text">'
						. esc_html_x( 'Page:', 'Pagination page number screen reader label.', 'webmandesign-theme-textdomain' )
						. ' </span' . $match[0],
						$content
					);
				}

				// Adding ARIA label and helper data attributes.
				$html = new WP_HTML_Tag_Processor( $content );

				$html->next_tag();
				$html->set_attribute(
					'aria-label',
					sprintf(
						/* translators: 1: current page number, 2: total page count. */
						esc_attr__( 'Page %1$d of %2$d', 'webmandesign-theme-textdomain' ),
						$current,
						$total
					)
				);
				$html->set_attribute(
					'data-page',
					sprintf(
						/* translators: 1: current page number, 2: total page count. */
						esc_attr__( 'Page %1$d of %2$d', 'webmandesign-theme-textdomain' ),
						$current,
						$total
					)
				);
				$html->set_attribute( 'data-current', $current );
				$html->set_attribute( 'data-total', $total );

				/*
				 * Make current page focusable for screen readers.
				 * (This is allowed even in WPORG themes.)
				 * @link https://themes.trac.wordpress.org/ticket/173979#comment:24
				 */
				$html->next_tag( array( 'tag_name' => 'span', 'class_name' => 'current' ) );
				$html->set_attribute( 'tabindex', 0 );

				$content = $html->get_updated_html();
			}


		// Output

			return $content;

	} // /html

}
