<?php
/**
 * Reseñas de Google. Salen del plugin Widgets for Google Reviews si tiene la
 * ficha conectada (inc/plugin-sources.php). Si no, de la Places API (New),
 * siempre desde el servidor.
 *
 * Condiciones de la Places API que se cumplen aquí:
 *  - Valoración y reseñas no se guardan en caché (solo se permite guardar el
 *    Place ID). Por eso se piden cuando el visitante llega al bloque, con un
 *    máximo diario para controlar el coste.
 *  - Se muestra la marca de Google, el autor con su foto y enlace, el criterio
 *    de orden y el enlace a cada reseña original.
 * https://developers.google.com/maps/documentation/places/web-service/policies
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

function pa_google_ready(): bool {
	$s = pa_google_settings();
	return '' !== $s['api_key'] && '' !== $s['place_id'];
}

/**
 * Enlace a la ficha oficial.
 */
function pa_google_url(): string {
	$s = pa_google_settings();
	if ( $s['url'] ) {
		return $s['url'];
	}
	$plugin = pa_trustindex_url();
	if ( $plugin ) {
		return $plugin;
	}
	return $s['place_id'] ? 'https://search.google.com/local/reviews?placeid=' . rawurlencode( $s['place_id'] ) : '';
}

/**
 * Consultas hechas hoy.
 */
function pa_google_usage(): array {
	$usage = get_option( 'pa_google_usage', array() );
	$today = wp_date( 'Y-m-d' );
	return is_array( $usage ) && ( $usage['day'] ?? '' ) === $today ? $usage : array(
		'day'   => $today,
		'count' => 0,
	);
}

/**
 * Pide valoración y reseñas a Google. No guarda la respuesta.
 *
 * @return array|WP_Error
 */
function pa_google_fetch() {
	$usage = pa_google_usage();
	++$usage['count'];
	update_option( 'pa_google_usage', $usage, false );

	$s        = pa_google_settings();
	$response = wp_remote_get(
		'https://places.googleapis.com/v1/places/' . rawurlencode( $s['place_id'] ) . '?languageCode=es&regionCode=ES',
		array(
			'timeout' => 8,
			'headers' => array(
				'X-Goog-Api-Key'   => $s['api_key'],
				'X-Goog-FieldMask' => 'rating,userRatingCount,reviews',
			),
		)
	);
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return new WP_Error( 'pa_google', pa_http_error( $response ) );
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	return is_array( $data ) ? $data : new WP_Error( 'pa_google', __( 'Respuesta no válida.', 'power-athletes' ) );
}

/**
 * Estrellas (admite decimales en la media).
 */
function pa_stars( float $rating ): string {
	$star = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 1.8l3.15 6.4 7.05 1.02-5.1 4.98 1.2 7.02L12 17.9l-6.3 3.32 1.2-7.02-5.1-4.98 7.05-1.02z"/></svg>';
	$row  = str_repeat( $star, 5 );
	return sprintf(
		'<span class="stars" role="img" aria-label="%s"><span class="stars__base">%s</span><span class="stars__fill" style="width:%s%%">%s</span></span>',
		/* translators: %s: puntuación */
		esc_attr( sprintf( __( '%s de 5 estrellas', 'power-athletes' ), number_format_i18n( $rating, floor( $rating ) === $rating ? 0 : 1 ) ) ),
		$row,
		esc_attr( (string) round( max( 0, min( 5, $rating ) ) * 20, 1 ) ),
		$row
	);
}

/**
 * Logotipo oficial "G" de Google.
 */
function pa_google_logo(): string {
	return '<svg class="google-logo" viewBox="0 0 48 48" role="img" aria-label="Google"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
}

function pa_google_review_card( array $r ): string {
	$author = (string) ( $r['authorAttribution']['displayName'] ?? '' );
	$text   = (string) ( $r['text']['text'] ?? $r['originalText']['text'] ?? '' );
	if ( '' === $author ) {
		return '';
	}
	$photo   = (string) ( $r['authorAttribution']['photoUri'] ?? '' );
	$profile = (string) ( $r['authorAttribution']['uri'] ?? '' );
	$link    = (string) ( $r['googleMapsUri'] ?? '' );
	$time    = strtotime( (string) ( $r['publishTime'] ?? '' ) );
	$from    = (string) ( $r['originalText']['languageCode'] ?? '' );
	$meta    = array();
	if ( $time ) {
		$meta[] = sprintf( '<time datetime="%s">%s</time>', esc_attr( gmdate( 'Y-m-d', $time ) ), esc_html( $r['relativePublishTimeDescription'] ?? wp_date( get_option( 'date_format' ), $time ) ) );
	}
	if ( '' !== $text && $from && ( $r['text']['languageCode'] ?? $from ) !== $from ) {
		$meta[] = esc_html__( 'Traducida por Google', 'power-athletes' );
	}
	if ( $link ) {
		/* translators: %s: autor de la reseña */
		$meta[] = sprintf( '<a href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a>', esc_url( $link ), esc_attr( sprintf( __( 'Ver en Google la reseña de %s', 'power-athletes' ), $author ) ), esc_html__( 'Ver en Google', 'power-athletes' ) );
	}
	$initial = mb_strtoupper( mb_substr( $author, 0, 1 ) );
	$avatar  = sprintf( '<span class="review__avatar review__avatar--%d" aria-hidden="true">%s%s</span>', crc32( $author ) % 3, esc_html( $initial ), $photo ? '<img src="' . esc_url( $photo ) . '" alt="" width="44" height="44" loading="lazy" decoding="async" referrerpolicy="no-referrer">' : '' );
	$name    = $profile ? sprintf( '<a href="%s" target="_blank" rel="noopener noreferrer">%s</a>', esc_url( $profile ), esc_html( $author ) ) : esc_html( $author );

	return sprintf(
		'<li class="review"><div class="review__head">%s<h3 class="review__author">%s</h3></div>%s%s<p class="review__meta">%s</p></li>',
		$avatar,
		$name,
		pa_stars( (float) ( $r['rating'] ?? 0 ) ),
		'' !== $text ? '<div class="review__text"><p>' . nl2br( esc_html( $text ) ) . '</p></div>' : '',
		implode( ' · ', $meta )
	);
}

/**
 * Valoración media y carrusel.
 *
 * @param string $order Criterio de orden, que se indica bajo las reseñas.
 */
function pa_google_render( array $data, string $order ): string {
	$rating = (float) ( $data['rating'] ?? 0 );
	$total  = (int) ( $data['userRatingCount'] ?? 0 );
	$cards  = implode( '', array_map( 'pa_google_review_card', is_array( $data['reviews'] ?? null ) ? $data['reviews'] : array() ) );
	if ( ! $rating || ! $total ) {
		return '';
	}
	$html = sprintf(
		'<div class="reviews__summary">%s%s<span class="reviews__score"><strong>%s</strong> · %s</span></div>',
		pa_google_logo(),
		pa_stars( $rating ),
		esc_html( number_format_i18n( $rating, 1 ) ),
		/* translators: %s: número de reseñas */
		esc_html( sprintf( _n( '%s reseña en Google', '%s reseñas en Google', $total, 'power-athletes' ), number_format_i18n( $total ) ) )
	);
	if ( $cards ) {
		$html .= sprintf(
			'<div class="reviews__carousel" data-carousel><button type="button" class="reviews__arrow" data-carousel-prev aria-label="%s">%s</button><ul class="reviews__track" data-carousel-track tabindex="0" aria-label="%s">%s</ul><button type="button" class="reviews__arrow" data-carousel-next aria-label="%s">%s</button></div>',
			esc_attr__( 'Reseñas anteriores', 'power-athletes' ),
			pa_icon( 'chevron-left' ),
			esc_attr__( 'Reseñas de Google', 'power-athletes' ),
			$cards,
			esc_attr__( 'Reseñas siguientes', 'power-athletes' ),
			pa_icon( 'chevron-right' )
		);
		// Aviso que exige Google: fuente, criterio de orden y verificación.
		$html .= '<p class="reviews__note"><span class="reviews__source" translate="no">Google Maps</span> ' . esc_html( $order . ' ' . __( 'Google no las verifica, pero comprueba si hay contenido falso y lo retira cuando lo detecta.', 'power-athletes' ) ) . '</p>';
	}
	return $html;
}

/**
 * Petición del bloque cuando el visitante llega a él (admin-ajax funciona con
 * cualquier configuración de enlaces permanentes).
 */
function pa_google_ajax(): void {
	nocache_headers();
	$site = sanitize_key( $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '' );
	if ( ! pa_google_ready() || ( '' !== $site && 'same-origin' !== $site ) || pa_google_usage()['count'] >= pa_google_settings()['daily_max'] ) {
		wp_send_json( array( 'html' => '' ) );
	}
	$data = pa_google_fetch();
	wp_send_json( array( 'html' => is_wp_error( $data ) ? '' : pa_google_render( $data, __( 'Reseñas ordenadas por relevancia, según Google.', 'power-athletes' ) ) ) );
}
add_action( 'wp_ajax_pa_google_reviews', 'pa_google_ajax' );
add_action( 'wp_ajax_nopriv_pa_google_reviews', 'pa_google_ajax' );
