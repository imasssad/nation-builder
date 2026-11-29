/**
 * Photograph lightbox.
 *
 * Carried over from the source site. Two changes for WordPress:
 *  - the dialog loads the full-size file from data-full (the attachment's
 *    original URL) and falls back to the thumbnail's own src, because images
 *    are now served from the media library at registered sizes rather than
 *    inlined at full resolution;
 *  - focus is returned to the button that opened the dialog on close.
 */
( function () {
	'use strict';

	var dialog = document.querySelector( '#photo-dialog' );

	if ( ! dialog ) {
		return;
	}

	var dialogImage   = dialog.querySelector( 'img' );
	var dialogCaption = dialog.querySelector( 'p' );
	var closeButton   = dialog.querySelector( '.close-photo' );
	var lastOpener    = null;

	function open( button ) {
		var thumb = button.querySelector( 'img' );

		if ( ! thumb ) {
			return;
		}

		lastOpener         = button;
		dialogImage.src    = button.dataset.full || thumb.currentSrc || thumb.src;
		dialogImage.alt    = thumb.alt;
		dialogCaption.textContent = thumb.alt;

		if ( 'function' === typeof dialog.showModal ) {
			dialog.showModal();
		} else {
			dialog.setAttribute( 'open', '' );
		}
	}

	function close() {
		if ( 'function' === typeof dialog.close ) {
			dialog.close();
		} else {
			dialog.removeAttribute( 'open' );
		}

		if ( lastOpener ) {
			lastOpener.focus();
			lastOpener = null;
		}
	}

	document.querySelectorAll( '[data-enlarge]' ).forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			open( button );
		} );
	} );

	closeButton.addEventListener( 'click', close );

	// Clicking the backdrop closes the dialog.
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target === dialog ) {
			close();
		}
	} );

	// The "Request Quote" button inside the dialog closes it before jumping
	// to the contact section.
	var dialogQuote = dialog.querySelector( '.dialog-quote' );

	if ( dialogQuote ) {
		dialogQuote.addEventListener( 'click', close );
	}
}() );
