/**
 * Mednex Header/Footer Builder Elements — toggle behavior.
 *
 * Shared by the Navigation, Mobile Menu, and Search Toggle Elementor widgets
 * (inc/elementor/header-footer/navigation-element.php,
 * inc/elementor/header-footer/mobile-menu-element.php,
 * inc/elementor/header-footer/search-element.php). Uses event delegation
 * on `document` so it keeps working after Elementor re-renders a widget's
 * markup (editor AJAX preview), without needing to re-bind listeners.
 *
 * The Navigation widget's off-canvas panel (.mednex-hf-nav) and the Mobile
 * Menu widget's panel (.mednex-hf-mobile-menu-panel) share the same
 * open/close mechanics below — both use the `is-open` state class and an
 * `aria-controls` link back to their toggle button, so one set of
 * open/close helpers covers both.
 */
( function () {
	'use strict';

	var PANEL_SELECTOR = '.mednex-hf-mobile-menu-panel.is-open, .mednex-hf-search-panel.is-open, .mednex-hf-nav.is-open';
	var OVERLAY_SELECTOR = '.mednex-hf-mobile-menu-overlay, .pt_nav-overlay';
	var MOBILE_QUERY = '(max-width: 1200px)';

	/**
	 * Close every open mobile-menu panel/overlay and search panel except
	 * ones explicitly excluded (e.g. the one just toggled open).
	 *
	 * @param {HTMLElement|null} exceptPanel Panel element to leave untouched.
	 */
	function closeAllExcept( exceptPanel ) {
		document.querySelectorAll( PANEL_SELECTOR ).forEach( function ( panel ) {
			if ( panel === exceptPanel ) {
				return;
			}
			closePanel( panel );
		} );
	}

	/**
	 * @param {HTMLElement} panel
	 */
	function closePanel( panel ) {
		panel.classList.remove( 'is-open' );

		var toggle = document.querySelector( '[aria-controls="' + panel.id + '"]' );
		if ( toggle ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
		}

		var overlay = panel.parentElement ? panel.parentElement.querySelector( OVERLAY_SELECTOR ) : null;
		if ( overlay ) {
			overlay.classList.remove( 'is-open' );
		}
	}

	/**
	 * @param {HTMLElement} panel
	 */
	function openPanel( panel ) {
		closeAllExcept( panel );
		panel.classList.add( 'is-open' );

		var toggle = document.querySelector( '[aria-controls="' + panel.id + '"]' );
		if ( toggle ) {
			toggle.setAttribute( 'aria-expanded', 'true' );
		}

		var overlay = panel.parentElement ? panel.parentElement.querySelector( OVERLAY_SELECTOR ) : null;
		if ( overlay ) {
			overlay.classList.add( 'is-open' );
		}
	}

	/**
	 * Open/close a single accordion submenu, closing any open sibling
	 * submenu at the same level first (only one open per level, matching
	 * the reference site's mobile menu behavior).
	 *
	 * @param {HTMLElement} toggle .pt_submenu-toggle element.
	 */
	function toggleSubmenu( toggle ) {
		var submenu = toggle.nextElementSibling;
		if ( ! submenu ) {
			return;
		}

		var isOpen = submenu.classList.contains( 'pt_submenu-open' );
		var parentList = toggle.parentElement.parentElement;

		if ( parentList ) {
			parentList.querySelectorAll( ':scope > li > .sub-menu.pt_submenu-open' ).forEach( function ( openSubmenu ) {
				if ( openSubmenu === submenu ) {
					return;
				}
				openSubmenu.classList.remove( 'pt_submenu-open' );
				var sibling = openSubmenu.previousElementSibling;
				if ( sibling && sibling.classList.contains( 'pt_submenu-toggle' ) ) {
					sibling.classList.remove( 'pt_submenu-toggle-open' );
				}
			} );
		}

		submenu.classList.toggle( 'pt_submenu-open', ! isOpen );
		toggle.classList.toggle( 'pt_submenu-toggle-open', ! isOpen );
	}

	/**
	 * Insert (≤1200px) or remove (>1200px) the accordion toggle icon
	 * before every submenu in the off-canvas nav and mobile menu panels.
	 */
	function syncSubmenuToggles() {
		var submenus = document.querySelectorAll( '.mednex-hf-nav-menu .sub-menu, .mednex-hf-mobile-menu-list .sub-menu' );

		if ( window.matchMedia( MOBILE_QUERY ).matches ) {
			submenus.forEach( function ( submenu ) {
				var previous = submenu.previousElementSibling;
				if ( previous && previous.classList.contains( 'pt_submenu-toggle' ) ) {
					return;
				}
				var toggle = document.createElement( 'span' );
				toggle.className = 'pt_submenu-toggle';
				toggle.setAttribute( 'aria-hidden', 'true' );
				submenu.parentNode.insertBefore( toggle, submenu );
			} );
		} else {
			document.querySelectorAll( '.pt_submenu-toggle' ).forEach( function ( toggle ) {
				toggle.remove();
			} );
			submenus.forEach( function ( submenu ) {
				submenu.classList.remove( 'pt_submenu-open' );
			} );
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var mobileToggle = event.target.closest( '.mednex-hf-mobile-menu-toggle, .mednex-hf-search-toggle, .pt_nav-toggle' );
		if ( mobileToggle ) {
			var panel = document.getElementById( mobileToggle.getAttribute( 'aria-controls' ) );
			if ( panel ) {
				if ( panel.classList.contains( 'is-open' ) ) {
					closePanel( panel );
				} else {
					openPanel( panel );
				}
			}
			return;
		}

		var closeButton = event.target.closest( '.mednex-hf-mobile-menu-close, .mednex-hf-search-close, .pt_nav-close' );
		if ( closeButton ) {
			var ownerPanel = closeButton.closest( '.mednex-hf-mobile-menu-panel, .mednex-hf-search-panel' ) || document.querySelector( '.mednex-hf-nav.is-open' );
			if ( ownerPanel ) {
				closePanel( ownerPanel );
			}
			return;
		}

		if ( event.target.classList.contains( 'mednex-hf-mobile-menu-overlay' ) || event.target.classList.contains( 'pt_nav-overlay' ) ) {
			var openPanelEl = document.querySelector( '.mednex-hf-mobile-menu-panel.is-open, .mednex-hf-nav.is-open' );
			if ( openPanelEl ) {
				closePanel( openPanelEl );
			}
			return;
		}

		var submenuToggle = event.target.closest( '.pt_submenu-toggle' );
		if ( submenuToggle ) {
			event.preventDefault();
			toggleSubmenu( submenuToggle );
			return;
		}

		// On mobile, a parent menu link with no real destination (href="#")
		// opens/closes its submenu instead of doing nothing.
		var menuLink = event.target.closest( '.mednex-hf-nav-menu a, .mednex-hf-mobile-menu-list a' );
		if ( menuLink && window.matchMedia( MOBILE_QUERY ).matches ) {
			var href = menuLink.getAttribute( 'href' );
			if ( '#' === href || '' === href ) {
				var linkToggle = menuLink.parentElement ? menuLink.parentElement.querySelector( ':scope > .pt_submenu-toggle' ) : null;
				if ( linkToggle ) {
					event.preventDefault();
					toggleSubmenu( linkToggle );
					return;
				}
			}
		}

		// Click outside an open search panel closes it.
		var openSearchPanel = document.querySelector( '.mednex-hf-search-panel.is-open' );
		if ( openSearchPanel && ! openSearchPanel.contains( event.target ) && ! event.target.closest( '.mednex-hf-search-toggle' ) ) {
			closePanel( openSearchPanel );
		}
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}
		closeAllExcept( null );
	} );

	syncSubmenuToggles();
	window.matchMedia( MOBILE_QUERY ).addEventListener( 'change', syncSubmenuToggles );
} )();
