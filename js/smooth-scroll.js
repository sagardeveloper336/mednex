/**
 * Lenis smooth scrolling — https://github.com/darkroomengineering/lenis
 *
 * Runs on the native document scroll (no wrapper markup required). Skipped
 * for users who asked for reduced motion, and not enqueued at all in the
 * Elementor editor/preview iframe (see mednex_is_elementor_edit_preview() in
 * functions.php).
 */
( function () {
	'use strict';

	if ( 'undefined' === typeof Lenis ) {
		return;
	}

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var lenis = new Lenis( {
			autoRaf: true,
			lerp: 0.1,
		} );

		window.mednexLenis = lenis;

		// Let in-page anchor links (e.g. "Skip to content", nav menu anchors)
		// use Lenis' own animated scroll instead of the browser's instant jump.
		document.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( 'a[href^="#"]' );

			if ( ! link || '#' === link.getAttribute( 'href' ) ) {
				return;
			}

			var target = document.querySelector( link.getAttribute( 'href' ) );

			if ( ! target ) {
				return;
			}

			event.preventDefault();
			lenis.scrollTo( target );
		} );
	} );
} )();
