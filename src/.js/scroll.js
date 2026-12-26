/**
 * Scrolling body class (watch-scroll).
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

( () => {
	'use strict';

	const
		body     = document.body,
		header   = document.querySelector( '#masthead' ) ?? false,
		dirDelta = 5;

	let
		lastY     = window.scrollY,
		ticking   = false,
		threshold = 250;

	// Get header height from the sum of heights of its children.
	if ( header ) {
		let headerHeight = 0;

		// Using children here to account for `display: contents;` parent.
		header.querySelectorAll( ':scope > *' )
			.forEach( ( headerChild ) => {
				// Getting only non (responsively) hidden children!
				if ( 'none' !== window.getComputedStyle( headerChild ).display ) {
					headerHeight += headerChild.offsetHeight;
				}
			} );

		// Only account for a header higher than 40 pixels.
		if ( 40 < headerHeight ) {
			threshold = headerHeight;

			document.documentElement
				.style
					.setProperty(
						'--theme--js--scroll-threshold',
						threshold + 'px'
					);
		}
	}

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
