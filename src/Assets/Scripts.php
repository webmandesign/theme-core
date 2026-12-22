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
	 * Enqueues script handle for adding inline scripts.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public static function enqueue_inline() {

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
				'(function(o){"use strict";var l=document.body,r=(o=document.querySelector("#masthead"))!==null&&o!==void 0?o:!1,i=5,n=window.scrollY,t=!1,c=250;if(r){var e=0;r.querySelectorAll(":scope > *").forEach(function(s){window.getComputedStyle(s).display!=="none"&&(e+=s.offsetHeight)}),40<e&&(c=e)}function d(){var s=Math.max(0,window.scrollY),a=s-n;if(t=!1,s<i){l.classList.remove("has-scrolled","has-scrolled-up");return}l.classList.toggle("has-scrolled-past-threshold",s>c),!(Math.abs(a)<i)&&(l.classList.toggle("has-scrolled",a>0),l.classList.toggle("has-scrolled-up",a<0),n=s)}function f(){t||(t=!0,window.requestAnimationFrame(d))}window.addEventListener("scroll",f,{passive:!0}),d()})();'
			);

	} // /enqueue_scroll

}
