/**
 * Mobile navigation.
 */

( function () {
	'use strict';

	var FOCUSABLE =
		'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

	var toggle = null;
	var panel = null;
	var openIcon = null;
	var closeIcon = null;

	function isOpen() {
		return toggle.getAttribute( 'aria-expanded' ) === 'true';
	}

	function setOpen( open, returnFocus ) {
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		panel.setAttribute( 'data-open', open ? 'true' : 'false' );

		if ( openIcon ) {
			openIcon.hidden = open;
		}

		if ( closeIcon ) {
			closeIcon.hidden = ! open;
		}

		if ( open ) {
			var first = panel.querySelector( FOCUSABLE );

			if ( first ) {
				first.focus();
			}

			return;
		}

		if ( returnFocus ) {
			toggle.focus();
		}
	}

	function trapFocus( event ) {
		var focusable = panel.querySelectorAll( FOCUSABLE );

		if ( ! focusable.length ) {
			return;
		}

		var first = focusable[ 0 ];
		var last = focusable[ focusable.length - 1 ];

		if ( event.shiftKey && document.activeElement === first ) {
			event.preventDefault();
			last.focus();
			return;
		}

		if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	}

	function init() {
		toggle = document.querySelector( '[data-wp-chrome-nav-toggle]' );
		panel = document.querySelector( '[data-wp-chrome-nav-panel]' );

		if ( ! toggle || ! panel ) {
			return;
		}

		openIcon = toggle.querySelector( '[data-wp-chrome-nav-open-icon]' );
		closeIcon = toggle.querySelector( '[data-wp-chrome-nav-close-icon]' );

		toggle.addEventListener( 'click', function () {
			setOpen( ! isOpen(), false );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( ! isOpen() ) {
				return;
			}

			if ( event.key === 'Escape' ) {
				event.preventDefault();
				setOpen( false, true );
				return;
			}

			if ( event.key === 'Tab' ) {
				trapFocus( event );
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! isOpen() ) {
				return;
			}

			if ( panel.contains( event.target ) || toggle.contains( event.target ) ) {
				return;
			}

			setOpen( false, false );
		} );

		if ( window.matchMedia ) {
			var desktop = window.matchMedia( '(min-width: 768px)' );

			var onChange = function ( event ) {
				if ( event.matches && isOpen() ) {
					setOpen( false, false );
				}
			};

			if ( typeof desktop.addEventListener === 'function' ) {
				desktop.addEventListener( 'change', onChange );
			} else if ( typeof desktop.addListener === 'function' ) {
				desktop.addListener( onChange );
			}
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
