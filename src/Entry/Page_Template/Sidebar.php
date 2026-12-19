<?php
/**
 * Entry: Sidebar page template component.
 *
 * @package WebManDesign/Theme_Core/Entry/Page_Template
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Entry\Page_Template;

use WP_Query;
use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Sidebar implements Component_Interface {

	/**
	 * "With sidebar" custom template slug.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	public const SLUG = 'custom-with-sidebar';

	/**
	 * Soft cache for sidebar status.
	 *
	 * @since 1.0.0
	 * @var mixed
	 */
	public static $has_sidebar = null;

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			// Actions

				add_action( 'save_post_'   . 'wp_template',      __CLASS__ . '::transient_cache_flush' );
				add_action( 'delete_post_' . 'wp_template',      __CLASS__ . '::transient_cache_flush' );
				add_action( 'save_post_'   . 'wp_template_part', __CLASS__ . '::transient_cache_flush' );
				add_action( 'delete_post_' . 'wp_template_part', __CLASS__ . '::transient_cache_flush' );

			// Filters

				add_filter( 'theme_templates', __CLASS__ . '::toggle_template_with_sidebar' );

	} // /init

	/**
	 * Enables "With sidebar" custom template only when sidebar was modified.
	 *
	 * @since 1.0.0
	 *
	 * @param array $post_templates List of theme templates.
	 *
	 * @return array
	 */
	public static function toggle_template_with_sidebar( array $post_templates ): array {

		// Variables

			if ( null === self::$has_sidebar ) {
				self::$has_sidebar = get_transient( self::get_transient_name() );
			}


		// Processing

			if ( in_array( self::$has_sidebar, array( false, 0, '0' ), strict: true ) ) {

				$post_types = array( 'wp_template_part', 'wp_template' );
				$slugs      = array(
					'sidebar',              // Template part slug (`parts/sidebar.html`).
					'content-with-sidebar', // Template part slug (`parts/content-with-sidebar.html`).
					self::SLUG,             // Template slug (`templates/custom-with-sidebar.html`).
				);

				$query = new WP_Query( array(
					'post_type'      => $post_types,
					'post_name__in'  => $slugs,
					'post_status'    => array( 'publish' ),
					'posts_per_page' => 1, // Just one is enough. Now we know the sidebar was edited somehow.
					'no_found_rows'  => true,
					'tax_query'      => array(
						array(
							'taxonomy' => 'wp_theme',
							'field'    => 'name',
							'terms'    => get_stylesheet(),
						),
					),
					'fields' => 'ids',
				) );

				self::$has_sidebar = $query->have_posts();

				// If transient is not altered with a filter hook, we can cache the data.
				if ( ! has_filter( 'pre_transient_' . self::get_transient_name() ) ) {
					set_transient(
						self::get_transient_name(),
						(int) self::$has_sidebar
					);
				}
			}

			// Need a new conditional to process variable set above.
			if ( ! self::$has_sidebar ) {

				unset( $post_templates[ self::SLUG ] );

				/*
				 * Unfortunately, we have to do something more...
				 * @link https://github.com/WordPress/gutenberg/issues/54331
				 */
				add_action(
					'enqueue_block_editor_assets',
					fn() => Factory::inline(
						'css',
						'editor-ui',
						'.edit-post-post-template__form option[value="' . esc_attr( self::SLUG ) . '"],'
						. '.block-editor-block-patterns-list__list-item:has(#' . esc_attr( self::SLUG ) . ')'
						. '{display: none}'
					),
					99
				);
			}


		// Output

			return $post_templates;

	} // /toggle_template_with_sidebar

	/**
	 * Flushes the transient of cached `$has_sidebar` status.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function transient_cache_flush() {

		// Processing

			delete_transient( self::get_transient_name() );

	} // /transient_cache_flush

	/**
	 * Returns name of cached sidebar status transient.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function get_transient_name() {

		// Output

			return Support::get( 'theme_slug' ) . '_cache_has_sidebar';

	} // /get_transient_name

}
