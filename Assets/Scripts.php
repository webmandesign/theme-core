<?php
/**
 * Assets: Theme scripts component.
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

namespace WebManDesign\Theme\Assets;

use WebManDesign\Theme\{
	Component_Interface,
	Support,
	Tool\Get,
};

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

class Scripts implements Component_Interface {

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

				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_inline', 0 );

				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_no_js' );
				add_action( 'wp_enqueue_scripts', __CLASS__ . '::enqueue_scroll' );

	} // /init

	/**
	 * Returns inline script handle.
	 *
	 * @since 1.0.0
	 *
	 * @return string
	 */
	public static function get_handle_inline(): string {

		// Output

			return Factory\Args::get_handle( 'scripts-footer' );

	} // /get_handle_inline

	/**
	 * Enqueues placeholder for adding inline scripts.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_inline() {

		// Requirements check

			if ( Factory::is_js_disabled() ) {
				return;
			}


		// Processing

			wp_register_script(
				self::get_handle_inline(),
				'',
				array(),
				false,
				true
			);

			wp_enqueue_script( self::get_handle_inline() );

	} // /enqueue_inline

	/**
	 * Enqueues inline JS to remove "no-js" class from elements.
	 *
	 * Check `.js/no.js` file for unminified script.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_no_js() {

		// Processing

			wp_add_inline_script(
				self::get_handle_inline(),
				'!function(){"use strict";document.querySelectorAll(".no-js").forEach((function(e){return e.classList.remove("no-js")}))}();'
			);

	} // /enqueue_no_js

	/**
	 * Enqueues inline JS to add page scroll status body class.
	 *
	 * Check `.js/scroll.js` file for unminified script.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_scroll() {

		// Requirements check

			if ( ! (bool) Support::get( 'watch-scroll' ) ) {
				return;
			}


		// Processing

			wp_add_inline_script(
				self::get_handle_inline(),
				'!function(s){"use strict";var e=document.body,l=null!==(s=document.querySelector("#masthead"))&&void 0!==s&&s,o=l?2*l.offsetHeight:250,t=5,a=window.scrollY,c=!1;function i(){var s=Math.max(0,window.scrollY),l=s-a;c=!1,s<t?e.classList.remove("has-scrolled","has-scrolled-up"):(e.classList.toggle("has-scrolled-past-threshold",s>o),Math.abs(l)<t||(e.classList.toggle("has-scrolled",l>0),e.classList.toggle("has-scrolled-up",l<0),a=s))}window.addEventListener("scroll",(function(){c||(c=!0,window.requestAnimationFrame(i))}),{passive:!0}),i()}();'
			);

	} // /enqueue_scroll

}
