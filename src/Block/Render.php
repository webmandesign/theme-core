<?php
/**
 * Block: Render component.
 *
 * @package WebManDesign/Theme_Core/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block;

use WP_Block;
use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Icon,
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

				add_filter( 'render_block_core/group', __CLASS__ . '::_empty', $priority, 2 );
				add_filter( 'render_block_core/query', __CLASS__ . '::_empty', $priority, 2 );

				add_filter( 'render_block_core/categories', __CLASS__ . '::_gap', $priority, 2 );
				add_filter( 'render_block_core/navigation', __CLASS__ . '::_gap', $priority, 2 );
				add_filter( 'render_block_core/tag-cloud',  __CLASS__ . '::_gap', $priority, 2 );

				add_filter( 'render_block_core/button', __CLASS__ . '::button_permalink',  $priority, 3 );
				add_filter( 'render_block_core/button', __CLASS__ . '::button_parentlink', $priority, 2 );
				add_filter( 'render_block_core/button', Icon::class . '::replace',         $priority    );

				add_filter( 'render_block_core/search', __CLASS__ . '::search_expand_colors', $priority, 2 );

				add_filter( 'render_block_core/social-link', __CLASS__ . '::social_link_title_attribute',  $priority, 2 );

	} // /init

	/**
	 * Modifies block output: Set `is-empty` CSS class when block content is empty.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function _empty( string $block_content, array $block ): string {

		// Processing

			// Strip all whitespace first - it's really not needed.
			$content = preg_replace( '/\s/', '', $block_content );
			$content = explode( '><', trim( $content ) );

			array_shift( $content );
			array_pop( $content );

			if ( empty( array_filter( $content ) ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag();
				$html->add_class( 'is-empty' );

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /_empty

	/**
	 * Modifies block output: Sets custom block gap CSS variable.
	 *
	 * @link https://github.com/WordPress/gutenberg/issues/53155
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function _gap( string $block_content, array $block ): string {

		// Processing

			if ( ! empty( $block['attrs']['style']['spacing']['blockGap'] ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );
				$gap  = array_map( function( $value ) {

					// Get spacing CSS variable from preset value if provided.
					if ( str_contains( $value, 'var:preset|spacing|' ) ) {
						$value =
							'var(--wp--preset--spacing--'
							. _wp_to_kebab_case( str_replace( 'var:preset|spacing|', '', $value ) )
							. ')';
					}

					return $value;

				}, (array) $block['attrs']['style']['spacing']['blockGap'] );

				$html->next_tag();
				$html->add_class( 'has-block-gap' );
				$html->set_attribute(
					'style',
					'--theme--css--block-gap:' . esc_attr( implode( ' ', $gap ) ) . ';'
					. (string) $html->get_attribute( 'style' )
				);

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /_gap

	/**
	 * Modifies block output: Allows post permalink in Button URL.
	 *
	 * Works both in Terms Query and Posts Query.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function button_permalink(
		string   $block_content,
		array    $block,
		WP_Block $instance
	): string {

		// Variables

			$keyword = '#permalink';


		// Processing

			if ( stripos( $block_content, $keyword ) ) {
				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( 'a' );

				if ( isset( $instance->context['termId'] ) ) {
					$url = get_term_link( absint( $instance->context['termId'] ) );
				} else {
					$url = get_the_permalink( get_the_ID() );
				}
				$html->set_attribute( 'href', esc_url( $url ) );

				if ( empty( $html->get_attribute( 'aria-label' ) ) ) {
					if ( isset( $instance->context['termId'] ) ) {
						$term = get_term( absint( $instance->context['termId'] ) );

						$html->set_attribute(
							'aria-label',
							sprintf(
								/* translators: %s: Name of current taxonomy term */
								__( 'Open "%s" archive', 'webmandesign-theme-textdomain' ),
								esc_attr( strip_tags( ( $term->name ?? '' ) ) )
							)
						);
					} else {

						$html->set_attribute(
							'aria-label',
							sprintf(
								/* translators: %s: Name of current post */
								__( 'Continue reading "%s"', 'webmandesign-theme-textdomain' ),
								the_title_attribute( array( 'echo' => false ) )
							)
						);
					}
				}

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /button_permalink

	/**
	 * Modifies block output: Allows page parent link as Button URL.
	 *
	 * By default the depth level is set to `1`.
	 * To override it to `3` use `#parentlink3`, for example.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function button_parentlink( string $block_content, array $block ): string {

		// Variables

			$keyword = '#parentlink';


		// Processing

			if ( stripos( $block_content, $keyword ) ) {
				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( 'a' );

				$url     = '';
				$href    = $html->get_attribute( 'href' );
				$depth   = max( absint( substr( $href, strlen( $keyword ) ) ), 1 );
				$post_id = get_the_ID();
				$i       = 1;

				while ( $i <= $depth ) {
					$parent_id = wp_get_post_parent_id( $post_id );

					if ( $parent_id ) {
						$url     = get_permalink( $parent_id );
						$post_id = $parent_id;
						$i++;
					} else {
						break;
					}
				}

				$html->set_attribute( 'href', esc_url( $url ) );

				if ( empty( $html->get_attribute( 'aria-label' ) ) ) {
					$html->set_attribute(
						'aria-label',
						sprintf(
							/* translators: %s: Parent page name */
							__( 'Back to "%s"', 'webmandesign-theme-textdomain' ),
							the_title_attribute( array(
								'echo' => false,
								'post' => get_post( $post_id ) // This is already set to $parent_id.
							) )
						)
					);
				}

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /button_parentlink

	/**
	 * Modifies block output: Sets color classes to expandable search form.
	 *
	 * Applies background and text color styles for search
	 * input field with expand behavior enabled.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function search_expand_colors( string $block_content, array $block ): string {

		// Processing

			if (
				! empty( $block['attrs']['buttonPosition'] )
				&& 'button-only' === $block['attrs']['buttonPosition']
				&& is_callable( 'get_color_classes_for_block_core_search' )
			) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( array( 'class_name' => 'wp-block-search__input' ) );
				$html->add_class( get_color_classes_for_block_core_search( $block['attrs'] ) );

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /search_expand_colors

	/**
	 * Modifies block output: Adds title attribute (from label) to a Social Link.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function social_link_title_attribute( string $block_content, array $block ): string {

		// Processing

			if ( ! empty( $block['attrs']['label'] ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag( [ 'class_name' => 'wp-block-social-link-anchor' ] );
				$html->set_attribute( 'title', $block['attrs']['label'] );

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /social_link_title_attribute

}
