<?php
/**
 * Loop: Archive description component.
 *
 * @package WebManDesign/Theme_Core/Loop
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Loop;

use WP_Block;
use WebManDesign\Theme\Component_Interface;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Description implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Filters

				add_filter( 'block_type_metadata_settings', __CLASS__ . '::render_callback', 10, 2 );

	} // /init

	/**
	 * Prepares Term Description block for post type description display.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings Array of determined settings for registering a block type.
	 * @param array $metadata Metadata provided for registering a block type.
	 *
	 * @return array
	 */
	public static function render_callback( array $settings, array $metadata ): array {

		// Processing

			if ( 'core/term-description' === $metadata['name'] ) {
				$settings['render_callback'] = __CLASS__ . '::render_block_core_term_description';
			}


		// Output

			return $settings;

	} // /render_callback

	/**
	 * Renders Term Description block on the server.
	 *
	 * (As of WordPress 7.1, this is still needed.)
	 *
	 * Modifies default `render_block_core_term_description()`.
	 * Populates Term Description content with custom post type
	 * description when custom post type archive page is displayed.
	 *
	 * @link https://github.com/WordPress/gutenberg/blob/trunk/packages/block-library/src/term-description/index.php
	 *
	 * @since 1.0.0
	 *
	 * @param array    $attributes Block attributes.
	 * @param string   $content    Block default content.
	 * @param WP_Block $block      Block instance.
	 *
	 * @return string
	 */
	public static function render_block_core_term_description(
		array    $attributes,
		string   $content,
		WP_Block $block
	): string {

		// Requirements check

			if ( ! is_post_type_archive() ) {
				return render_block_core_term_description( $attributes, $content, $block );
			}


		// Variables

			/*
			 * Using `get_the_archive_description()` to enable/reuse
			 * `get_the_archive_description` filter hook.
			 */
			$term_description = get_the_archive_description();


		// Processing

			if ( empty( $term_description ) ) {
				return '';
			}

			$classes = array(
				'has-post-type-archive-description',
				'has-archive-description--' . get_post_type(),
			);

			/*
			 * The code bellow is copied from `render_block_core_term_description()`,
			 * so the output HTML is the same as core Term Description block.
			 */
			if ( isset( $attributes['textAlign'] ) ) {
				$classes[] = 'has-text-align-' . $attributes['textAlign'];
			}
			if ( isset( $attributes['style']['elements']['link']['color']['text'] ) ) {
				$classes[] = 'has-link-color';
			}

			$wrapper_attributes = get_block_wrapper_attributes( array( 'class' => implode( ' ', $classes ) ) );


		// Output

			return '<div ' . $wrapper_attributes . '>' . $term_description . '</div>';

	} // /render_block_core_term_description

}
