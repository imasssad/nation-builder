/**
 * Inquiry form mode switching.
 *
 * The source site had one form that reshaped itself into three: a project
 * quote request, an apprenticeship interest form and a partnership inquiry.
 * Every "Request Quote" / "Express apprenticeship interest" / "Partner with
 * us" control carries data-mode, and some photo buttons also carry
 * data-service to preselect a specific service.
 *
 * That behaviour is preserved here. The differences from the source:
 *  - the mode definitions arrive from PHP (window.nbInquiry) so the service
 *    list stays in sync with the Service posts in wp-admin;
 *  - the fields may be rendered by a contact-form plugin, so this script
 *    locates them by id and leaves the surrounding markup alone;
 *  - the select is rebuilt from a master list of every option across all
 *    three modes, so a submitted value is always one the plugin rendered
 *    server-side.
 */
( function () {
	'use strict';

	var data = window.nbInquiry;

	if ( ! data || ! data.modes ) {
		return;
	}

	var form = document.querySelector( '#inquiry' ) ||
		document.querySelector( '.contact-card form' );

	if ( ! form ) {
		return;
	}

	var select        = form.querySelector( '#inquiry-type' ) || form.querySelector( 'select' );
	var modeField     = form.querySelector( '#inquiry-mode' );
	var heading       = document.querySelector( '#inquiry-heading' );
	var backButton    = document.querySelector( '#return-quote' );
	var locationTitle = document.querySelector( '#location-title' );
	var typeTitle     = document.querySelector( '#type-title' );
	var detailTitle   = document.querySelector( '#detail-title' );
	var details       = form.querySelector( '#details' );
	var result        = document.querySelector( '#result' );
	var status        = document.querySelector( '#status' );

	// Remember every option the server rendered, so rebuilding the select can
	// only ever reuse values the form already accepts.
	var masterOptions = select ?
		Array.prototype.slice.call( select.options )
			.map( function ( option ) {
				return { value: option.value, label: option.textContent };
			} )
			.filter( function ( option ) {
				return '' !== option.value;
			} ) :
		[];

	var placeholderLabel = ( select && select.options.length && '' === select.options[ 0 ].value ) ?
		select.options[ 0 ].textContent :
		'Select an option';

	var current = 'quote';

	function optionFor( label ) {
		for ( var i = 0; i < masterOptions.length; i++ ) {
			if ( masterOptions[ i ].label === label || masterOptions[ i ].value === label ) {
				return masterOptions[ i ];
			}
		}

		return null;
	}

	function setMode( mode ) {
		var config = data.modes[ mode ];

		if ( ! config ) {
			return;
		}

		current = mode;

		if ( heading && data.headings && data.headings[ mode ] ) {
			heading.innerHTML = '';
			heading.appendChild( document.createTextNode( data.headings[ mode ][ 0 ] ) );

			var sub = document.createElement( 'span' );
			sub.textContent = data.headings[ mode ][ 1 ];
			heading.appendChild( sub );
		}

		if ( backButton ) {
			backButton.hidden = ( 'quote' === mode );
		}

		if ( locationTitle ) {
			locationTitle.textContent = config.location;
		}

		if ( typeTitle ) {
			typeTitle.textContent = config.title;
		}

		if ( detailTitle ) {
			detailTitle.textContent = config.detail;
		}

		if ( details ) {
			details.placeholder = config.placeholder;
		}

		if ( modeField ) {
			modeField.value = mode;
		}

		if ( select ) {
			var options = [ new Option( placeholderLabel, '' ) ];

			config.options.forEach( function ( label ) {
				var known = optionFor( label );

				if ( known ) {
					options.push( new Option( known.label, known.value ) );
				}
			} );

			select.replaceChildren.apply( select, options );
		}

		if ( result ) {
			result.hidden = true;
		}

		if ( status ) {
			status.textContent = '';
		}
	}

	setMode( 'quote' );

	if ( backButton ) {
		backButton.addEventListener( 'click', function () {
			setMode( 'quote' );
		} );
	}

	document.querySelectorAll( '[data-mode]' ).forEach( function ( trigger ) {
		trigger.addEventListener( 'click', function () {
			setMode( trigger.dataset.mode );

			if ( select && trigger.dataset.service ) {
				var known = optionFor( trigger.dataset.service );

				if ( known && data.modes[ current ].options.indexOf( trigger.dataset.service ) !== -1 ) {
					select.value = known.value;
				}
			}
		} );
	} );

	// ?service=Lighting+%26+controls deep-links to a preselected service.
	var requested = new URLSearchParams( window.location.search ).get( 'service' );

	if ( requested && data.modes.quote.options.indexOf( requested ) !== -1 ) {
		setMode( 'quote' );

		var match = optionFor( requested );

		if ( select && match ) {
			select.value = match.value;
		}
	}

	// Expose the active mode for the fallback form's summary builder.
	window.nbInquiry.getMode = function () {
		return current;
	};
}() );
