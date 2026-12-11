/**
 * Mednex Elementor Widgets — Core script.
 *
 * Single global script for every Mednex Elementor widget. Widgets never
 * ship their own JavaScript — they only render markup with data
 * attributes, and this file turns any `.mednex-swiper` element into a
 * configured Swiper instance. Adding a future carousel widget requires
 * no new JS as long as it follows the same data-attribute contract.
 */
( function () {
	'use strict';

	/**
	 * Read and JSON-parse a data attribute, falling back safely.
	 *
	 * @param {HTMLElement} el       Element to read from.
	 * @param {string}      attr     Attribute name.
	 * @param {*}           fallback Value to use if missing/invalid.
	 * @return {*}
	 */
	function parseJSONAttr( el, attr, fallback ) {
		var raw = el.getAttribute( attr );

		if ( ! raw ) {
			return fallback;
		}

		try {
			return JSON.parse( raw );
		} catch ( error ) {
			return fallback;
		}
	}

	/**
	 * Build a Swiper config object purely from an element's data attributes.
	 *
	 * @param {HTMLElement} el Slider root element (`.mednex-swiper`).
	 * @return {Object}
	 */
	function buildSwiperConfig( el ) {
		var pagination = el.getAttribute( 'data-pagination' ) || 'none';
		var hasNavigation = 'true' === el.getAttribute( 'data-navigation' );

		var config = {
			slidesPerView: parseInt( el.getAttribute( 'data-slides-per-view' ), 10 ) || 1,
			spaceBetween: parseInt( el.getAttribute( 'data-space-between' ), 10 ) || 0,
			speed: parseInt( el.getAttribute( 'data-speed' ), 10 ) || 600,
			loop: 'true' === el.getAttribute( 'data-loop' ),
			autoplay: parseJSONAttr( el, 'data-autoplay', false ),
			breakpoints: parseJSONAttr( el, 'data-breakpoints', {} ),
		};

		if ( hasNavigation ) {
			config.navigation = {
				nextEl: el.querySelector( '.swiper-button-next' ),
				prevEl: el.querySelector( '.swiper-button-prev' ),
			};
		}

		if ( 'none' !== pagination ) {
			config.pagination = {
				el: el.querySelector( '.swiper-pagination' ),
				type: pagination,
				clickable: true,
			};
		}

		return config;
	}

	/**
	 * Data attributes that fully determine a `.mednex-swiper` element's Swiper
	 * config. Joined into a fingerprint so re-scans can tell "this element's
	 * markup was replaced with different settings" apart from "this element
	 * is unchanged but the DOM around it moved," and skip needless rebuilds.
	 */
	var CONFIG_ATTRS = [
		'data-slides-per-view', 'data-space-between', 'data-speed', 'data-loop',
		'data-navigation', 'data-pagination', 'data-autoplay', 'data-breakpoints',
	];

	function getConfigFingerprint( el ) {
		return CONFIG_ATTRS.map( function ( attr ) {
			return el.getAttribute( attr );
		} ).join( '|' );
	}

	/**
	 * Initialize a single `.mednex-swiper` element, skipping it if it already
	 * has a live Swiper instance built from the exact same config. Safe to
	 * call repeatedly — e.g. in the Elementor editor, changing a control
	 * (like a carousel's column count) re-renders the widget's HTML, and the
	 * old Swiper instance's config is stale even if Elementor ends up reusing
	 * the same DOM node rather than swapping in a new one, so the old
	 * instance is destroyed and a fresh one built from the current
	 * attributes; unrelated re-scans triggered by other page activity leave
	 * an already-current instance untouched instead of resetting it.
	 *
	 * @param {HTMLElement} el Slider root element.
	 */
	function initSwiper( el ) {
		if ( 'undefined' === typeof window.Swiper ) {
			return;
		}

		var fingerprint = getConfigFingerprint( el );

		if ( el.swiperInstance && el.dataset.mednexSwiperFingerprint === fingerprint ) {
			return;
		}

		if ( el.swiperInstance ) {
			el.swiperInstance.destroy( true, true );
		}

		el.dataset.mednexSwiperFingerprint = fingerprint;
		el.swiperInstance = new window.Swiper( el, buildSwiperConfig( el ) );
	}

	/**
	 * (Re)initialize every `.mednex-swiper` within a scope.
	 *
	 * @param {Document|HTMLElement} scope Root to search within.
	 */
	function initAllSwipers( scope ) {
		var context = scope && 'function' === typeof scope.querySelectorAll ? scope : document;

		context.querySelectorAll( '.mednex-swiper' ).forEach( initSwiper );
	}

	/**
	 * Ease-out curve used for both the counter's number and (when present)
	 * its circle progress, so the two stay visually in sync.
	 *
	 * @param {number} t Progress from 0 to 1.
	 * @return {number}
	 */
	function easeOutQuad( t ) {
		return t * ( 2 - t );
	}

	/**
	 * Run the count-up (and, for the circle style, the ring fill) for a
	 * single `[data-mednex-counter]` element, once.
	 *
	 * @param {HTMLElement} el Either `.mednex-counter-circle` (style-1) or the
	 *                         `.mednex-counter-number` span itself (style-2).
	 */
	function runCounterAnimation( el ) {
		var isCircle = el.classList.contains( 'mednex-counter-circle' );
		var numberEl = isCircle ? el.querySelector( '.mednex-counter-number' ) : el;

		if ( ! numberEl ) {
			return;
		}

		var from = parseFloat( numberEl.getAttribute( 'data-from' ) ) || 0;
		var to = parseFloat( numberEl.getAttribute( 'data-to' ) ) || 0;
		var duration = parseInt( el.getAttribute( 'data-duration' ), 10 ) || 2000;

		var circleBar = null;
		var circleLength = 0;
		var targetPercent = 0;

		if ( isCircle ) {
			circleBar = el.querySelector( '.mednex-counter-circle-bar' );
			targetPercent = Math.max( 0, Math.min( 100, parseFloat( el.getAttribute( 'data-percent' ) ) || 0 ) );

			if ( circleBar && 'function' === typeof circleBar.getTotalLength ) {
				circleLength = circleBar.getTotalLength();
				circleBar.style.strokeDasharray = circleLength;
				circleBar.style.strokeDashoffset = circleLength;
			}
		}

		var startTime = null;

		function step( timestamp ) {
			if ( null === startTime ) {
				startTime = timestamp;
			}

			var progress = Math.min( 1, ( timestamp - startTime ) / duration );
			var eased = easeOutQuad( progress );

			numberEl.textContent = Math.round( from + ( to - from ) * eased );

			if ( circleBar && circleLength ) {
				circleBar.style.strokeDashoffset = circleLength * ( 1 - ( targetPercent / 100 ) * eased );
			}

			if ( progress < 1 ) {
				window.requestAnimationFrame( step );
			}
		}

		window.requestAnimationFrame( step );
	}

	/**
	 * Wire up every not-yet-animated `[data-mednex-counter]` element in scope
	 * to run once it scrolls into view.
	 *
	 * @param {Document|HTMLElement} scope Root to search within.
	 */
	function initAllCounters( scope ) {
		var context = scope && 'function' === typeof scope.querySelectorAll ? scope : document;
		var elements = context.querySelectorAll( '[data-mednex-counter]' );

		if ( ! elements.length ) {
			return;
		}

		if ( 'undefined' === typeof IntersectionObserver ) {
			elements.forEach( function ( el ) {
				if ( ! el.dataset.mednexCounterDone ) {
					el.dataset.mednexCounterDone = 'true';
					runCounterAnimation( el );
				}
			} );
			return;
		}

		elements.forEach( function ( el ) {
			if ( el.dataset.mednexCounterObserved ) {
				return;
			}
			el.dataset.mednexCounterObserved = 'true';

			var observer = new IntersectionObserver( function ( entries, obs ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting && ! el.dataset.mednexCounterDone ) {
						el.dataset.mednexCounterDone = 'true';
						runCounterAnimation( el );
						obs.unobserve( el );
					}
				} );
			}, { threshold: 0.3 } );

			observer.observe( el );
		} );
	}

	/**
	 * Apply the field labels (placeholder + aria-label) for the currently
	 * selected unit system to a BMI calculator's weight/height inputs.
	 *
	 * @param {HTMLElement} el     `[data-mednex-bmi-calculator]` root.
	 * @param {string}      unit   'metric' or 'imperial'.
	 * @param {Object}      labels Parsed `data-field-labels` attribute.
	 */
	function applyBmiFieldLabels( el, unit, labels ) {
		var fields = labels[ unit ] || {};

		el.querySelectorAll( '.mednex-bmi-calculator-input' ).forEach( function ( input ) {
			var field = input.getAttribute( 'data-field' );
			var label = fields[ field ];

			if ( label ) {
				input.setAttribute( 'placeholder', label );
				input.setAttribute( 'aria-label', label );
			}
		} );
	}

	/**
	 * Prefill a BMI calculator's weight/height inputs with the defaults
	 * configured for the given unit system, and clear any prior result.
	 *
	 * @param {HTMLElement} el       `[data-mednex-bmi-calculator]` root.
	 * @param {string}      unit     'metric' or 'imperial'.
	 * @param {Object}      defaults Parsed `data-defaults` attribute.
	 */
	function applyBmiDefaults( el, unit, defaults ) {
		var values = defaults[ unit ] || {};

		el.querySelectorAll( '.mednex-bmi-calculator-input' ).forEach( function ( input ) {
			var field = input.getAttribute( 'data-field' );

			if ( undefined !== values[ field ] ) {
				input.value = values[ field ];
			}
		} );

		var resultEl = el.querySelector( '.mednex-bmi-calculator-result' );

		if ( resultEl ) {
			resultEl.textContent = '';
			resultEl.classList.remove( 'is-error' );
		}
	}

	/**
	 * Classify a BMI value into one of the four standard WHO weight-status
	 * bands and return its configured label.
	 *
	 * @param {number} bmi          Computed BMI value.
	 * @param {Object} statusLabels Parsed `data-status-labels` attribute.
	 * @return {string}
	 */
	function getBmiStatusLabel( bmi, statusLabels ) {
		var key = 'normal';

		if ( bmi < 18.5 ) {
			key = 'underweight';
		} else if ( bmi < 25 ) {
			key = 'normal';
		} else if ( bmi < 30 ) {
			key = 'overweight';
		} else {
			key = 'obese';
		}

		return statusLabels[ key ] || key;
	}

	// Plausible human weight/height ranges per unit system, used only to
	// catch obvious unit mistakes (e.g. typing a feet-style "5.5" into a
	// field that expects centimeters) — not medical limits. Imperial height
	// is entered as decimal feet (5.5 = 5'6"), matching the imperial weight
	// field's everyday units.
	var BMI_INPUT_RANGES = {
		metric:   { weight: [ 10, 500 ], height: [ 50, 260 ] },
		imperial: { weight: [ 20, 1100 ], height: [ 1.5, 8 ] }
	};

	/**
	 * Whether weight/height fall within a plausible human range for the
	 * given unit system. Guards against silently producing a nonsense BMI
	 * (e.g. entering feet into a centimeters field).
	 *
	 * @param {string} unit   'metric' or 'imperial'.
	 * @param {number} weight Weight value as entered.
	 * @param {number} height Height value as entered.
	 * @return {boolean}
	 */
	function isBmiInputPlausible( unit, weight, height ) {
		var range = BMI_INPUT_RANGES[ unit ] || BMI_INPUT_RANGES.metric;

		return weight >= range.weight[ 0 ] && weight <= range.weight[ 1 ] &&
			height >= range.height[ 0 ] && height <= range.height[ 1 ];
	}

	/**
	 * Read the current weight/height inputs, compute BMI for the selected
	 * unit system, and render the result (or a validation error) into a
	 * single BMI calculator instance.
	 *
	 * @param {HTMLElement} el `[data-mednex-bmi-calculator]` root.
	 */
	function calculateBmi( el ) {
		var unit = ( el.querySelector( '.mednex-bmi-calculator-units input:checked' ) || {} ).value || el.getAttribute( 'data-default-unit' ) || 'metric';
		var weightInput = el.querySelector( '.mednex-bmi-calculator-input[data-field="weight"]' );
		var heightInput = el.querySelector( '.mednex-bmi-calculator-input[data-field="height"]' );
		var resultEl = el.querySelector( '.mednex-bmi-calculator-result' );

		if ( ! weightInput || ! heightInput || ! resultEl ) {
			return;
		}

		var weight = parseFloat( weightInput.value );
		var height = parseFloat( heightInput.value );

		if ( ! ( weight > 0 ) || ! ( height > 0 ) || ! isBmiInputPlausible( unit, weight, height ) ) {
			resultEl.textContent = el.getAttribute( 'data-error-message' ) || 'Please enter a valid weight and height.';
			resultEl.classList.add( 'is-error' );
			return;
		}

		// Imperial height is decimal feet (5.5 = 5'6") — convert to inches
		// for the standard 703 * lb / in² formula.
		var bmi = 'imperial' === unit ? ( 703 * weight ) / Math.pow( height * 12, 2 ) : weight / Math.pow( height / 100, 2 );

		if ( ! isFinite( bmi ) ) {
			resultEl.textContent = el.getAttribute( 'data-error-message' ) || 'Please enter a valid weight and height.';
			resultEl.classList.add( 'is-error' );
			return;
		}

		var statusLabels = parseJSONAttr( el, 'data-status-labels', {} );
		var template = el.getAttribute( 'data-result-template' ) || 'Your BMI is: {bmi} and weight status is: {status}';

		resultEl.classList.remove( 'is-error' );
		resultEl.textContent = template
			.replace( '{bmi}', bmi.toFixed( 1 ) )
			.replace( '{status}', getBmiStatusLabel( bmi, statusLabels ) );
	}

	/**
	 * Wire up every not-yet-initialized `[data-mednex-bmi-calculator]` element
	 * in scope: unit toggle (relabels/prefills inputs) and the Calculate
	 * button (computes and displays the result). Purely client-side — no
	 * network request or page reload involved.
	 *
	 * @param {Document|HTMLElement} scope Root to search within.
	 */
	function initAllBmiCalculators( scope ) {
		var context = scope && 'function' === typeof scope.querySelectorAll ? scope : document;

		context.querySelectorAll( '[data-mednex-bmi-calculator]' ).forEach( function ( el ) {
			if ( el.dataset.mednexBmiInit ) {
				return;
			}
			el.dataset.mednexBmiInit = 'true';

			var labels = parseJSONAttr( el, 'data-field-labels', {} );
			var defaults = parseJSONAttr( el, 'data-defaults', {} );

			el.querySelectorAll( '.mednex-bmi-calculator-units input[type="radio"]' ).forEach( function ( radio ) {
				radio.addEventListener( 'change', function () {
					applyBmiFieldLabels( el, radio.value, labels );
					applyBmiDefaults( el, radio.value, defaults );
				} );
			} );

			var button = el.querySelector( '.mednex-bmi-calculator-btn' );

			if ( button ) {
				button.addEventListener( 'click', function () {
					calculateBmi( el );
				} );
			}
		} );
	}

	/**
	 * Split a `.mednex-anim-heading` element's text into one
	 * `.mednex-anim-word > .mednex-anim-word-inner` pair per word, so the CSS can
	 * animate/color each word independently instead of the heading as one
	 * block. Only text nodes are touched — any child elements the Heading
	 * control's allowed HTML lets through (e.g. `<br>`, `<strong>`) are left
	 * in place and keep whatever words they contain. Idempotent: safe to
	 * call repeatedly, runs once per element.
	 *
	 * Also stamps each word-inner with a staggered `transition-delay` (used
	 * by styles 2-5) based on its reading-order index; style 6 clears this
	 * back off since it stages its own reveal from live scroll progress.
	 *
	 * @param {HTMLElement} el Heading element to split in place.
	 * @return {HTMLElement[]} The element's `.mednex-anim-word-inner` spans, in order.
	 */
	function splitHeadingWords( el ) {
		if ( ! el.dataset.mednexAnimSplit ) {
			el.dataset.mednexAnimSplit = 'true';

			var walker = document.createTreeWalker( el, NodeFilter.SHOW_TEXT, null, false );
			var textNodes = [];
			var node;

			while ( ( node = walker.nextNode() ) ) {
				textNodes.push( node );
			}

			textNodes.forEach( function ( textNode ) {
				var parts = textNode.textContent.split( /(\s+)/ ).filter( function ( part ) {
					return part.length > 0;
				} );
				var fragment = document.createDocumentFragment();

				parts.forEach( function ( part ) {
					if ( /^\s+$/.test( part ) ) {
						fragment.appendChild( document.createTextNode( part ) );
						return;
					}

					var word = document.createElement( 'span' );
					word.className = 'mednex-anim-word';

					var inner = document.createElement( 'span' );
					inner.className = 'mednex-anim-word-inner';
					inner.textContent = part;

					word.appendChild( inner );
					fragment.appendChild( word );
				} );

				textNode.parentNode.replaceChild( fragment, textNode );
			} );
		}

		var inners = Array.prototype.slice.call( el.querySelectorAll( '.mednex-anim-word-inner' ) );

		inners.forEach( function ( inner, index ) {
			inner.style.transitionDelay = Math.min( index * 45, 500 ) + 'ms';
		} );

		return inners;
	}

	/**
	 * Wire up every not-yet-observed `.mednex-anim-heading.mednex-anim-style-{2-5}`
	 * element in scope: split its text into words, then add `.mednex-anim-in`
	 * (which the CSS transitions each word-inner off of, staggered by the
	 * per-word transition-delay from splitHeadingWords()) the first time it
	 * scrolls into view. Runs once per element.
	 *
	 * @param {Document|HTMLElement} scope Root to search within.
	 */
	function initHeadingAnimations( scope ) {
		var context = scope && 'function' === typeof scope.querySelectorAll ? scope : document;
		var elements = context.querySelectorAll( '.mednex-anim-heading:not(.mednex-anim-style-6)' );

		if ( ! elements.length ) {
			return;
		}

		elements.forEach( function ( el ) {
			splitHeadingWords( el );
		} );

		if ( 'undefined' === typeof IntersectionObserver ) {
			elements.forEach( function ( el ) {
				el.classList.add( 'mednex-anim-in' );
			} );
			return;
		}

		elements.forEach( function ( el ) {
			if ( el.dataset.mednexAnimObserved ) {
				return;
			}
			el.dataset.mednexAnimObserved = 'true';

			var observer = new IntersectionObserver( function ( entries, obs ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'mednex-anim-in' );
						obs.unobserve( entry.target );
					}
				} );
			}, { threshold: 0.2 } );

			observer.observe( el );
		} );
	}

	/**
	 * Style 6 ("On Scroll Color Change") headings: split into words, then
	 * continuously toggle `.is-active` on each word as the heading's scroll
	 * progress (0-1, based on its position in the viewport) crosses that
	 * word's reading-order threshold — so the line fills in solid color word
	 * by word as the page scrolls, instead of firing once. Progress reaches
	 * 0 as the heading's top enters the viewport from the bottom and 1 once
	 * its bottom has scrolled above the top.
	 *
	 * @param {Document|HTMLElement} scope Root to search within.
	 */
	var scrollColorHeadings = [];

	function collectScrollColorHeadings( scope ) {
		var context = scope && 'function' === typeof scope.querySelectorAll ? scope : document;

		context.querySelectorAll( '.mednex-anim-style-6' ).forEach( function ( el ) {
			if ( scrollColorHeadings.indexOf( el ) === -1 ) {
				el.mednexWords = splitHeadingWords( el );
				// Style 6 stages its own reveal from live scroll progress
				// (below) rather than the styles 2-5 stagger delay.
				el.mednexWords.forEach( function ( word ) {
					word.style.transitionDelay = '';
				} );
				scrollColorHeadings.push( el );
			}
		} );
	}

	function updateScrollColorHeadings() {
		if ( ! scrollColorHeadings.length ) {
			return;
		}

		var viewportHeight = window.innerHeight || document.documentElement.clientHeight;

		scrollColorHeadings.forEach( function ( el ) {
			var rect = el.getBoundingClientRect();
			var range = viewportHeight + rect.height;
			var progress = range ? ( viewportHeight - rect.top ) / range : 0;

			progress = Math.max( 0, Math.min( 1, progress ) );

			var words = el.mednexWords || [];
			var count = words.length;

			words.forEach( function ( word, index ) {
				var threshold = count > 1 ? index / ( count - 1 ) : 0;

				word.classList.toggle( 'is-active', progress >= threshold );
			} );
		} );
	}

	/**
	 * Scroll Text Animation elements (`[data-mednex-scroll-text]`): each word
	 * gets `.is-active` when the block's scroll progress (0-1, based on its
	 * position in the viewport) passes that word's reading-order threshold.
	 * Reverses on scroll up because it reads live progress instead of firing
	 * once. The words are already split server side, so this only toggles a
	 * class per word — the colors and the dim opacity come from the widget's
	 * Elementor controls.
	 *
	 * @param {Document|HTMLElement} scope Root to search within.
	 */
	var scrollTextBlocks = [];

	function collectScrollTextBlocks( scope ) {
		var context = scope && 'function' === typeof scope.querySelectorAll ? scope : document;
		var reduced = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		context.querySelectorAll( '[data-mednex-scroll-text]' ).forEach( function ( el ) {
			if ( el.dataset.mednexScrollTextInit ) {
				return;
			}
			el.dataset.mednexScrollTextInit = 'true';
			el.mednexWords = Array.prototype.slice.call( el.querySelectorAll( '.mednex-scroll-text-word-inner' ) );

			if ( reduced ) {
				el.mednexWords.forEach( function ( word ) {
					word.classList.add( 'is-active' );
				} );
				return;
			}

			scrollTextBlocks.push( el );
		} );
	}

	function updateScrollTextBlocks() {
		if ( ! scrollTextBlocks.length ) {
			return;
		}

		var viewportHeight = window.innerHeight || document.documentElement.clientHeight;

		scrollTextBlocks.forEach( function ( el ) {
			var rect = el.getBoundingClientRect();
			var extra = ( parseFloat( el.dataset.mednexScrollRange ) || 0 ) / 100 * viewportHeight;
			var range = viewportHeight + rect.height + extra;
			var progress = range ? ( viewportHeight - rect.top ) / range : 0;

			progress = Math.max( 0, Math.min( 1, progress ) );

			var count = el.mednexWords.length;

			el.mednexWords.forEach( function ( word, index ) {
				var threshold = count > 1 ? index / ( count - 1 ) : 0;

				word.classList.toggle( 'is-active', progress >= threshold );
			} );
		} );
	}

	var scrollColorTicking = false;

	function requestScrollUpdate() {
		if ( scrollColorTicking ) {
			return;
		}
		scrollColorTicking = true;
		window.requestAnimationFrame( function () {
			scrollColorTicking = false;
			updateScrollColorHeadings();
			updateScrollTextBlocks();
		} );
	}

	function initScrollColorHeadings( scope ) {
		collectScrollColorHeadings( scope );
		updateScrollColorHeadings();
	}

	function initScrollTextAnimations( scope ) {
		collectScrollTextBlocks( scope );
		updateScrollTextBlocks();
	}

	window.addEventListener( 'scroll', requestScrollUpdate, { passive: true } );
	window.addEventListener( 'resize', requestScrollUpdate );

	document.addEventListener( 'DOMContentLoaded', function () {
		initAllSwipers( document );
		initAllCounters( document );
		initAllBmiCalculators( document );
		initHeadingAnimations( document );
		initScrollColorHeadings( document );
		initScrollTextAnimations( document );
	} );

	// Re-initialize inside the Elementor editor whenever a widget is added,
	// edited, or its controls change (e.g. a `render_type: 'template'`
	// control triggers a fresh server-side render of the widget's HTML).
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function ( $scope ) {
			var scopeEl = $scope && $scope[ 0 ] ? $scope[ 0 ] : document;
			initAllSwipers( scopeEl );
			initAllCounters( scopeEl );
			initAllBmiCalculators( scopeEl );
			initHeadingAnimations( scopeEl );
			initScrollColorHeadings( scopeEl );
			initScrollTextAnimations( scopeEl );
		} );
	}

	// Fallback safety net for the Elementor editor: widget content there is
	// injected by an async AJAX re-render whose completion doesn't reliably
	// reach this script via the `element_ready` hook above (the preview
	// iframe and the editor's own widget-view lifecycle don't always agree
	// on timing). A MutationObserver reacts to the actual DOM change instead
	// of a cross-frame event, so it catches every case the hook misses —
	// the fingerprint check above keeps it a no-op for unrelated mutations.
	if ( 'undefined' !== typeof MutationObserver ) {
		var rescanScheduled = false;

		var observer = new MutationObserver( function () {
			if ( rescanScheduled ) {
				return;
			}
			rescanScheduled = true;
			setTimeout( function () {
				rescanScheduled = false;
				initAllSwipers( document );
				initAllCounters( document );
				initAllBmiCalculators( document );
				initHeadingAnimations( document );
				initScrollColorHeadings( document );
				initScrollTextAnimations( document );
			}, 150 );
		} );

		document.addEventListener( 'DOMContentLoaded', function () {
			observer.observe( document.body, { childList: true, subtree: true } );
		} );
	}
} )();


var pt_sticky_header = function() {
	if( jQuery('.pt-ele-sticky-header-template, .pt-ele-mobile-header-template').length > 0 ){
		if( ! jQuery('body').hasClass('pt-header-footer-template-default') ){
			// Mobile header clone and sticky class
			if( jQuery('.pt-ele-mobile-header-template').length > 0 ){
				jQuery('.pt-ele-mobile-header-template').contents().clone().appendTo('.pbm-addons-template-type-sticky-header');
			}
			var stickyHeader	= jQuery('.pt-ele-sticky-header-template, .pt-ele-mobile-header-template');
			var lastScrollTop	= 0;
			var headerHeight	= 600;
			jQuery(window).on('scroll', function () {
				var scrollTop		= jQuery(this).scrollTop();
				var isScrollingUp	= scrollTop < lastScrollTop;
				// Show sticky header when scrolling up and header is out of view
				if (isScrollingUp && scrollTop > headerHeight) {
					stickyHeader.removeClass('pt-hide-header-animation').addClass('pt-show-header-animation');
				} else {
					stickyHeader.removeClass('pt-show-header-animation').addClass('pt-hide-header-animation');
				}
				lastScrollTop = scrollTop;
			});
			pt_sticky_adminbar_spacing();
		}
	}
}
var pt_sticky_adminbar_spacing = function() {
	if( jQuery('#wpadminbar').length ) {
		if( jQuery(window).width() > 600 ){
			jQuery('.pt-ele-sticky-header-template, .pbm-addons-template-type-sticky-header').css('top', jQuery('#wpadminbar').outerHeight() + 'px');
		} else {
			jQuery('.pt-ele-sticky-header-template, .pbm-addons-template-type-sticky-header').css('top', '0');
		}
	}
}

var pt_thia_sticky = function() {
	// if( window.elementorFrontend && window.elementorFrontend.isEditMode && window.elementorFrontend.isEditMode() ){
	// 	return;
	// }
	if(typeof jQuery.fn.theiaStickySidebar == "function"){
		jQuery('.pt-sticky-column').theiaStickySidebar({
			additionalMarginTop: 100
		});
		jQuery('.pt-sticky-sidebar').theiaStickySidebar({
			additionalMarginTop: 80
		});
	}
}

function pt_image_animation() {
	var $boxes = jQuery('.pt-animation-style1, .pt-animation-style2, .pt-animation-style3, .pt-animation-style4, .pt-animation-style5, .pt-animation-style6, .pt-animation-style7');

	function pt_check_image_animation() {
		var windowHeight = jQuery(window).height();
		var scrollTop = jQuery(window).scrollTop();

		$boxes.each(function() {
			var $box = jQuery(this);
			if ( $box.hasClass('active') ) {
				return;
			}
			var boxTop = $box.offset().top;
			if ( boxTop - scrollTop < windowHeight * 0.7 ) {
				$box.addClass('active');
			}
		});

		if ( $boxes.length === $boxes.filter('.active').length ) {
			jQuery(window).off('scroll.ptImageAnimation resize.ptImageAnimation');
		}
	}

	pt_check_image_animation();
	jQuery(window).on('scroll.ptImageAnimation resize.ptImageAnimation', pt_check_image_animation);
}

// On resize
jQuery(window).resize(function() {
	pt_sticky_adminbar_spacing();
});

// on ready
jQuery(document).ready(function() {
	pt_sticky_header();
	pt_thia_sticky();
	pt_image_animation();
});