/**
 * Scroll reveal.
 */

( function () {
	'use strict';

	/**
	 * Reveal every item at once, with no animation.
	 */
	function revealAll() {
		var targets = document.querySelectorAll( '.reveal' );

		Array.prototype.forEach.call( targets, function ( target ) {
			target.classList.add( 'is-visible' );
		} );
	}

	function init() {
		var prefersReducedMotion =
			window.matchMedia &&
			window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		if ( prefersReducedMotion || ! ( 'IntersectionObserver' in window ) ) {
			revealAll();
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) {
						return;
					}

					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				} );
			},
			{ threshold: 0.1 }
		);

		var targets = document.querySelectorAll( '.reveal:not(.is-visible)' );

		Array.prototype.forEach.call( targets, function ( target ) {
			observer.observe( target );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
