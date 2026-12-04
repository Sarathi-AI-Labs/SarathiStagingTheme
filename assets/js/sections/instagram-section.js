/**
 * Instagram strip controller (Smash Balloon markup): adds previous/next buttons to the horizontal strip.
 * The strip itself is plain CSS (overflow + scroll-snap), so swiping and scrolling work without this script.
 * Note: an earlier version of this file injected random "likes/comments" numbers into every photo; that fabricated
 * engagement data has been removed.
 */
( function () {
	'use strict';

	function setup( wrap ) {
		var track = wrap.querySelector( '#sbi_images' );
		if ( ! track || wrap.querySelector( '.sarathi-insta-strip-nav' ) ) {
			return;
		}
		var nav = document.createElement( 'div' );
		nav.className = 'sarathi-insta-strip-nav';
		nav.hidden = true;
		nav.innerHTML = '<button type="button" class="sarathi-insta-strip-prev" aria-label="Previous Instagram posts"><span aria-hidden="true">&larr;</span></button>' +
			'<button type="button" class="sarathi-insta-strip-next" aria-label="Next Instagram posts"><span aria-hidden="true">&rarr;</span></button>';
		wrap.appendChild( nav );
		var prev = nav.querySelector( '.sarathi-insta-strip-prev' );
		var next = nav.querySelector( '.sarathi-insta-strip-next' );
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function step() {
			var item = track.querySelector( '.sbi_item' );
			var gap = parseFloat( getComputedStyle( track ).columnGap ) || 20;
			return item ? item.getBoundingClientRect().width + gap : track.clientWidth * 0.8;
		}
		function update() {
			nav.hidden = track.scrollWidth <= track.clientWidth + 2;
			prev.disabled = track.scrollLeft <= 6; // the strip has a 2px inner padding
			next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 6;
		}
		prev.addEventListener( 'click', function () { track.scrollBy( { left: -step() * 2, behavior: reduce ? 'auto' : 'smooth' } ); } );
		next.addEventListener( 'click', function () { track.scrollBy( { left: step() * 2, behavior: reduce ? 'auto' : 'smooth' } ); } );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		// Smash Balloon fills the feed after load: re-check whenever its items change.
		new MutationObserver( update ).observe( track, { childList: true, subtree: true } );
		track.querySelectorAll( 'img' ).forEach( function ( img ) { img.addEventListener( 'load', update, { once: true } ); } );
		update();
	}

	function init() {
		document.querySelectorAll( '.sarathi-instagram-feed-wrapper' ).forEach( setup );
	}
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
	// The feed markup can arrive late (the plugin builds #sbi_images in JS on some versions): retry briefly.
	var tries = 0;
	var timer = setInterval( function () {
		init();
		if ( ++tries > 20 || document.querySelector( '.sarathi-insta-strip-nav' ) ) {
			clearInterval( timer );
		}
	}, 500 );
}() );
