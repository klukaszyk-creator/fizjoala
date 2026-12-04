/* FizjoAla: reelsy ładowane po kliknięciu, przewijanie listy reelsów. */
( function () {
	var mniejRuchu = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	document.addEventListener( 'click', function ( e ) {
		var przycisk = e.target.closest( '.fa-play' );
		if ( przycisk ) {
			var reel = przycisk.closest( '.fa-reel' );
			var kod = reel && reel.getAttribute( 'data-kod' );
			if ( ! kod || ! /^[A-Za-z0-9_-]+$/.test( kod ) ) {
				return;
			}
			var ramka = document.createElement( 'iframe' );
			ramka.src = 'https://www.instagram.com/reel/' + kod + '/embed/';
			ramka.title = 'Reel z Instagrama';
			ramka.loading = 'lazy';
			ramka.allow = 'autoplay; encrypted-media; picture-in-picture';
			ramka.setAttribute( 'allowfullscreen', '' );
			reel.classList.add( 'is-playing' );
			reel.appendChild( ramka );
			ramka.focus();
			return;
		}
		var nawigacja = e.target.closest( '.fa-rail-nav button' );
		if ( nawigacja ) {
			var lista = nawigacja.parentElement.previousElementSibling;
			if ( lista && lista.firstElementChild ) {
				var krok = lista.firstElementChild.getBoundingClientRect().width + 16;
				lista.scrollBy( { left: krok * Number( nawigacja.getAttribute( 'data-dir' ) ), behavior: mniejRuchu ? 'auto' : 'smooth' } );
			}
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		var lista = e.target.closest && e.target.closest( '[data-fa-rail]' );
		if ( lista && ( e.key === 'ArrowRight' || e.key === 'ArrowLeft' ) ) {
			e.preventDefault();
			lista.scrollBy( { left: ( e.key === 'ArrowRight' ? 1 : -1 ) * 260, behavior: mniejRuchu ? 'auto' : 'smooth' } );
		}
	} );

	/* Po wysłaniu formularza pokaż podziękowanie od razu (strona wraca z #zapisy). */
	var dzieki = document.getElementById( 'zapytanie-wyslane' );
	if ( dzieki ) {
		dzieki.focus( { preventScroll: true } );
	}
} )();
