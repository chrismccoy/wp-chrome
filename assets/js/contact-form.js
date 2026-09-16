/**
 * Contact form submission.
 */

( function () {
	'use strict';

	var config = window.wpChromeContact || {};
	var strings = config.strings || {};

	/**
	 * Show or clear the message under one field.
	 */
	function setFieldError( form, field, message ) {
		var control = form.querySelector( '[name="' + field + '"]' );

		if ( ! control ) {
			return;
		}

		var target = control.getAttribute( 'aria-describedby' );
		var output = target ? document.getElementById( target ) : null;

		if ( message ) {
			control.setAttribute( 'aria-invalid', 'true' );

			if ( output ) {
				output.textContent = message;
				output.hidden = false;
			}

			return;
		}

		control.removeAttribute( 'aria-invalid' );

		if ( output ) {
			output.textContent = '';
			output.hidden = true;
		}
	}

	/**
	 * Clear every field message on the form.
	 */
	function clearErrors( form ) {
		[ 'name', 'email', 'budget', 'message' ].forEach( function ( field ) {
			setFieldError( form, field, '' );
		} );
	}

	/**
	 * Show the status banner above the fields.
	 */
	function setStatus( form, ok, message ) {
		var status = form.querySelector( '[data-wp-chrome-contact-status]' );

		if ( ! status ) {
			return;
		}

		status.className = ok
			? 'rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800'
			: 'rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800';

		status.textContent = message;
		status.hidden = false;
	}

	/**
	 * Check the fields the browser can check before making a request.
	 */
	function validate( form ) {
		var valid = true;

		[ 'name', 'message' ].forEach( function ( field ) {
			var control = form.querySelector( '[name="' + field + '"]' );

			if ( control && ! control.value.trim() ) {
				setFieldError( form, field, strings.required || '' );
				valid = false;
			}
		} );

		var email = form.querySelector( '[name="email"]' );

		if ( email ) {
			var value = email.value.trim();
			var at = value.indexOf( '@' );
			var dot = value.lastIndexOf( '.' );

			if ( ! value ) {
				setFieldError( form, 'email', strings.required || '' );
				valid = false;
			} else if ( at < 1 || dot < at + 2 || dot === value.length - 1 ) {
				setFieldError( form, 'email', strings.invalidEmail || '' );
				valid = false;
			}
		}

		return valid;
	}

	function focusFirstError( form ) {
		var invalid = form.querySelector( '[aria-invalid="true"]' );

		if ( invalid ) {
			invalid.focus();
		}
	}

	function init() {
		var form = document.querySelector( '[data-wp-chrome-contact-form]' );

		if ( ! form || ! config.endpoint ) {
			return;
		}

		var submit = form.querySelector( '[data-wp-chrome-contact-submit]' );

		var openedAt = Date.now();

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			clearErrors( form );

			if ( ! validate( form ) ) {
				focusFirstError( form );
				return;
			}

			var data = new FormData( form );
			var payload = {};

			data.forEach( function ( value, key ) {
				payload[ key ] = value;
			} );

			payload.elapsed = Math.round( ( Date.now() - openedAt ) / 1000 );

			if ( submit ) {
				submit.disabled = true;
				submit.textContent = strings.sending || '';
			}

			window
				.fetch( config.endpoint, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
					},
					body: JSON.stringify( payload ),
				} )
				.then( function ( response ) {
					return response.json().then( function ( body ) {
						return { status: response.status, body: body };
					} );
				} )
				.then( function ( result ) {
					var body = result.body || {};

					if ( body.ok ) {
						setStatus( form, true, body.message || '' );
						form.reset();
						return;
					}

					setStatus( form, false, body.message || '' );

					if ( body.errors ) {
						Object.keys( body.errors ).forEach( function ( field ) {
							setFieldError( form, field, body.errors[ field ] );
						} );

						focusFirstError( form );
					}
				} )
				.catch( function () {
					setStatus( form, false, strings.networkError || '' );
				} )
				.then( function () {
					if ( submit ) {
						submit.disabled = false;
						submit.textContent = strings.send || '';
					}
				} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
