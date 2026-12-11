/**
 * File sticky-header.js.
 *
 * Reveals the "Sticky Header" template (header.php: .pt-ele-sticky-header-template)
 * once the page scrolls past the primary header's height, and hides it again
 * near the top. No-ops entirely when no Sticky Header template is assigned,
 * since that element won't be in the page at all.
 */
( function () {
	'use strict';

	var stickyHeader = document.querySelector( '.pt-ele-sticky-header-template' );

	if ( ! stickyHeader ) {
		return;
	}

	var primaryHeader = document.querySelector( '.pt-ele-header-template' );
	var threshold = primaryHeader ? primaryHeader.offsetHeight : 100;
	var isVisible = false;

	function updateStickyHeader() {
		var shouldShow = window.scrollY > threshold;

		if ( shouldShow === isVisible ) {
			return;
		}

		isVisible = shouldShow;
		stickyHeader.classList.toggle( 'pt-show-header-animation', shouldShow );
		stickyHeader.classList.toggle( 'pt-hide-header-animation', ! shouldShow );
	}

	window.addEventListener( 'scroll', updateStickyHeader, { passive: true } );
	updateStickyHeader();
}() );
