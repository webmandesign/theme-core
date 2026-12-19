<?php
/**
 * Loop: Related posts component.
 *
 * @package WebManDesign/Theme_Core/Loop
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Loop;

use WP_Block;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Related_Posts implements Component_Interface {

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

				add_filter( 'render_block_context', __CLASS__ . '::block_context', $priority, 3 );

	} // /init

	/**
	 * Modifies block output: Related posts query setup.
	 *
	 * @since 1.0.0
	 *
	 * @param array         $context      Context provided by the block.
	 *                                    See `render_block_context` hook for array structure.
	 * @param array         $parsed_block Block being rendered, filtered by `render_block_data`.
	 * @param null|WP_Block $parent_block If this is a nested block, a reference to the parent block.
	 *
	 * @return array
	 */
	public static function block_context(
		array     $context,
		array     $parsed_block,
		?WP_Block $parent_block
	): array {

		// Processing

			if (
				is_singular()
				&& 'core/post-template' === $parsed_block['blockName']
				&& false !== stripos( ( $parent_block->attributes['className'] ?? '' ), 'related-posts' )
			) {

				$post_type = get_post_type();
				$taxonomy  = ( 'post' === $post_type ) ? ( 'category' ) : ( (string) array_first( get_post_taxonomies( get_the_ID() ) ) );

				/**
				 * Filters related posts functionality setup arguments.
				 *
				 * @since 1.0.0
				 *
				 * @param array $args Array of WP_Query arguments passed to Post Template block as context.
				 */
				$args = (array) apply_filters(
					'webmandesign/theme/hook/related_posts/args',
					array(

						// Getting post type from singular page, not the Query block.
						'post_type' => $post_type,

						// Unfortunately, as of WP7.0 there is no `rand` option to set in Query block.
						'order' => 'rand',

						// Optional Query block attributes to override this related posts default setup.
						'taxonomy' => trim( (string) ( $parent_block->attributes['query']['relatedBy'] ?? $taxonomy ) ),
						'siblings' => (bool) ( $parent_block->attributes['query']['siblingsOnly'] ?? true ),
					)
				);

				/*
				 * Yes, `orderBy` is correct here.
				 * @link https://developer.wordpress.org/reference/classes/wp_query/#order-orderby-parameters
				 */
				$context['query']['orderBy']  = $args['order'];
				$context['query']['postType'] = $args['post_type'];
				$context['query']['exclude']  = array( get_the_ID() );

				if ( $args['taxonomy'] ) {

					$terms = get_the_terms( false, $args['taxonomy'] );

					if (
						$terms
						&& ! is_wp_error( $terms )
					) {

						$tax_query = array(
							$args['taxonomy'] => array(),
						);

						foreach ( $terms as $term ) {
							$tax_query[ $args['taxonomy'] ][] = $term->term_id ?? 0;
						}

						$context['query']['taxQuery'] = $tax_query;
					}

				} elseif ( is_post_type_hierarchical( $args['post_type'] ) ) {

					if ( $args['siblings'] ) {
						$context['query']['parents'] = array_filter( array( ( wp_get_post_parent_id() ?? 0 ) ) );
					}
				}
			}


		// Output

			return $context;

	} // /block_context

}
