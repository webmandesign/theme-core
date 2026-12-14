<?php
/**
 * Theme core support class.
 *
 * @package WebManDesign/Theme_Core
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme;

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Support {

	/**
	 * Soft cache for theme core support options.
	 *
	 * @since 1.0.0
	 * @var null|array
	 */
	private static ?array $options = null;

	/**
	 * Gets theme core support option value.
	 *
	 * @since 1.0.0
	 *
	 * @param string $option
	 *
	 * @return null|bool|int|string|array
	 */
	public static function get( string $option ): null|bool|int|string|array {

		// Variables

			$output = null;


		// Processing

			// Set options soft cache.
			if ( null === self::$options ) {

				self::$options = array(
					'theme'   => current( (array) get_theme_support( 'WebManDesign/Theme_Core' ) ),
					'default' => self::get_defaults(),
				);

				// Trailing slash paths.
				foreach ( array_keys( self::$options ) as $scope ) {
					if ( ! empty( self::$options[ $scope ]['path'] ) ) {
						self::$options[ $scope ]['path'] = array_map(
							'trailingslashit',
							(array) self::$options[ $scope ]['path']
						);
					}
				}
			}

			foreach ( array_keys( self::$options ) as $scope ) {
				$output = Tool\Get::deep( (array) self::$options[ $scope ], $option );
				if ( null !== $output ) {
					break;
				}
			}


		// Output

			return $output;

	} // /get

	/**
	 * Returns theme core support default options.
	 *
	 * @since 1.0.0
	 *
	 * @return array
	 */
	public static function get_defaults(): array {

		// Variables

			$template = get_template();
			$defaults = array(

				'assets' => array(

					'css' => array(
						'blocks'          => 'blocks.css',
						'blocks-editor'   => 'blocks-editor.css',
						'editor-ui-block' => 'editor-ui-block.css',
						'global'          => 'global.css',
						'welcome'         => 'welcome.css',
					),

					'editor_versioning' => true,

					'extension' => array(
						'image' => '.webp',
						'video' => '.mp4',
					),

					'js' => array(
						'block-mods'       => 'block-mods.min.js',
						'block-variations' => 'block-variations.min.js',
						'editor-ui-block'  => 'editor-ui-block.min.js',
					),
				),

				'block_bindings' => array(
					'site-title',
				),

				'block_editor_settings' => array(
					'disableContentOnlyForTemplateParts' => true,
					'imageDefaultSize'                   => 'full',
				),

				'block_mods' => array(
					'Buttons',
					'Settings',
					'Variations',
				),

				'page_templates' => array(),

				'path' => array(
					'assets'    => 'assets/',
					'core'      => 'includes/core/',
					'core_svg'  => 'includes/core/.svg/',
					'css'       => 'assets/css/',
					'css_block' => 'assets/css/block/',
					'js'        => 'assets/js/dist/',
				),

				'priority_render' => 15,

				'unlink-homepage-logo' => true,

				'update' => array(
					'notification' => false,
					'version_url'  => 'https://raw.githubusercontent.com/webmandesign/updates/master/themes/versions.json',
				),

				'watch-scroll' => false,
			);


		// Processing

			// Version.
			$defaults['version'] = wp_get_theme( $template )->get( 'Version' );

			// Theme slug related options.
			$template = sanitize_key( $template );
			$slugs    = array(
				'template'   => $template,
				'theme-slug' => str_replace( '_', '-', $template ),
				'theme_slug' => str_replace( '-', '_', $template ),
			);
			$slugs['themeSlug'] = lcfirst(
				preg_replace_callback(
					'/([-_])([a-z])/',
					function ( $matches ) {
						return strtoupper( $matches[2] );
					},
					strtolower( rtrim( $template, '-_' ) )
				)
			);
			$defaults = array_merge( $defaults, $slugs );


		// Output

			return $defaults;

	} // /get_defaults

}
