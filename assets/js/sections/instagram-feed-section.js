/**
 * Instagram posts carousel: native scroll-snap track + previous/next buttons.
 * Works without JS (the track simply scrolls); buttons are shown only when there is overflow.
 */
( function () {
	'use strict';

	function init( root ) {
		var track = root.querySelector( '.sarathi-insta-grid' );
		var nav = root.querySelector( '.sarathi-insta-carousel-nav' );
		if ( ! track || ! nav ) {
			return;
		}
		var prev = nav.querySelector( '.sarathi-insta-prev' );
		var next = nav.querySelector( '.sarathi-insta-next' );
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function step() {
			var card = track.querySelector( '.sarathi-insta-card' );
			return card ? card.getBoundingClientRect().width + parseFloat( getComputedStyle( track ).columnGap || 0 ) : track.clientWidth;
		}
		function update() {
			var overflow = track.scrollWidth > track.clientWidth + 2;
			nav.hidden = ! overflow;
			prev.disabled = track.scrollLeft <= 1;
			next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
		}
		function go( dir ) {
			track.scrollBy( { left: dir * step(), behavior: reduce ? 'auto' : 'smooth' } );
		}

		prev.addEventListener( 'click', function () { go( -1 ); } );
		next.addEventListener( 'click', function () { go( 1 ); } );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	}

	function ready() {
		document.querySelectorAll( '[data-sal-carousel]' ).forEach( init );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', ready );
	} else {
		ready();
	}
}() );
