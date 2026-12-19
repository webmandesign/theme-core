<?php
/**
 * Editor: Block editor component.
 *
 * @package WebManDesign/Theme_Core/Editor
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Editor\Block;

use WebManDesign\Theme\{
	Component_Interface,
	Assets\Factory,
	Customize\Styles,
	Support,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Component implements Component_Interface {

	/**
	 * Initializes the component.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function init() {

		// Processing

			Site::init();

			// Actions

				add_action( 'enqueue_block_editor_assets', __CLASS__ . '::enqueue_ui' );
				add_action( 'enqueue_block_editor_assets', __CLASS__ . '::enqueue_inline_ui' );

				add_action( 'enqueue_block_assets', __CLASS__ . '::enqueue_blocks' );
				add_action( 'enqueue_block_assets', __CLASS__ . '::enqueue_inline' );

			// Filters

				add_filter( 'block_editor_settings_all', __CLASS__ . '::settings' );

	} // /init

	/**
	 * Enqueues block editor UI stylesheets and scripts.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_ui() {

		// Processing

			// Enqueues only existing file.
			Factory::style_enqueue( array(
				'path' => Support::get( 'assets.css.editor-ui-block' ),
			) );

			// Enqueues only existing file.
			Factory::script_enqueue( array(
				'path' => Support::get( 'assets.js.editor-ui-block' ),
				'deps' => array(
					'wp-block-editor',
					'wp-element',
					'wp-i18n',
					'wp-rich-text',
				),
			) );

	} // /enqueue_ui

	/**
	 * Enqueues block editor inline UI styles.
	 *
	 * This outputs generated CSS variables, for example.
	 * Since the block content editor is in a separate iframe,
	 * we need these styles outside, available also for block
	 * editor UI, such as gradient swatches.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_inline_ui() {

		// Processing

			Factory::inline(
				'css',
				'editor-ui-block',
				Styles::get_css( 'editor-ui-block' )
			);

	} // /enqueue_inline_ui

	/**
	 * Enqueues editor or front-end global blocks stylesheet.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_blocks() {

		// Variables

			$file = Support::get( 'assets.css.blocks' );

			if ( is_admin() ) {
				$file_editor = Support::get( 'assets.css.blocks-editor' );

				if ( $file_editor ) {
					$file = $file_editor;
				}
			}


		// Processing

			Factory::style_enqueue( array(
				/*
				 * Yes, the handle is the same for both file names,
				 * so we need to set it here specifically.
				 */
				'handle' => 'blocks',
				'path'   => $file,
			) );

	} // /enqueue_blocks

	/**
	 * Enqueues block editor inline styles.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_inline() {

		// Requirements check

			// Required check for `enqueue_block_assets` hook.
			if ( ! is_admin() ) {
				return;
			}


		// Processing

			Factory::inline(
				'css',
				'blocks',
				Styles::get_css( 'block-editor' )
			);

	} // /enqueue_inline

	/**
	 * Modifies block editor settings.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings See `block_editor_settings_all` hook for array structure.
	 *
	 * @return array
	 */
	public static function settings( array $settings ): array {

		// Output

			return array_merge(
				$settings,
				(array) Support::get( 'block_editor_settings' )
			);

	} // /settings

}
