/**
 * ITNW Woodbine — accessible dropdown
 * -------------------------------------------------------------
 * Makes the CAPABILITIES dropdown keyboard- and screen-reader-
 * friendly:
 *   - Click / Enter / Space toggles the submenu
 *   - aria-expanded reflects state; [hidden] shows/hides the list
 *   - Escape closes and returns focus to the toggle button
 *   - Clicking outside closes any open dropdown
 *
 * Enqueued in functions.php (see itnw_woodbine_scripts additions).
 * Vanilla JS, no jQuery dependency.
 */
( function () {
	'use strict';

	var toggles = document.querySelectorAll( '.dropdown-toggle' );

	if ( ! toggles.length ) {
		return;
	}

	/**
	 * Close a single dropdown.
	 * @param {HTMLElement} toggle The dropdown button.
	 */
	function closeDropdown( toggle ) {
		var submenu = document.getElementById(
			toggle.getAttribute( 'aria-controls' )
		);
		toggle.setAttribute( 'aria-expanded', 'false' );
		if ( submenu ) {
			submenu.hidden = true;
		}
	}

	/**
	 * Open a single dropdown.
	 * @param {HTMLElement} toggle The dropdown button.
	 */
	function openDropdown( toggle ) {
		var submenu = document.getElementById(
			toggle.getAttribute( 'aria-controls' )
		);
		toggle.setAttribute( 'aria-expanded', 'true' );
		if ( submenu ) {
			submenu.hidden = false;
		}
	}

	/** Close every dropdown on the page. */
	function closeAll() {
		toggles.forEach( function ( toggle ) {
			closeDropdown( toggle );
		} );
	}

	toggles.forEach( function ( toggle ) {

		// Toggle on click (covers mouse + keyboard Enter/Space on a button).
		toggle.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			var isOpen = toggle.getAttribute( 'aria-expanded' ) === 'true';
			closeAll();
			if ( ! isOpen ) {
				openDropdown( toggle );
			}
		} );

		// Escape closes and returns focus to the toggle.
		toggle.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' || event.key === 'Esc' ) {
				closeDropdown( toggle );
				toggle.focus();
			}
		} );
	} );

	// Escape anywhere inside an open submenu closes it.
	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' || event.key === 'Esc' ) {
			closeAll();
		}
	} );

	// Click outside any dropdown closes all.
	document.addEventListener( 'click', function ( event ) {
		if ( ! event.target.closest( '.menu-item--has-dropdown' ) ) {
			closeAll();
		}
	} );

}() );