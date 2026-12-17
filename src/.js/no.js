/**
 * Removing `.no-js` class.
 *
 * @package WebManDesign/Theme_Core/Assets
 *
 * @since 1.0.0
 */

( () => {
	'use strict';

	document.querySelectorAll( '.no-js' )
		.forEach( ( item ) => item.classList.remove( 'no-js' ) );
} )();
