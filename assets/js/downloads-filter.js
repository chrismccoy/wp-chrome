/**
 * Downloads filter.
 */

( function () {
	'use strict';

	var config = window.wpChromeDownloads || {};

	var buttons = null;
	var cards = null;
	var count = null;
	var label = null;

	/**
	 * Fill the count template with a number.
	 */
	function countText( shown ) {
		var template = config.countTemplate || '%d';

		return template.replace( '%d', String( shown ) );
	}

	/**
	 * Apply a filter to every card.
	 */
	function apply( slug, readable ) {
		var shown = 0;

		Array.prototype.forEach.call( cards, function ( card ) {
			var raw = card.getAttribute( 'data-wp-chrome-categories' ) || '';
			var slugs = raw.split( ' ' );
			var match = slug === 'all' || slugs.indexOf( slug ) !== -1;

			card.hidden = ! match;

			if ( match ) {
				shown++;
			}
		} );

		if ( count ) {
			count.textContent = countText( shown );
		}

		if ( label ) {
			label.textContent = readable;
		}

		Array.prototype.forEach.call( buttons, function ( button ) {
			var pressed =
				button.getAttribute( 'data-wp-chrome-filter' ) === slug;

			button.setAttribute( 'aria-pressed', pressed ? 'true' : 'false' );
		} );
	}

	function init() {
		buttons = document.querySelectorAll( '[data-wp-chrome-filter]' );
		cards = document.querySelectorAll( '[data-wp-chrome-categories]' );
		count = document.querySelector( '[data-wp-chrome-filter-count]' );
		label = document.querySelector( '[data-wp-chrome-filter-label]' );

		if ( ! buttons.length || ! cards.length ) {
			return;
		}

		Array.prototype.forEach.call( buttons, function ( button ) {
			button.addEventListener( 'click', function () {
				apply(
					button.getAttribute( 'data-wp-chrome-filter' ),
					button.textContent.trim()
				);
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
