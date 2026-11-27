/**
 * Scrolling body class.
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

( () => {
	'use strict';

	const
		body      = document.body,
		header    = document.querySelector( '#masthead' ) ?? false,
		threshold = ( header ) ? ( header.offsetHeight * 2 ) : ( 250 ),
		dirDelta  = 5;

	let
		lastY   = window.scrollY,
		ticking = false;

	function setScroll() {
		const
			y     = Math.max( 0, window.scrollY ),
			delta = y - lastY;

		ticking = false;

		// We're on top. Bail out!
		if ( y < dirDelta ) {
			body.classList.remove( 'has-scrolled', 'has-scrolled-up' );
			return;
		}

		// We've passed the threshold (header).
		body.classList.toggle( 'has-scrolled-past-threshold', y > threshold );

		// If the scroll change is too small, bail out.
		if ( Math.abs( delta ) < dirDelta ) {
			return;
		}

		// Yes, we've scrolled!
		body.classList.toggle( 'has-scrolled', delta > 0 );
		body.classList.toggle( 'has-scrolled-up', delta < 0 );

		lastY = y;
	}

	function onScroll() {
		if ( ! ticking ) {
			ticking = true;

			window.requestAnimationFrame( setScroll );
		}
	}

	window.addEventListener( 'scroll', onScroll, { passive: true } );

	setScroll();
} )();
