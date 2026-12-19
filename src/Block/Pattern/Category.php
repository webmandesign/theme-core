<?php
/**
 * Block: Patterns categories component.
 *
 * @package WebManDesign/Theme_Core/Block/Pattern
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Pattern;

use WP_Block_Pattern_Categories_Registry;
use WebManDesign\Theme\{
	Component_Interface,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Category implements Component_Interface {

	/**
	 * Registered pattern categories.
	 *
	 * @since 1.0.0
	 * @var null|array
	 */
	private static ?array $registered = null;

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

				add_action( 'init', __CLASS__ . '::register', 5 );

	} // /init

	/**
	 * Registers custom pattern categories.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function register() {

		// Variables

			$categories = self::get_custom();


		// Processing

			foreach ( $categories as $args ) {

				$args = wp_parse_args(
					(array) $args,
					array(
						'name'        => '',
						'label'       => '',
						'description' => '',
					)
				);

				$name = $args['name'];

				if ( self::get_fallback() !== $name ) {
					$name = self::get_name( $name );
				}

				unset( $args['name'] );

				register_block_pattern_category( $name, $args );
			}

	} // /register

	/**
	 * Gets custom pattern categories.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_custom(): array {

		// Output

			/**
			 * Filters custom pattern categories array.
			 *
			 * Make sure to reuse WordPress native pattern categories.
			 * @see _register_core_block_patterns_and_categories
			 * @link https://developer.wordpress.org/reference/functions/_register_core_block_patterns_and_categories/
			 *
			 * @since 1.0.0
			 *
			 * @param array $categories List of pattern category argument arrays.
			 *                          See `register_block_pattern_category()` for the arguments array structure.
			 */
			return (array) apply_filters(
				'webmandesign/theme/hook/pattern/categories',
				array(

					array(
						'name'        => 'components',
						'label'       => _x( 'Components', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Design components.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'events',
						'label'       => _x( 'Events', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Events and schedule related patterns.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'faq',
						'label'       => _x( 'Questions & Answers', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Sections displaying questions and answers lists, or dictionaries.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'intro',
						'label'       => _x( 'Intro', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Page title sections.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'numbers',
						'label'       => _x( 'Numbers', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Patterns displaying various numbers.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'page',
						'label'       => _x( 'Pages', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Full page layouts.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'pricing',
						'label'       => _x( 'Pricing', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Sections of product or service pricing.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					array(
						'name'        => 'template',
						'label'       => _x( 'Templates', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Starter template patterns.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					// Site Editor related patterns only.
					array(
						'name'        => 'site',
						'label'       => _x( 'Site builder', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Patterns building a site structure.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),

					// Fallback category.
					array(
						'name'        => self::get_fallback(),
						'label'       => _x( 'The theme', 'Block pattern category label.', 'webmandesign-theme-textdomain' ),
						'description' => _x( 'Patterns added by the theme.', 'Block pattern category description.', 'webmandesign-theme-textdomain' ),
					),
				)
			);

	} // /get_custom

	/**
	 * Gets all pattern categories registered in WordPress.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_registered(): array {

		// Processing

			if ( null === self::$registered ) {

				$registered = (array) WP_Block_Pattern_Categories_Registry::get_instance()->get_all_registered();

				self::$registered = array_column( $registered, 'label', 'name' );
			}


		// Output

			return self::$registered;

	} // /get_registered

	/**
	 * Returns fallback pattern category name.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_fallback(): string {

		// Output

			return Support::get( 'theme-slug' );

	} // /get_fallback

	/**
	 * Returns prefixed pattern category name.
	 *
	 * We can not use `/` as a namespace separator in pattern category name!
	 *
	 * @since 1.0.0
	 *
	 * @param string $category
	 *
	 * @return string
	 */
	public static function get_name( string $category ): string {

		// Output

			return sanitize_key( Support::get( 'theme-slug' ) . "-{$category}" );

	} // /get_name

}
