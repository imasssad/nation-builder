/**
 * Mobile navigation toggle.
 *
 * Carried over from the source site. The only change is that the links are
 * now rendered by wp_nav_menu(), so the handler is bound to whatever anchors
 * the menu contains rather than to a fixed list.
 */
( function () {
	'use strict';

	var menu = document.querySelector( '.menu' );
	var nav  = document.querySelector( '.navlinks' );

	if ( ! menu || ! nav ) {
		return;
	}

	function close() {
		nav.classList.remove( 'open' );
		menu.setAttribute( 'aria-expanded', 'false' );
	}

	menu.addEventListener( 'click', function () {
		var open = nav.classList.toggle( 'open' );
		menu.setAttribute( 'aria-expanded', String( open ) );
	} );

	nav.querySelectorAll( 'a' ).forEach( function ( link ) {
		link.addEventListener( 'click', close );
	} );

	// Escape closes the menu and returns focus to the toggle.
	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' === event.key && nav.classList.contains( 'open' ) ) {
			close();
			menu.focus();
		}
	} );
}() );
