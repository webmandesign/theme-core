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
				'(function(t){"use strict";var l=document.body,i=(t=document.querySelector("#masthead"))!==null&&t!==void 0?t:!1,n=5,c=window.scrollY,e=!1,o=250;if(i){var r=0;i.querySelectorAll(":scope > *").forEach(function(s){window.getComputedStyle(s).display!=="none"&&(r+=s.offsetHeight)}),40<r&&(o=r,document.documentElement.style.setProperty("--theme--js--scroll-threshold",o+"px"))}function d(){var s=Math.max(0,window.scrollY),a=s-c;if(e=!1,s<n){l.classList.remove("has-scrolled","has-scrolled-up");return}l.classList.toggle("has-scrolled-past-threshold",s>o),!(Math.abs(a)<n)&&(l.classList.toggle("has-scrolled",a>0),l.classList.toggle("has-scrolled-up",a<0),c=s)}function f(){e||(e=!0,window.requestAnimationFrame(d))}window.addEventListener("scroll",f,{passive:!0}),d()})();'
			);

	} // /enqueue_scroll

}
