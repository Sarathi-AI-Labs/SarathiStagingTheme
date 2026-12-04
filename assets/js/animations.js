/**
 * Scroll reveals + header state. ~2 KB, no dependencies.
 * Progressive enhancement: runs only when the inline head script added .sal-js (i.e. the visitor has not asked for
 * reduced motion). Elements are tagged here (not in the templates), revealed once with IntersectionObserver, and
 * released afterwards so their own hover transitions come back.
 */
( function () {
	'use strict';
	var root = document.documentElement;
	if ( ! root.classList.contains( 'sal-js' ) ) {
		return;
	}
	if ( ! ( 'IntersectionObserver' in window ) ) {
		root.classList.remove( 'sal-js' ); // show everything
		return;
	}
	if ( window.__salFail ) {
		clearTimeout( window.__salFail ); // we loaded: cancel the "script failed" safety net
	}

	// Single elements: [selector, variant]
	var singles = [
		[ '.cards-grid__header', '' ], [ '.sarathi-training-eyebrow, .sarathi-training-title, .sarathi-training-desc, .sarathi-tr-info-btn-wrap', '' ],
		[ '.sarathi-instagram-left, .sarathi-insta-feed-header', '' ], [ '.sarathi-form-header, .sarathi-static-form-header', '' ],
		[ '.sarathi-jobs-header', '' ], [ '.sarathi-intro-text .container > *', '' ], [ '.sarathi-imagetext-section .container > *', '' ],
		[ '.sarathi-cta-container', 'scale' ], [ '.sarathi-contact-card-wrapper', 'right' ], [ '.sarathi-form-grid > :first-child', 'left' ],
		[ '.sarathi-sol-section-block, .sarathi-tr-section-block, .sarathi-sol-sidebar, .sarathi-tr-sidebar-card', '' ],
		[ '.sarathi-blog-hero__right', 'fade' ], [ '.sarathi-instagram-right', 'fade' ], [ '.sarathi-insta-carousel, .ust-instagram-feed', 'fade' ]
	];
	// Groups: every match is revealed with a stagger (80 ms steps) among siblings that share a parent.
	var groups = [
		'.cards-grid__item', '.sarathi-training-card', '.sarathi-sol-action-card', '.sarathi-sol-process-card', '.sarathi-tr-highlight-card',
		'.sarathi-tr-module-item', '.sarathi-contact-card-item', '.sarathi-footer-col', '.sarathi-blog-card', '.sarathi-job-card',
		'.sarathi-solution-card', '.sal-focus-pill'
	];

	var seen = new WeakSet();
	var targets = [];
	function tag( el, variant, delay ) {
		if ( seen.has( el ) || el.closest( '[aria-hidden="true"]' ) ) {
			return;
		}
		seen.add( el );
		el.setAttribute( 'data-sal', variant || '' );
		if ( delay ) {
			el.style.setProperty( '--sal-delay', delay + 'ms' );
		}
		targets.push( el );
	}
	singles.forEach( function ( s ) {
		document.querySelectorAll( s[ 0 ] ).forEach( function ( el, i ) { tag( el, s[ 1 ], Math.min( i, 4 ) * 70 ); } );
	} );
	groups.forEach( function ( sel ) {
		var counts = new Map();
		document.querySelectorAll( sel ).forEach( function ( el ) {
			var n = counts.get( el.parentElement ) || 0;
			counts.set( el.parentElement, n + 1 );
			tag( el, '', Math.min( n, 6 ) * 80 );
		} );
	} );

	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( entry ) {
			if ( ! entry.isIntersecting ) {
				return;
			}
			var el = entry.target;
			io.unobserve( el );
			el.classList.add( 'is-in' );
			// Release the element once its reveal has played so its own :hover transitions work again.
			var done = function () {
				el.removeAttribute( 'data-sal' );
				el.classList.remove( 'is-in' );
				el.style.removeProperty( '--sal-delay' );
			};
			var t = setTimeout( done, 1800 );
			el.addEventListener( 'transitionend', function onEnd( e ) {
				if ( e.propertyName === 'opacity' ) {
					clearTimeout( t );
					el.removeEventListener( 'transitionend', onEnd );
					done();
				}
			} );
		} );
	}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' } );
	targets.forEach( function ( el ) { io.observe( el ); } );

	// Header gets a soft shadow after the first few pixels of scrolling.
	var header = document.querySelector( '.sarathi-header' );
	if ( header ) {
		var ticking = false;
		var update = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
			ticking = false;
		};
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}, { passive: true } );
		update();
	}
}() );
