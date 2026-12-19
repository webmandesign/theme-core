<?php
/**
 * Media: Block component.
 *
 * @package WebManDesign/Theme_Core/Media
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Media;

use WP_Block;
use WP_HTML_Tag_Processor;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Content\Demo,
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

				add_filter( 'render_block_core/cover', __CLASS__ . '::render__cover_blur',           $priority, 2 );
				add_filter( 'render_block_core/cover', __CLASS__ . '::render__cover_featured_image', $priority, 2 );
				add_filter( 'render_block_core/cover', __CLASS__ . '::render__cover_term_thumbnail', $priority, 3 );

	} // /init

	/**
	 * Modifies block output: Adds HTML wrapper for `media-blur` Cover block style.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__cover_blur( string $block_content, array $block ): string {

		// Processing

			if (
				isset( $block['attrs']['className'] )
				&& str_contains( $block['attrs']['className'], 'is-style-media-blur' )
			) {

				$type = $block['attrs']['backgroundType'] ?? 'image';

				if ( ! empty( $block['attrs']['hasParallax'] ) ) {
					$type = 'parallax';
				}

				$regex = array(
					'image'    => '/<img\b[^>]+wp-block-cover__image-background[\s|"][^>]*>/U',
					'video'    => '/<video\b[^>]+wp-block-cover__video-background[\s|"][^>]*><\/video>/U',
					'parallax' => '/<div\b[^>]+has-parallax[\s|"][^>]*><\/div>/U',
				);

				if ( ! isset( $regex[ $type ] ) ) {
					$type = 'image';
				}

				$block_content = preg_replace(
					$regex[ $type ],
					'<div class="is-blur-wrapper">$0</div>',
					$block_content,
					1
				);
			}


		// Output

			return $block_content;

	} // /render__cover_blur

	/**
	 * Modifies block output: Adds CSS class when Cover block displays featured image.
	 *
	 * @since 1.0.0
	 *
	 * @param string $block_content The rendered content.
	 * @param array  $block         The block being rendered.
	 *
	 * @return string
	 */
	public static function render__cover_featured_image( string $block_content, array $block ): string {

		// Processing

			if ( ! empty( $block['attrs']['useFeaturedImage'] ) ) {

				$html = new WP_HTML_Tag_Processor( $block_content );

				$html->next_tag();
				$html->add_class( 'is-post-thumbnail' );

				$block_content = $html->get_updated_html();
			}


		// Output

			return $block_content;

	} // /render__cover_featured_image

	/**
	 * Modifies block output: Adds support for `thumbnail` taxonomy term meta for Cover block.
	 *
	 * The Cover block must be:
	 * - nested within Terms Query block,
	 * - set to display featured image.
	 *
	 * The code is adapted from `render_block_core_cover()`.
	 * @link https://github.com/WordPress/gutenberg/blob/trunk/packages/block-library/src/cover/index.php
	 * @see render_block_core_cover()
	 *
	 * @since 1.0.0
	 *
	 * @param string   $block_content The rendered content.
	 * @param array    $block         The block being rendered.
	 * @param WP_Block $instance      The block instance.
	 *
	 * @return string
	 */
	public static function render__cover_term_thumbnail(
		string   $block_content,
		array    $block,
		WP_Block $instance
	): string {

		// Processing

			if (
				! empty( $block['attrs']['useFeaturedImage'] )
				&& ! stripos( $block_content, 'wp-block-cover__image-background' )
			) {

				if (
					isset( $instance->context['termId'] )
					&& isset( $instance->context['taxonomy'] )
				) {
					$term = get_term( $instance->context['termId'], $instance->context['taxonomy'] );
				} else {
					$term = get_queried_object();

					if ( ! $term instanceof WP_Term ) {
						$term = null;
					}
				}

				if (
					$term
					&& ! is_wp_error( $term )
				) {

					$image = '';

					/**
					 * Filters taxonomy term meta key that contains term thumbnail image.
					 *
					 * @since 1.0.0
					 *
					 * @param string $meta_key
					 * @param string $taxonomy
					 */
					$meta_key = (string) apply_filters(
						'webmandesign/theme/hook/taxonomy/meta/thumbnail',
						'thumbnail',
						(string) $instance?->context['taxonomy']
					);

					/**
					 * Filters Cover block taxonomy term image.
					 *
					 * @since 1.0.0
					 *
					 * @param bool|int|string|array $thumb    The value type depends on what taxonomy term meta field returns.
					 * @param string                $term_id  Taxonomy term ID.
					 * @param string                $taxonomy Taxonomy being queried.
					 * @param string                $meta_key Taxonomy term meta field key/name.
					 */
					$thumb = apply_filters(
						'webmandesign/theme/hook/block/cover/image/taxonomy',
						get_term_meta( $term->term_id, $meta_key, true ),
						(string) $instance?->context['termId'],
						(string) $instance?->context['taxonomy'],
						$meta_key
					);

					if ( ! empty( $thumb ) ) {

						$attr = array(
							'class'           => 'wp-block-cover__image-background',
							'data-object-fit' => 'cover',
						);

						$object_position = isset( $block['attrs']['focalPoint'] )
							? round( $block['attrs']['focalPoint']['x'] * 100 ) . '% ' . round( $block['attrs']['focalPoint']['y'] * 100 ) . '%'
							: null;

						if ( $object_position ) {
							$attr['data-object-position'] = $object_position;
							$attr['style']                = 'object-position:' . $object_position . ';';
						}

						if ( is_numeric( $thumb ) ) {

							$image = wp_get_attachment_image(
								absint( $thumb ),
								$block['attrs']['sizeSlug'] ?? 'thumbnail',
								false,
								$attr
							);

						} else {

							if ( is_array( $thumb ) ) {
								if ( isset( $thumb['url'] ) ) {
									$thumb = $thumb['url'];
								} elseif ( isset( $thumb['src'] ) ) {
									$thumb = $thumb['src'];
								} elseif ( isset( $thumb[0] ) ) {
									$thumb = $thumb[0];
								} else {
									$thumb = '';
								}
							}

							$attr = wp_parse_args( $attr, array(
								'src' => esc_url( (string) $thumb ),
								'alt' => '',
							) );

							$image = '<img';
							foreach ( $attr as $name => $value ) {
								$image .= ' ' . $name . '="' . esc_attr( $value ) . '"';
							}
							$image .= ' />';
						}
					}

					if ( $image ) {

						/*
						 * Inserts the featured image between the (1st) cover 'background' `span` and 'inner_container' `div`,
						 * and removes eventual whitespace characters between the two (typically introduced at template level)
						 */
						$inner_container_start = '/<div\b[^>]+wp-block-cover__inner-container[\s|"][^>]*>/U';
						if ( 1 === preg_match( $inner_container_start, $block_content, $matches, PREG_OFFSET_CAPTURE ) ) {

							$offset = $matches[0][1];

							$block_content =
								substr( $block_content, 0, $offset )
								. $image
								. substr( $block_content, $offset );
						}
					}
				}
			}


		// Output

			return $block_content;

	} // /render__cover_term_thumbnail

}
