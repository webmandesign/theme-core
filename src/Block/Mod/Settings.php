<?php
/**
 * Block: Mods settings component.
 *
 * @package WebManDesign/Theme_Core/Block/Mod
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Block\Mod;

use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Settings implements Component_Interface {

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

				add_action( 'enqueue_block_editor_assets', __CLASS__ . '::scripts' );

			// Filters

				add_filter( 'block_type_metadata_settings', __CLASS__ . '::modify', 10, 2 );

	} // /init

	/**
	 * Enqueues editor scripts for registering block modifications.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function scripts() {

		// Processing

			Factory::script_enqueue( array(
				'path' => Support::get( 'assets.js.block-mods' ),
				'deps' => array(
					'lodash',
					'wp-blocks',
					'wp-dom-ready',
					'wp-hooks',
				),
			) );

	} // /scripts

	/**
	 * Modifies block settings.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings Array of determined settings for registering a block type.
	 * @param array $metadata Metadata provided for registering a block type.
	 *
	 * @return array
	 */
	public static function modify( array $settings, array $metadata ): array {

		// Requirements check

			if ( empty( Support::get( 'assets.js.block-mods' ) ) ) {
				return $settings;
			}


		// Processing

			switch ( $metadata['name'] ) {

				/*
				 * Multi-block setups.
				 */

					case 'core/column':
					case 'core/heading':
					case 'core/paragraph':
						$settings['supports']['background']['backgroundImage'] = true; // 7.2+
						break;

					case 'core/post-author-biography':
					case 'core/post-excerpt':
						// Block gap.
						$settings['supports']['layout']['allowEditing'] = false;
						break;

					case 'core/separator':
						$settings['supports']['__experimentalBorder'] = true;
						break;

					case 'core/comment-content':
					case 'core/comments-pagination':
					case 'core/query-pagination':
						$settings['supports']['spacing']['margin'] = true;
						break;

				/*
				 * Specific block setups.
				 */

					case 'core/comments':
						$settings['supports']['layout']['allowSizingOnChildren'] = true;
						break;

					case 'core/cover':
						$settings['supports']['spacing']['margin'] = true;
						// This is PHP only, no JS.
						$settings['supports']['color']['__experimentalDuotone'] =
						$settings['selectors']['filter']['duotone']             =
							  '> .wp-block-cover__image-background,'
							. '> .wp-block-cover__video-background,'
							. '> .is-blur-wrapper';
						break;

					case 'core/group':
						$settings['supports']['dimensions']['aspectRatio'] = true;
						break;

					case 'core/image':
						$settings['supports']['color']['text']                 =
						$settings['supports']['color']['gradients']            =
						$settings['supports']['color']['background']           =
						$settings['supports']['dimensions']['minHeight']       =
						$settings['supports']['background']['backgroundImage'] = true;

						// Adding duotone support for SVG in Image block.
						if ( isset( $settings['selectors']['filter']['duotone'] ) ) {
							$settings['selectors']['filter']['duotone'] .=
								', .wp-block-image svg';
						}
						break;

					case 'core/loginout':
						// This is PHP only, no JS.
						$settings['supports']['color']['text'] = true;
						break;

					case 'core/post-featured-image':
						$settings['supports']['color']['gradients']            =
						$settings['supports']['color']['background']           =
						$settings['supports']['dimensions']['minHeight']       =
						$settings['supports']['background']['backgroundImage'] = true;
						break;

					case 'core/post-navigation-link':
						$settings['supports']['spacing']['margin']    = // 7.2+
						$settings['supports']['spacing']['padding']   =
						$settings['supports']['__experimentalBorder'] = true;
						break;

					case 'core/search':
						/*
						 * Every Search block is a search landmark, and a page can hold more than one,
						 * such as the search bar next to the search call to action, or next to the
						 * search in the navigation overlay. Repeated landmarks need unique names.
						 */
						$settings['supports']['ariaLabel'] = true;
						break;

					case 'core/site-logo':
						$settings['supports']['color']['gradients']   =
						$settings['supports']['color']['background']  =
						$settings['supports']['__experimentalBorder'] = true;
						break;

					case 'core/tag-cloud':
						// This is PHP only, no JS.
						$settings['supports']['typography']['fontSize'] = true;
						break;

					case 'core/template-part':
						$settings['supports']['spacing']['margin']       =
						$settings['supports']['position']['sticky']      =
						$settings['supports']['dimensions']['minHeight'] =
						$settings['supports']['dimensions']['minWidth']  = true;
						break;
			}


		// Output

			return $settings;

	} // /modify

}
