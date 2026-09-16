/**
 * Repeater and media-picker behaviour for the WP Chrome metaboxes.
 */

( function () {
	'use strict';

	var strings =
		window.wpChromeAdmin && window.wpChromeAdmin.strings
			? window.wpChromeAdmin.strings
			: {};

	function setRowIndex( row, index ) {
		var controls = row.querySelectorAll( '[name], [id], [for]' );

		Array.prototype.forEach.call( controls, function ( control ) {
			[ 'name', 'id', 'for' ].forEach( function ( attribute ) {
				var value = control.getAttribute( attribute );

				if ( ! value ) {
					return;
				}

				control.setAttribute(
					attribute,
					replaceIndex( value, index )
				);
			} );
		} );
	}

	function replaceIndex( value, index ) {
		var open = value.indexOf( '[' );

		if ( open !== -1 ) {
			var close = value.indexOf( ']', open );

			if ( close !== -1 ) {
				return (
					value.slice( 0, open + 1 ) +
					index +
					value.slice( close )
				);
			}
		}

		var parts = value.split( '_' );

		for ( var i = 0; i < parts.length; i++ ) {
			if ( parts[ i ] === '__INDEX__' || isNumeric( parts[ i ] ) ) {
				parts[ i ] = String( index );
				return parts.join( '_' );
			}
		}

		return value;
	}

	function isNumeric( value ) {
		if ( value.length === 0 ) {
			return false;
		}

		for ( var i = 0; i < value.length; i++ ) {
			if ( value[ i ] < '0' || value[ i ] > '9' ) {
				return false;
			}
		}

		return true;
	}

	function reindex( repeater ) {
		var rows = repeater.querySelectorAll(
			'[data-wp-chrome-repeater-rows] > [data-wp-chrome-repeater-row]'
		);

		Array.prototype.forEach.call( rows, function ( row, index ) {
			setRowIndex( row, index );
		} );
	}

	function addRow( repeater ) {
		var template = repeater.querySelector(
			'[data-wp-chrome-repeater-template]'
		);
		var list = repeater.querySelector( '[data-wp-chrome-repeater-rows]' );

		if ( ! template || ! list ) {
			return;
		}

		var fragment = template.content.cloneNode( true );
		var row = fragment.querySelector( '[data-wp-chrome-repeater-row]' );

		if ( ! row ) {
			return;
		}

		list.appendChild( fragment );
		reindex( repeater );

		var firstControl = list.lastElementChild.querySelector(
			'input:not([type="hidden"]), textarea, select'
		);

		if ( firstControl ) {
			firstControl.focus();
		}
	}

	function removeRow( row ) {
		var repeater = row.closest( '[data-wp-chrome-repeater]' );
		var controls = row.querySelectorAll( 'input, textarea, select' );
		var hasValue = false;

		Array.prototype.forEach.call( controls, function ( control ) {
			if ( control.type === 'checkbox' ) {
				if ( control.checked ) {
					hasValue = true;
				}

				return;
			}

			if ( control.value && control.value !== '0' ) {
				hasValue = true;
			}
		} );

		if ( hasValue && strings.confirmEmpty ) {
			if ( ! window.confirm( strings.confirmEmpty ) ) {
				return;
			}
		}

		row.parentNode.removeChild( row );

		if ( repeater ) {
			reindex( repeater );
		}
	}

	function moveRow( row, direction ) {
		var repeater = row.closest( '[data-wp-chrome-repeater]' );
		var sibling =
			direction < 0
				? row.previousElementSibling
				: row.nextElementSibling;

		if ( ! sibling ) {
			return;
		}

		if ( direction < 0 ) {
			row.parentNode.insertBefore( row, sibling );
		} else {
			row.parentNode.insertBefore( sibling, row );
		}

		if ( repeater ) {
			reindex( repeater );
		}

		var handle = row.querySelector( '[data-wp-chrome-repeater-handle]' );

		if ( handle ) {
			handle.focus();
		}
	}

	function openMedia( wrapper ) {
		if ( ! window.wp || ! window.wp.media ) {
			return;
		}

		var input = wrapper.querySelector( '[data-wp-chrome-file-input]' );
		var name = wrapper.querySelector( '[data-wp-chrome-file-name]' );

		var frame = window.wp.media( {
			title: strings.selectFile || '',
			button: { text: strings.useFile || '' },
			multiple: false,
		} );

		frame.on( 'select', function () {
			var attachment = frame
				.state()
				.get( 'selection' )
				.first()
				.toJSON();

			if ( input ) {
				input.value = attachment.id;
			}

			if ( name ) {
				name.textContent = attachment.filename || attachment.title;
			}
		} );

		frame.open();
	}

	function clearMedia( wrapper ) {
		var input = wrapper.querySelector( '[data-wp-chrome-file-input]' );
		var name = wrapper.querySelector( '[data-wp-chrome-file-name]' );

		if ( input ) {
			input.value = '0';
		}

		if ( name ) {
			name.textContent = strings.noFile || '';
		}
	}

	var draggedRow = null;

	function init() {
		document.addEventListener( 'click', function ( event ) {
			var add = event.target.closest(
				'[data-wp-chrome-repeater-add]'
			);

			if ( add ) {
				event.preventDefault();
				addRow( add.closest( '[data-wp-chrome-repeater]' ) );
				return;
			}

			var remove = event.target.closest(
				'[data-wp-chrome-repeater-remove]'
			);

			if ( remove ) {
				event.preventDefault();
				removeRow(
					remove.closest( '[data-wp-chrome-repeater-row]' )
				);
				return;
			}

			var select = event.target.closest(
				'[data-wp-chrome-file-select]'
			);

			if ( select ) {
				event.preventDefault();
				openMedia( select.closest( '[data-wp-chrome-file]' ) );
				return;
			}

			var clear = event.target.closest( '[data-wp-chrome-file-clear]' );

			if ( clear ) {
				event.preventDefault();
				clearMedia( clear.closest( '[data-wp-chrome-file]' ) );
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			var handle = event.target.closest(
				'[data-wp-chrome-repeater-handle]'
			);

			if ( ! handle ) {
				return;
			}

			if ( event.key === 'ArrowUp' ) {
				event.preventDefault();
				moveRow(
					handle.closest( '[data-wp-chrome-repeater-row]' ),
					-1
				);
				return;
			}

			if ( event.key === 'ArrowDown' ) {
				event.preventDefault();
				moveRow(
					handle.closest( '[data-wp-chrome-repeater-row]' ),
					1
				);
			}
		} );

		document.addEventListener( 'dragstart', function ( event ) {
			var row = event.target.closest( '[data-wp-chrome-repeater-row]' );

			if ( ! row ) {
				return;
			}

			draggedRow = row;
			row.setAttribute( 'data-dragging', 'true' );

			if ( event.dataTransfer ) {
				event.dataTransfer.effectAllowed = 'move';
				event.dataTransfer.setData( 'text/plain', '' );
			}
		} );

		document.addEventListener( 'dragover', function ( event ) {
			if ( ! draggedRow ) {
				return;
			}

			var row = event.target.closest( '[data-wp-chrome-repeater-row]' );

			if ( ! row || row === draggedRow ) {
				return;
			}

			if ( row.parentNode !== draggedRow.parentNode ) {
				return;
			}

			event.preventDefault();
			row.setAttribute( 'data-dropzone', 'true' );
		} );

		document.addEventListener( 'dragleave', function ( event ) {
			var row = event.target.closest( '[data-wp-chrome-repeater-row]' );

			if ( row ) {
				row.removeAttribute( 'data-dropzone' );
			}
		} );

		document.addEventListener( 'drop', function ( event ) {
			if ( ! draggedRow ) {
				return;
			}

			var row = event.target.closest( '[data-wp-chrome-repeater-row]' );

			if ( ! row || row === draggedRow ) {
				return;
			}

			if ( row.parentNode !== draggedRow.parentNode ) {
				return;
			}

			event.preventDefault();
			row.removeAttribute( 'data-dropzone' );

			var rows = Array.prototype.slice.call( row.parentNode.children );
			var from = rows.indexOf( draggedRow );
			var to = rows.indexOf( row );

			if ( from < to ) {
				row.parentNode.insertBefore( draggedRow, row.nextSibling );
			} else {
				row.parentNode.insertBefore( draggedRow, row );
			}

			reindex( draggedRow.closest( '[data-wp-chrome-repeater]' ) );
		} );

		document.addEventListener( 'dragend', function () {
			if ( draggedRow ) {
				draggedRow.removeAttribute( 'data-dragging' );
				draggedRow = null;
			}

			var zones = document.querySelectorAll( '[data-dropzone]' );

			Array.prototype.forEach.call( zones, function ( zone ) {
				zone.removeAttribute( 'data-dropzone' );
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
