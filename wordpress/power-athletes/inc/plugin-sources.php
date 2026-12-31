<?php
/**
 * Reseñas del plugin Widgets for Google Reviews (Trustindex), sin claves.
 *
 * Solo se lee lo que guarda, nunca se modifica. Si el plugin no está activo o
 * cambia de formato, el bloque queda sin contenido. Probado con la 15.2.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

function pa_trustindex_active(): bool {
	return class_exists( 'TrustindexPlugin_google', false );
}

/**
 * Instancia del plugin, para respetar sus ajustes (filtro, copia local de fotos).
 */
function pa_trustindex(): ?object {
	$plugin = $GLOBALS['trustindex_pm_google'] ?? null;
	return pa_trustindex_active() && is_object( $plugin ) ? $plugin : null;
}

/**
 * Ficha conectada en el plugin.
 */
function pa_trustindex_page(): array {
	$page = pa_trustindex_active() ? get_option( 'trustindex-google-page-details', array() ) : array();
	return is_array( $page ) ? $page : array();
}

/**
 * Texto plano: el plugin guarda las reseñas con HTML y entidades.
 */
function pa_plain_text( string $text ): string {
	for ( $i = 0; $i < 3; $i++ ) {
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	}
	$text = preg_replace( '#<br\s*/?>#i', "\n", $text );
	return trim( (string) preg_replace( '#</?[a-z][^>]*>#i', '', (string) $text ) );
}

/**
 * Foto del autor en tamaño pequeño, o '' si no es una dirección segura.
 */
function pa_trustindex_photo( string $url ): string {
	if ( ! str_starts_with( $url, 'https://' ) ) {
		return '';
	}
	$url    = (string) preg_replace( '/([=-])(?:s\d+|w\d+-h\d+)(-|$)/', '$1w88-h88$2', $url );
	$plugin = pa_trustindex();
	try {
		if ( $plugin && method_exists( $plugin, 'getAssetProxy' ) ) {
			$url = (string) $plugin->getAssetProxy()->getAssetUrl( $url );
		}
	} catch ( Throwable $e ) {
		unset( $e ); // Sin la copia local del plugin se usa la foto original.
	}
	return $url;
}

/**
 * Valoración, total y reseñas con el mismo formato que la Places API.
 * Respeta las reseñas ocultas y el filtro elegidos en el plugin.
 *
 * @return array|null null si no hay datos que mostrar.
 */
function pa_trustindex_data(): ?array {
	global $wpdb;
	static $data = false;
	if ( false !== $data ) {
		return $data;
	}
	$data   = null;
	$page   = pa_trustindex_page();
	$rating = (float) str_replace( ',', '.', (string) ( $page['rating_score'] ?? 0 ) );
	$total  = (int) ( $page['rating_number'] ?? 0 );
	if ( $rating <= 0 || $total <= 0 ) {
		return $data;
	}

	$shown = $wpdb->suppress_errors();
	$rows  = $wpdb->get_results( $wpdb->prepare( 'SELECT user, user_photo, text, rating, date FROM %i WHERE hidden = 0 ORDER BY date DESC, id ASC', $wpdb->prefix . 'trustindex_google_reviews' ), ARRAY_A ); // phpcs:ignore WordPress.DB
	$wpdb->suppress_errors( $shown );

	$filter = array();
	try {
		$plugin = pa_trustindex();
		$filter = $plugin && method_exists( $plugin, 'getWidgetOption' ) ? $plugin->getWidgetOption( 'filter' ) : array();
	} catch ( Throwable $e ) {
		unset( $e );
	}
	$stars     = is_array( $filter ) && is_array( $filter['stars'] ?? null ) ? array_map( 'intval', $filter['stars'] ) : array();
	$with_text = is_array( $filter ) && ! empty( $filter['only-ratings'] );

	$reviews = array();
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$score = (float) ( $row['rating'] ?? 5 );
		$text  = pa_plain_text( (string) $row['text'] );
		if ( ( $stars && ! in_array( (int) round( $score ), $stars, true ) ) || ( $with_text && '' === $text ) ) {
			continue;
		}
		$date      = (string) $row['date'];
		$reviews[] = array(
			'rating'            => $score,
			'publishTime'       => $date && '0000-00-00' !== $date ? $date . 'T12:00:00Z' : '',
			'text'              => array( 'text' => $text ),
			'authorAttribution' => array(
				'displayName' => pa_plain_text( (string) $row['user'] ),
				'photoUri'    => pa_trustindex_photo( (string) $row['user_photo'] ),
			),
		);
		if ( count( $reviews ) >= 10 ) {
			break;
		}
	}
	$data = array(
		'rating'          => $rating,
		'userRatingCount' => $total,
		'reviews'         => $reviews,
	);
	return $data;
}

/**
 * Enlace a la ficha conectada en el plugin.
 */
function pa_trustindex_url(): string {
	$id = (string) ( pa_trustindex_page()['id'] ?? '' );
	if ( preg_match( '/^[A-Za-z0-9_-]{10,}$/', $id ) ) {
		return 'https://search.google.com/local/reviews?placeid=' . rawurlencode( $id );
	}
	try {
		$plugin = pa_trustindex();
		return $id && $plugin && method_exists( $plugin, 'getPageUrl' ) ? (string) $plugin->getPageUrl() : '';
	} catch ( Throwable $e ) {
		return '';
	}
}
