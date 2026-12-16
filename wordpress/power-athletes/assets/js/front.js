/**
 * Power Athletes: interacciones de la web (sin dependencias).
 * - Animaciones de entrada al hacer scroll ([data-reveal]) con escalonado en
 *   rejillas ([data-reveal-group]).
 * - Cabecera con borde al hacer scroll.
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
