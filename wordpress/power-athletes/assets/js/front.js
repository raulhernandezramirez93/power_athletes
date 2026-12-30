/**
 * Power Athletes: interacciones de la web (sin dependencias).
 * - Animaciones de entrada al hacer scroll ([data-reveal]) con escalonado en
 *   rejillas ([data-reveal-group]).
 * - Cabecera con borde al hacer scroll.
 * - Deportistas: buscador y filtros. Reseñas de Google: carga y carrusel.
 * - Formulario de contacto: preselección por ?servicio= y envío sin recargar.
 */
( function () {
	'use strict';

	var reduced = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Entradas al hacer scroll */
	document.querySelectorAll( '[data-reveal-group]' ).forEach( function ( group ) {
		Array.prototype.forEach.call( group.children, function ( child, i ) {
			if ( child.hasAttribute( 'data-reveal' ) ) {
				child.style.setProperty( '--reveal-delay', ( i * 0.08 ).toFixed( 2 ) + 's' );
			}
		} );
	} );

	var items = document.querySelectorAll( '[data-reveal]' );
	if ( reduced || ! ( 'IntersectionObserver' in window ) ) {
		items.forEach( function ( el ) {
			el.classList.add( 'is-visible' );
		} );
	} else {
		var io = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						io.unobserve( entry.target );
					}
				} );
			},
			{ rootMargin: '0px 0px -10% 0px' }
		);
		items.forEach( function ( el ) {
			io.observe( el );
		} );
	}

	/* Cabecera */
	var header = document.querySelector( '.site-header' );
	if ( header ) {
		var onScroll = function () {
			header.setAttribute( 'data-scrolled', window.scrollY > 8 ? 'true' : 'false' );
		};
		onScroll();
		window.addEventListener( 'scroll', onScroll, { passive: true } );

		// Marca la página actual y el padre del menú si estamos en una subpágina
		// (los enlaces personalizados del bloque Navegación no lo hacen solos).
		var clean = function ( href ) {
			return href.split( '#' )[ 0 ].replace( /\/$/, '' );
		};
		var here = clean( window.location.href );
		var path = window.location.pathname;
		var brand = header.querySelector( 'a.brand' );
		var homePath = brand ? brand.pathname : '/';
		header.querySelectorAll( 'a.wp-block-navigation-item__content' ).forEach( function ( a ) {
			if ( clean( a.href ) === here && ! a.hasAttribute( 'aria-current' ) ) {
				a.setAttribute( 'aria-current', 'page' );
			}
		} );
		header.querySelectorAll( '.wp-block-navigation__container > .has-child' ).forEach( function ( li ) {
			var link = li.querySelector( ':scope > a' );
			var inside = li.querySelector( '.wp-block-navigation__submenu-container a[aria-current="page"]' );
			// Con enlaces bonitos, /online/programas/x/ también cuenta como "Online".
			var prefix = link && ! link.search && link.pathname !== homePath && path.indexOf( link.pathname ) === 0;
			if ( inside || prefix ) {
				li.classList.add( 'pa-current-ancestor' );
			}
		} );
	}

	/* Deportistas: buscador por nombre y filtro por disciplina */
	var plain = function ( text ) {
		return text.normalize( 'NFD' ).replace( /[\u0300-\u036f]/g, '' ).toLowerCase().trim();
	};
	document.querySelectorAll( '[data-athletes]' ).forEach( function ( section ) {
		var cards = Array.prototype.slice.call( section.querySelectorAll( '.athlete' ) );
		var filters = section.querySelectorAll( '.athletes-filter' );
		var search = section.querySelector( '[data-athletes-search]' );
		var empty = section.querySelector( '[data-athletes-empty]' );
		var state = section.querySelector( '[data-athletes-status]' );
		var sport = '';
		if ( ! search ) {
			return;
		}
		var apply = function () {
			var query = plain( search.value );
			var shown = cards.filter( function ( card ) {
				var match = ( ! sport || card.dataset.sport === sport ) && plain( card.dataset.name ).indexOf( query ) !== -1;
				card.hidden = ! match;
				return match;
			} ).length;
			empty.hidden = shown > 0;
			state.textContent = shown + ( shown === 1 ? ' deportista' : ' deportistas' );
		};
		filters.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				sport = button.dataset.sport;
				filters.forEach( function ( other ) {
					other.setAttribute( 'aria-pressed', other === button ? 'true' : 'false' );
				} );
				apply();
			} );
		} );
		search.addEventListener( 'input', apply );
		if ( search.value ) {
			apply(); // El navegador puede restaurar el texto al volver atrás.
		}
	} );

	/* Reseñas de Google */
	var setupCarousel = function ( root ) {
		var track = root.querySelector( '[data-carousel-track]' );
		var prev = root.querySelector( '[data-carousel-prev]' );
		var next = root.querySelector( '[data-carousel-next]' );
		var update = function () {
			var max = track.scrollWidth - track.clientWidth;
			root.classList.toggle( 'is-static', max < 4 );
			// aria-disabled (y no disabled) para no perder el foco del teclado.
			prev.setAttribute( 'aria-disabled', track.scrollLeft < 4 ? 'true' : 'false' );
			next.setAttribute( 'aria-disabled', track.scrollLeft > max - 4 ? 'true' : 'false' );
		};
		var move = function ( dir ) {
			var card = track.children[ 0 ];
			var gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
			track.scrollBy( { left: dir * ( card.offsetWidth + gap ), behavior: reduced ? 'auto' : 'smooth' } );
		};
		prev.addEventListener( 'click', function () {
			move( -1 );
		} );
		next.addEventListener( 'click', function () {
			move( 1 );
		} );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();

		root.querySelectorAll( '.review__text' ).forEach( function ( box ) {
			var p = box.querySelector( 'p' );
			if ( p.scrollHeight <= p.clientHeight + 2 ) {
				return;
			}
			var button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'review__more';
			button.textContent = 'Leer más';
			button.setAttribute( 'aria-expanded', 'false' );
			button.addEventListener( 'click', function () {
				var open = box.classList.toggle( 'is-open' );
				button.textContent = open ? 'Leer menos' : 'Leer más';
				button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
			box.appendChild( button );
		} );
	};

	var setupReviews = function ( box ) {
		// Si la foto del autor no carga, queda su inicial.
		box.querySelectorAll( '.review__avatar img' ).forEach( function ( img ) {
			if ( img.complete && img.naturalWidth === 0 && img.currentSrc ) {
				img.remove();
				return;
			}
			img.addEventListener( 'error', function () {
				img.remove();
			} );
		} );
		var carousel = box.querySelector( '[data-carousel]' );
		if ( carousel ) {
			setupCarousel( carousel );
		}
	};

	document.querySelectorAll( '.reviews__body:not([data-reviews])' ).forEach( setupReviews );

	document.querySelectorAll( '[data-reviews]' ).forEach( function ( box ) {
		var load = function () {
			fetch( box.dataset.reviews, { credentials: 'same-origin' } )
				.then( function ( res ) {
					return res.json();
				} )
				.then( function ( data ) {
					if ( ! data.html ) {
						throw new Error();
					}
					box.innerHTML = data.html;
					setupReviews( box );
				} )
				.catch( function () {
					box.classList.add( 'is-empty' );
					box.textContent = box.dataset.error;
				} );
		};
		if ( ! ( 'IntersectionObserver' in window ) ) {
			load();
			return;
		}
		var seen = new IntersectionObserver(
			function ( entries ) {
				if ( entries[ 0 ].isIntersecting ) {
					seen.disconnect();
					load();
				}
			},
			{ rootMargin: '200px 0px' }
		);
		seen.observe( box );
	} );

	/* Formulario de contacto */
	document.querySelectorAll( '.pa-contact-form' ).forEach( function ( form ) {
		var params = new URLSearchParams( window.location.search );
		var select = form.querySelector( 'select[name="servicio"]' );
		var preset = params.get( 'servicio' );
		if ( select && preset && select.querySelector( 'option[value="' + CSS.escape( preset ) + '"]' ) ) {
			select.value = preset;
		}
		var periodo = params.get( 'periodo' );
		var message = form.querySelector( 'textarea[name="mensaje"]' );
		if ( message && periodo && ! message.value ) {
			message.value = 'Me interesa el periodo: ' + periodo.replace( /-/g, ' ' ) + '.\n';
		}

		var status = form.querySelector( '[data-form-status]' );
		var button = form.querySelector( 'button[type="submit"]' );
		var label = button ? button.querySelector( 'span' ) : null;
		var original = label ? label.textContent : '';

		var show = function ( type, text ) {
			status.innerHTML = '';
			var p = document.createElement( 'p' );
			p.className = 'form-status form-status--' + type;
			p.textContent = text;
			status.appendChild( p );
		};

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			if ( ! form.checkValidity() ) {
				form.reportValidity();
				return;
			}
			button.disabled = true;
			if ( label ) {
				label.textContent = 'Enviando…';
			}
			// form.action devolvería el campo oculto name="action": se lee el atributo.
			fetch( form.getAttribute( 'action' ), {
				method: 'POST',
				headers: { Accept: 'application/json' },
				body: new FormData( form ),
				credentials: 'same-origin',
			} )
				.then( function ( res ) {
					return res.json().catch( function () {
						return {};
					} );
				} )
				.then( function ( data ) {
					if ( ! data.ok ) {
						throw new Error( data.error || '' );
					}
					form.reset();
					show( 'ok', 'Mensaje enviado. Te responderemos lo antes posible.' );
				} )
				.catch( function ( err ) {
					show( 'error', ( err && err.message ) || 'No hemos podido enviar el mensaje. Inténtalo de nuevo en unos minutos.' );
				} )
				.finally( function () {
					button.disabled = false;
					if ( label ) {
						label.textContent = original;
					}
				} );
		} );
	} );
} )();
