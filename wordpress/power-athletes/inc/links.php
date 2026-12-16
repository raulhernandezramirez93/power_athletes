<?php
/**
 * Enlaces internos que funcionan en cualquier instalación.
 *
 * La cabecera, el pie y el contenido inicial enlazan a rutas como
 * "/presencial/". Al mostrar la página se convierten en el enlace real de esa
 * página, así funcionan aunque WordPress esté en una subcarpeta
 * (localhost:8888/powerathletes/) o con los enlaces permanentes en "Simple".
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve la URL real para una ruta interna, o null si no es interna.
 */
function pa_resolve_internal_url( string $url ): ?string {
	static $cache = array();
	if ( isset( $cache[ $url ] ) ) {
		return $cache[ $url ];
	}

	$home      = home_url( '/' );
	$home_path = (string) wp_parse_url( $home, PHP_URL_PATH );
	$home_path = '/' . trim( $home_path, '/' );
	$home_path = '/' === $home_path ? '/' : $home_path . '/';

	if ( str_starts_with( $url, '//' ) ) {
		return null;
	}
	if ( str_starts_with( $url, $home ) ) {
		$rest = substr( $url, strlen( $home ) );
	} elseif ( str_starts_with( $url, '/' ) ) {
		$rest = ltrim( $url, '/' );
		// Ya incluye la subcarpeta (p. ej. /powerathletes/presencial/).
		if ( '/' !== $home_path && str_starts_with( $url, $home_path ) ) {
			$rest = substr( $url, strlen( $home_path ) );
		}
	} else {
		return null;
	}

	$hash  = '';
	$query = '';
	if ( false !== ( $p = strpos( $rest, '#' ) ) ) { // phpcs:ignore
		$hash = substr( $rest, $p );
		$rest = substr( $rest, 0, $p );
	}
	if ( false !== ( $p = strpos( $rest, '?' ) ) ) { // phpcs:ignore
		$query = substr( $rest, $p + 1 );
		$rest  = substr( $rest, 0, $p );
	}
	$path = trim( $rest, '/' );

	// Archivos, wp-admin, wp-content…: se dejan, solo se añade la subcarpeta.
	if ( '' !== $path && ( str_contains( basename( $path ), '.' ) || str_starts_with( $path, 'wp-' ) ) ) {
		$cache[ $url ] = home_url( '/' . $rest ) . ( '' !== $query ? '?' . $query : '' ) . $hash;
		return $cache[ $url ];
	}

	if ( '' === $path ) {
		$target = $home;
	} else {
		$page   = get_page_by_path( $path );
		$target = $page ? get_permalink( $page ) : home_url( '/' . $path . '/' );
	}

	if ( '' !== $query ) {
		parse_str( $query, $args );
		$target = add_query_arg( array_map( 'rawurlencode', $args ), $target );
	}

	$cache[ $url ] = $target . $hash;
	return $cache[ $url ];
}

add_filter(
	'render_block',
	static function ( $html ) {
		if ( is_admin() || ! is_string( $html ) || ( ! str_contains( $html, 'href="/' ) && ! str_contains( $html, 'href="' . home_url( '/' ) ) ) ) {
			return $html;
		}
		return preg_replace_callback(
			'/href="([^"]*)"/',
			static function ( $m ) {
				$url = html_entity_decode( $m[1], ENT_QUOTES );
				$new = pa_resolve_internal_url( $url );
				return null === $new ? $m[0] : 'href="' . esc_url( $new ) . '"';
			},
			$html
		);
	},
	20
);
