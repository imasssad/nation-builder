/**
 * Fallback inquiry behaviour — the source site's original form logic.
 *
 * This file is only enqueued when no contact-form plugin is providing the
 * form. It reproduces the source site exactly: submitting builds a plain-text
 * summary on the page which the visitor can copy or save. Nothing is sent and
 * nothing is stored, which is what the form's own fine print states.
 *
 * Install and configure Contact Form 7 (see the theme's
 * Appearance -> Nation Builders screen) to replace this with a form that
 * actually delivers the inquiry.
 */
( function () {
	'use strict';

	var form   = document.querySelector( '#inquiry' );
	var result = document.querySelector( '#result' );
	var status = document.querySelector( '#status' );
	var output = document.querySelector( '#inquiry-output' );
	var copy   = document.querySelector( '#copy' );
	var save   = document.querySelector( '#download' );
	var data   = window.nbInquiry;

	if ( ! form || ! result || ! output || ! data ) {
		return;
	}

	var labels = {
		quote: 'PROJECT ESTIMATE',
		apprentice: 'APPRENTICESHIP INTEREST',
		partner: 'PARTNERSHIP INQUIRY'
	};

	var summary = '';

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();

		var mode   = data.getMode ? data.getMode() : 'quote';
		var config = data.modes[ mode ];
		var fields = new FormData( form );

		summary = [
			'NATION BUILDERS — ' + ( labels[ mode ] || labels.quote ),
			'',
			'Name: ' + fields.get( 'name' ),
			'Email: ' + fields.get( 'email' ),
			'Phone: ' + ( fields.get( 'phone' ) || 'Not provided' ),
			config.location + ': ' + ( fields.get( 'location' ) || 'Not provided' ),
			config.title.replace( ' *', '' ) + ': ' + fields.get( 'type' ),
			'',
			'Details: ' + ( fields.get( 'details' ) || 'Not provided' )
		].join( '\n' );

		output.textContent = summary;
		result.hidden      = false;
		status.textContent = 'Inquiry prepared. Nothing has been sent.';
	} );

	if ( copy ) {
		copy.addEventListener( 'click', async function () {
			try {
				await navigator.clipboard.writeText( summary );
				status.textContent = 'Inquiry copied.';
			} catch ( error ) {
				var scratch = document.createElement( 'textarea' );
				scratch.value = summary;
				document.body.append( scratch );
				scratch.select();

				var copied = false;

				try {
					copied = document.execCommand( 'copy' );
				} catch ( ignored ) {}

				scratch.remove();
				status.textContent = copied ?
					'Inquiry copied.' :
					'Copy unavailable in this browser. Select the summary above or save it as text.';
			}
		} );
	}

	if ( save ) {
		save.addEventListener( 'click', function () {
			var url  = URL.createObjectURL( new Blob( [ summary ], { type: 'text/plain;charset=utf-8' } ) );
			var link = document.createElement( 'a' );

			link.href     = url;
			link.download = 'nation-builders-inquiry.txt';
			link.click();

			setTimeout( function () {
				URL.revokeObjectURL( url );
			}, 1000 );

			status.textContent = 'Text file prepared for download.';
		} );
	}
}() );
