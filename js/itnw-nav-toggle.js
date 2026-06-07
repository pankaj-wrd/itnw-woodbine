/**
 * ITNW Woodbine — mobile nav toggle
 * -------------------------------------------------------------
 * Toggles the mobile menu open/closed by adding/removing the
 * `is-open` class on .main-navigation (which the SCSS uses to
 * show the stacked panel). Keeps the hamburger's aria-expanded
 * in sync for screen-reader users, and closes the menu on Escape.
 *
 * Enqueue in functions.php alongside the other scripts:
 *   wp_enqueue_script( 'itnw-nav-toggle',
 *       get_template_directory_uri() . '/js/itnw-nav-toggle.js',
 *       array(), _S_VERSION, true );
 *
 * Vanilla JS, no jQuery.
 */
( function () {
	'use strict';

	var nav    = document.getElementById( 'site-navigation' );
	var toggle = nav ? nav.querySelector( '.menu-toggle' ) : null;

	if ( ! nav || ! toggle ) {
		return;
	}

	function closeMenu() {
		nav.classList.remove( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'false' );
	}

	function openMenu() {
		nav.classList.add( 'is-open' );
		toggle.setAttribute( 'aria-expanded', 'true' );
	}

	toggle.addEventListener( 'click', function () {
		var isOpen = nav.classList.contains( 'is-open' );
		if ( isOpen ) {
			closeMenu();
		} else {
			openMenu();
		}
	} );

	// Escape closes the menu and returns focus to the toggle.
	document.addEventListener( 'keydown', function ( event ) {
		if ( ( event.key === 'Escape' || event.key === 'Esc' )
			&& nav.classList.contains( 'is-open' ) ) {
			closeMenu();
			toggle.focus();
		}
	} );

}() );