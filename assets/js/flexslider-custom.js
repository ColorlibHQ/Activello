/**
 * Featured posts. FlexSlider provides the fade, swipe and height calculations.
 * Keep automatic rotation under one controller so a tab change cannot undo Pause.
 */
( function ( $ ) {
	'use strict';

	function setup( element ) {
		var motion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		var labels = window.activelloSlider || {};
		var playing = ! motion.matches && ! element[0].contains( document.activeElement );
		var hovering = element.is( ':hover' );
		var toggle, slider;
		var controls = '.flex-direction-nav a, .flex-control-nav a';

		if ( element.data( 'flexslider' ) || ! element.find( '.slides > li' ).length ) {
			return;
		}

		// Respect child templates that supply their own markup and controls.
		if ( ! element.hasClass( 'activello-featured' ) ) {
			element.flexslider( {
				animation: 'fade', smoothHeight: true, slideshow: playing, slideshowSpeed: 7000,
				animationSpeed: motion.matches ? 0 : 600, prevText: '', nextText: ''
			} );
			return;
		}

		if ( element.find( '.slides > li' ).length === 1 ) {
			element.find( '.slides > li' ).addClass( 'flex-active-slide' );
			return;
		}

		function showSlide( instance, active ) {
			instance.slides.each( function ( index ) {
				if ( 'inert' in this ) {
					this.inert = index !== active;
				} else {
					// Older browsers must also skip links in the transparent slides.
					this.style.visibility = index === active ? '' : 'hidden';
				}
				this.setAttribute( 'aria-hidden', index !== active ? 'true' : 'false' );
			} );
			instance.controlNav.removeAttr( 'aria-current' ).eq( active ).attr( 'aria-current', 'true' );
		}

		function playback() {
			var rotate = playing && ! hovering && ! document.hidden;
			var label = playing ? labels.pause || 'Pause slideshow' : labels.play || 'Play slideshow';
			if ( rotate && ! slider.playing ) {
				slider.play();
			} else if ( ! rotate ) {
				slider.pause();
			}
			toggle.attr( { 'aria-label': label, title: label } ).toggleClass( 'is-playing', playing );
			slider.container.attr( 'aria-live', rotate ? 'off' : 'polite' );
		}

		function stop() {
			playing = false;
			playback();
		}

		element.flexslider( {
			animation: 'fade',
			smoothHeight: true,
			slideshow: false,
			slideshowSpeed: 7000,
			animationSpeed: motion.matches ? 0 : 600,
			fadeFirstSlide: false,
			pauseInvisible: false,
			keyboard: false,
			prevText: '',
			nextText: '',
			before: function ( instance ) {
				// Move focus out of an outgoing slide before making it inert.
				if ( instance.container[0].contains( document.activeElement ) ) {
					toggle[0].focus( { preventScroll: true } );
				}
				showSlide( instance, instance.animatingTo );
			}
		} );

		slider = element.data( 'flexslider' );
		showSlide( slider, slider.currentSlide );
		slider.find( '.flex-prev' ).attr( 'aria-label', labels.prev || 'Previous slide' );
		slider.find( '.flex-next' ).attr( 'aria-label', labels.next || 'Next slide' );
		slider.controlNav.each( function ( index ) {
			this.setAttribute( 'aria-label', ( labels.slide || 'Go to slide %d' ).replace( '%d', index + 1 ) );
		} );

		// FlexSlider 2.7 treats every keyup, including Tab, as an activation.
		// Let links handle Enter natively and limit arrow shortcuts to the controls.
		element[0].addEventListener( 'keyup', function ( event ) {
			if ( event.target.matches( controls ) ) {
				event.stopPropagation();
			}
		}, true );
		slider.find( controls ).attr( 'role', 'button' ).on( 'keydown', function ( event ) {
			if ( ' ' === event.key ) {
				event.preventDefault();
				this.click();
			} else if ( 'ArrowLeft' === event.key || 'ArrowRight' === event.key ) {
				event.preventDefault();
				stop();
				var next = ( 'ArrowRight' === event.key ) !== slider.vars.rtl;
				slider.flexAnimate( slider.getTarget( next ? 'next' : 'prev' ), true );
			}
		} ).on( 'click', stop );

		toggle = $( '<button type="button" class="activello-slider-toggle"></button>' ).prependTo( slider );
		toggle.on( 'click', function () {
			playing = ! playing;
			hovering = false;
			playback();
		} );
		slider.on( 'focusin touchstart', function ( event ) {
			// A pointer click must toggle the state shown before the button took focus.
			if ( event.target === toggle[0] && ( 'touchstart' === event.type || ! toggle.is( ':focus-visible' ) ) ) {
				return;
			}
			stop();
		} );
		slider.on( 'pointerenter pointerleave', function ( event ) {
			if ( 'mouse' === event.pointerType ) {
				hovering = 'pointerenter' === event.type;
				playback();
			}
		} );
		motion.addEventListener( 'change', function () {
			slider.vars.animationSpeed = motion.matches ? 0 : 600;
			stop();
		} );
		document.addEventListener( 'visibilitychange', playback );
		playback();
	}

	function init() {
		if ( 'function' === typeof $.fn.flexslider ) {
			$( '.flexslider' ).each( function () {
				setup( $( this ) );
			} );
		}
	}

	// Wait for image dimensions. Deferred or optimized scripts can run after load.
	if ( 'complete' === document.readyState ) {
		init();
	} else {
		$( window ).one( 'load', init );
	}
}( jQuery ) );
