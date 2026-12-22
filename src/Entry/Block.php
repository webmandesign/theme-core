<?php
/**
 * Entry: Block component.
 *
 * @package WebManDesign/Theme_Core/Entry
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Entry;

use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Icon,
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

				add_filter( 'pre_render_block', __CLASS__ . '::pre_render__comments',           $priority, 2 );
				add_filter( 'pre_render_block', __CLASS__ . '::pre_render__is_displayed_on',    $priority, 2 );
				add_filter( 'pre_render_block', __CLASS__ . '::pre_render__is_hidden_on',       $priority, 2 );
				add_filter( 'pre_render_block', __CLASS__ . '::pre_render__password_protected', $priority, 2 );

				add_filter( 'render_block_core/comment-template', __CLASS__ . '::no_comments', $priority );

				add_filter( 'render_block_core/post-navigation-link', Icon::class . '::replace', $priority );

	} // /init

	/**
	 * Modifies block pre-render output: Remove comments when relevant.
	 *
	 * @since 1.0.0
	 *
	 * @param null|string $pre_render The rendered content.
	 * @param array       $block      The block being rendered.
	 *
	 * @return null|string
	 */
	public static function pre_render__comments( ?string $pre_render, array $block ): ?string {

		// Processing

			if ( 'core/comments' === $block['blockName'] ) {

				if (
					post_password_required()
					|| ! ( comments_open() || get_comments_number() )
				) {
					$pre_render = '';
				}
			}


		// Output

			return $pre_render;

	} // /pre_render__comments

	/**
	 * Modifies block pre-render output: Render only if `is-displayed-on-#` class is set.
	 *
	 * @since 1.0.0
	 *
	 * @param null|string $pre_render The rendered content.
	 * @param array       $block      The block being rendered.
	 *
	 * @return null|string
	 */
	public static function pre_render__is_displayed_on( ?string $pre_render, array $block ): ?string {

		// Variables

			$prefix  = 'is-displayed-on-';
			$classes = $block['attrs']['className'] ?? '';


		// Processing

			if ( false !== stripos( $classes, $prefix ) ) {

				$post_type = explode( $prefix, $classes );
				$post_type = explode( ' ', $post_type[1] );
				$post_type = $post_type[0];

				if ( get_post_type() !== $post_type ) {
					$pre_render = '';
				}
			}


		// Output

			return $pre_render;

	} // /pre_render__is_displayed_on

	/**
	 * Modifies block pre-render output: Remove if `is-hidden-on-#` class is set.
	 *
	 * Works also for multiple `is-hidden-on-#` classes.
	 *
	 * @since 1.0.0
	 *
	 * @param null|string $pre_render The rendered content.
	 * @param array       $block      The block being rendered.
	 *
	 * @return null|string
	 */
	public static function pre_render__is_hidden_on( ?string $pre_render, array $block ): ?string {

		// Variables

			$prefix  = 'is-hidden-on-';
			$classes = $block['attrs']['className'] ?? '';


		// Processing

			if ( false !== stripos( $classes, $prefix ) ) {

				$classes = explode( ' ', trim( $classes ) );

				foreach ( $classes as $class ) {

					if ( ! str_starts_with( $class, $prefix ) ) {
						continue;
					}

					$post_type = substr( $class, strlen( $prefix ) );

					if ( get_post_type() === $post_type ) {
						$pre_render = '';
						break;
					}
				}
			}


		// Output

			return $pre_render;

	} // /pre_render__is_hidden_on

	/**
	 * Modifies block pre-render output: Hide entry meta and navigation if post password required.
	 *
	 * @since 1.0.0
	 *
	 * @param null|string $pre_render The rendered content.
	 * @param array       $block      The block being rendered.
	 *
	 * @return null|string
	 */
	public static function pre_render__password_protected( ?string $pre_render, array $block ): ?string {

		// Processing

			if (
				'core/template-part' === $block['blockName']
				&& (
					str_starts_with( $block['attrs']['slug'], 'entry-meta' )
					|| str_starts_with( $block['attrs']['slug'], 'entry-navigation' )
				)
			) {

				if ( post_password_required() ) {
					$pre_render = '';
				}
			}


		// Output

			return $pre_render;

	} // /pre_render__password_protected

	/**
	 * Modifies block output: Display "No comments" message if there are no comments for the post.
	 *
	 * The message is taken from `theme-slug/site/hidden-no-comments` pattern.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 *
	 * @return string
	 */
	public static function no_comments( string $block_content ): string {

		// Processing

			if ( empty( $block_content ) ) {
				$pattern       = Support::get( 'theme-slug' ) . '/site/hidden-no-comments';
				$block_content = do_blocks( '<!-- wp:pattern {"slug":"' . $pattern . '"} /-->' );
			}


		// Output

			return $block_content;

	} // /no_comments

}
