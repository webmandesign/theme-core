<?php
/**
 * Block: Assets component.
 *
 * @package WebManDesign/Theme_Core/Block
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block;

use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Assets implements Component_Interface {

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

				add_action( 'init', __CLASS__ . '::styles' );

	} // /init

	/**
	 * Registers individual block styles.
	 *
	 * @link https://developer.wordpress.org/reference/functions/wp_enqueue_block_style/
	 *
	 * @since 1.0.0
	 *
	 * @param string $path Relative path (trailing-slashed) to block stylesheets directory.
	 *
	 * @return void
	 */
	public static function styles( string $path = '' ) {

		// Variables

			// Default stylesheets path (relative to theme root).
			if ( empty( $path ) ) {
				$path = Support::get( 'path.css_block' );
			}

			// Setting stylesheet parent folder name/path for asset args below.
			if ( str_starts_with( $path, Support::get( 'path.css' ) ) ) {
				$folder = trailingslashit( basename( $path ) );
			} else {
				$folder = get_theme_file_path( $path );
			}

			// Get block namespaces (sub-directory names).
			$stylesheets = array_filter(
				glob( trailingslashit( get_theme_file_path( $path ) ) . '*' ),
				'is_dir'
			);

			// Create `namespace => path` array.
			$stylesheets = array_combine(
				array_map( 'basename', $stylesheets ),
				$stylesheets
			);

			// Get all CSS files within namespace (sub-directory).
			$stylesheets = array_map(
				function( string $sub_folder ) {
					return glob( trailingslashit( $sub_folder ) . '*.css' );
				},
				$stylesheets
			);


		// Processing

			foreach ( $stylesheets as $namespace => $files ) {
				foreach ( $files as $file ) {

					$block = "{$namespace}/" . basename( $file, '.css' );
					$args  = Factory\Args::set( array(
						'handle' => str_replace( '/', '--', "block--{$block}" ),
						'path'   => "{$folder}{$block}.css",
					) );

					/*
					 * Although `wp_enqueue_block_style()` calls `wp_register_style()`,
					 * it does so only when the block is being used on the page.
					 *
					 * When we register all block stylesheets at once, ahead, we allow
					 * their enqueuing elsewhere.
					 * @see Menu\Block::render__page_list()
					 */
					if ( ! wp_style_is( $args['handle'], 'registered' ) ) {
						Factory::style_register( $args );
					}

					wp_enqueue_block_style(
						$block,
						array( 'handle' => $args['handle'] )
					);
				}
			}

	} // /styles

}
