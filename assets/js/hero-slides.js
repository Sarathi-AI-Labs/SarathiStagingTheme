/* Home hero: rotates the 3D scenes. Pauses on hover/focus and when the tab is hidden; no autoplay with reduced motion. */
( function () {
	var wrap = document.querySelector( '.sal-scene-wrap' );
	if ( ! wrap ) { return; }
	var slides = wrap.querySelectorAll( '.sal-stage' );
	var dots = wrap.querySelectorAll( '.sal-dot' );
	if ( slides.length < 2 ) { return; }
	var cur = 0, timer = null;
	function show( n ) {
		cur = ( n + slides.length ) % slides.length;
		slides.forEach( function ( s, i ) { s.classList.toggle( 'is-active', i === cur ); } );
		dots.forEach( function ( d, i ) {
			d.classList.toggle( 'is-active', i === cur );
			if ( i === cur ) { d.setAttribute( 'aria-current', 'true' ); } else { d.removeAttribute( 'aria-current' ); }
		} );
	}
	function stop() { if ( timer ) { clearInterval( timer ); timer = null; } }
	function start() {
		if ( timer || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) { return; }
		timer = setInterval( function () { show( cur + 1 ); }, 6000 );
	}
	dots.forEach( function ( d ) {
		d.addEventListener( 'click', function () { stop(); show( parseInt( d.getAttribute( 'data-go' ), 10 ) || 0 ); } );
	} );
	wrap.addEventListener( 'mouseenter', stop );
	wrap.addEventListener( 'mouseleave', start );
	wrap.addEventListener( 'focusin', stop );
	document.addEventListener( 'visibilitychange', function () { if ( document.hidden ) { stop(); } else { start(); } } );
	start();
}() );
