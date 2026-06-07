<?php
/**
 * Custom nav walker for the primary menu.
 *
 * Renders top-level items that HAVE children as an accessible
 * dropdown: a real <button> toggle with aria-haspopup /
 * aria-expanded / aria-controls, followed by a <ul class="sub-menu">.
 * Items without children render as normal links. A menu item whose
 * CSS-class field contains `cta` renders as the red CONTACT button.
 *
 * This reproduces the exact markup the theme styles + the dropdown
 * JS (itnw-dropdown.js) expect, while making the menu fully editable
 * in Appearance > Menus (proper WordPress, no hardcoding).
 *
 * @package ITNW_Woodbine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ITNW_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Start a sub-menu (<ul>). We give it the id the toggle points to
	 * and the `hidden` attribute so it's closed until the JS opens it.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$submenu_id = 'capabilities-submenu'; // single dropdown on this menu
		$output .= "\n$indent<ul id=\"" . esc_attr( $submenu_id ) . "\" class=\"sub-menu\" hidden>\n";
	}

	/**
	 * End a sub-menu.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "$indent</ul>\n";
	}

	/**
	 * Start a menu item (<li> + its link or button).
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_cta    = in_array( 'cta', $classes, true ); // add "cta" in the menu item's CSS Classes field

		// Build the <li> class list.
		$li_classes = array( 'menu-item' );
		if ( $has_children ) {
			$li_classes[] = 'menu-item--has-dropdown';
		}
		if ( $is_cta ) {
			$li_classes[] = 'menu-item--cta';
		}

		$output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$url   = ! empty( $item->url ) ? $item->url : '#';

		if ( $has_children ) {
			// Accessible dropdown toggle button (top level with children).
			$output .= '<button type="button" class="dropdown-toggle" '
				. 'aria-haspopup="true" aria-expanded="false" '
				. 'aria-controls="capabilities-submenu">'
				. esc_html( $title )
				. '<span class="dropdown-toggle__icon" aria-hidden="true"></span>'
				. '</button>';
		} elseif ( $is_cta ) {
			// CONTACT button.
			$output .= '<a class="btn btn--primary" href="' . esc_url( $url ) . '">'
				. esc_html( $title ) . '</a>';
		} else {
			// Normal nav link.
			$output .= '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>';
		}
	}

	/**
	 * End a menu item.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}