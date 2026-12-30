<?php
/**
 * Últimas publicaciones de Instagram. Salen del plugin Spotlight si tiene la
 * cuenta conectada (inc/plugin-sources.php). Si no, de la API oficial (Instagram
 * API con inicio de sesión en Instagram), solo desde el servidor.
 *
 * Con la API, cada hora se leen las publicaciones y se guarda una miniatura cuadrada en
 * uploads/pa-instagram, así el navegador del visitante no conecta con
 * Instagram y las fotos pesan poco. Lo que se borra en Instagram se borra aquí
 * en la siguiente actualización.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

const PA_IG_EVENT = 'pa_instagram_sync_event';
const PA_IG_COUNT = 4;

function pa_instagram_token(): string {
	$saved = get_option( 'pa_instagram_token', array() );
	return is_array( $saved ) ? (string) ( $saved['token'] ?? '' ) : '';
}

/**
 * @return array{username:string, posts:array, synced:int, error:string}
 */
function pa_instagram_feed(): array {
	$saved = get_option( 'pa_instagram_feed', array() );
	return array_merge(
		array(
			'username' => '',
			'posts'    => array(),
			'synced'   => 0,
			'error'    => '',
		),
		is_array( $saved ) ? $saved : array()
	);
}

/**
 * Publicaciones que se pueden mostrar. Si la conexión falla se mantienen las
 * últimas durante 7 días.
 */
function pa_instagram_posts(): array {
	$posts = pa_spotlight_posts();
	if ( $posts ) {
		return $posts;
	}
	$feed = pa_instagram_feed();
	return pa_instagram_token() && $feed['synced'] > time() - WEEK_IN_SECONDS ? $feed['posts'] : array();
}

/**
 * Usuario de una dirección de perfil de Instagram.
 */
function pa_instagram_user_from_url( string $url ): string {
	return preg_match( '#instagram\.com/([A-Za-z0-9._]+)#', $url, $m ) ? $m[1] : '';
}

/**
 * Usuario conectado, en Spotlight o con token.
 */
function pa_instagram_username(): string {
	return pa_spotlight_username() ?: pa_instagram_feed()['username'];
}

/**
 * URL del perfil: la de Ajustes o la de la cuenta conectada.
 */
function pa_instagram_url(): string {
	$url  = pa_settings()['instagram'];
	$user = pa_instagram_username();
	return $url ?: ( $user ? 'https://www.instagram.com/' . rawurlencode( $user ) . '/' : '' );
}

/**
 * Nombre de la cuenta, con @.
 */
function pa_instagram_account(): string {
	$user = pa_instagram_username() ?: pa_instagram_user_from_url( pa_settings()['instagram'] );
	return $user ? '@' . $user : '';
}

/**
 * Llamada a graph.instagram.com.
 *
 * @return array|WP_Error
 */
function pa_instagram_get( string $path, array $args ) {
	$response = wp_remote_get( add_query_arg( array_map( 'rawurlencode', $args ), 'https://graph.instagram.com/' . $path ), array( 'timeout' => 10 ) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return new WP_Error( 'pa_instagram', pa_http_error( $response ) );
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	return is_array( $data ) ? $data : new WP_Error( 'pa_instagram', __( 'Respuesta no válida.', 'power-athletes' ) );
}

/**
 * Los tokens caducan a los 60 días: se renuevan una vez por semana.
 */
function pa_instagram_renew_token(): void {
	$saved = get_option( 'pa_instagram_token', array() );
	if ( empty( $saved['token'] ) || ( $saved['renewed'] ?? 0 ) > time() - WEEK_IN_SECONDS ) {
		return;
	}
	$data = pa_instagram_get(
		'refresh_access_token',
		array(
			'grant_type'   => 'ig_refresh_token',
			'access_token' => $saved['token'],
		)
	);
	if ( ! is_wp_error( $data ) && ! empty( $data['access_token'] ) ) {
		update_option(
			'pa_instagram_token',
			array(
				'token'   => sanitize_text_field( $data['access_token'] ),
				'renewed' => time(),
			),
			false
		);
	}
}

/**
 * Carpeta de miniaturas.
 */
function pa_instagram_dir(): array {
	$up = wp_upload_dir( null, false );
	return array( $up['basedir'] . '/pa-instagram', $up['baseurl'] . '/pa-instagram' );
}

/**
 * Descarga la imagen y guarda una miniatura 1:1. Devuelve el nombre o ''.
 */
function pa_instagram_thumb( string $id, string $url ): string {
	[ $dir ] = pa_instagram_dir();
	$webp    = wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) );
	$file    = 'ig-' . $id . ( $webp ? '.webp' : '.jpg' );
	if ( file_exists( $dir . '/' . $file ) ) {
		return $file;
	}
	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	$tmp = download_url( $url, 15 );
	if ( is_wp_error( $tmp ) ) {
		return '';
	}
	$editor = wp_get_image_editor( $tmp );
	$saved  = false;
	if ( ! is_wp_error( $editor ) ) {
		$size = $editor->get_size();
		$side = min( 640, $size['width'], $size['height'] );
		$editor->set_quality( 80 );
		if ( ! is_wp_error( $editor->resize( $side, $side, true ) ) || $size['width'] === $size['height'] ) {
			$saved = $editor->save( $dir . '/' . $file, $webp ? 'image/webp' : 'image/jpeg' );
		}
	}
	wp_delete_file( $tmp );
	return $saved && ! is_wp_error( $saved ) ? $file : '';
}

/**
 * Lee las últimas publicaciones y actualiza lo guardado.
 *
 * @return true|WP_Error
 */
function pa_instagram_sync() {
	if ( ! pa_instagram_token() ) {
		return new WP_Error( 'pa_instagram', __( 'Falta el token de acceso.', 'power-athletes' ) );
	}
	pa_instagram_renew_token();
	$token = pa_instagram_token();
	$feed  = pa_instagram_feed();
	$me    = pa_instagram_get( 'me', array( 'fields' => 'username', 'access_token' => $token ) );
	// Se piden más de cuatro por si alguna no trae imagen.
	$media = is_wp_error( $me ) ? $me : pa_instagram_get(
		'me/media',
		array(
			'fields'       => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
			'limit'        => '12',
			'access_token' => $token,
		)
	);
	if ( is_wp_error( $media ) ) {
		$feed['error'] = $media->get_error_message();
		update_option( 'pa_instagram_feed', $feed, false );
		return $media;
	}

	$posts = array();
	foreach ( is_array( $media['data'] ?? null ) ? $media['data'] : array() as $item ) {
		if ( count( $posts ) >= PA_IG_COUNT ) {
			break;
		}
		$id    = preg_replace( '/\D/', '', (string) ( $item['id'] ?? '' ) );
		$video = 'VIDEO' === ( $item['media_type'] ?? '' );
		$image = (string) ( $video ? ( $item['thumbnail_url'] ?? '' ) : ( $item['media_url'] ?? '' ) );
		$link  = (string) ( $item['permalink'] ?? '' );
		if ( ! $id || ! $image || ! $link ) {
			continue;
		}
		$file = pa_instagram_thumb( $id, $image );
		if ( ! $file ) {
			continue;
		}
		$posts[] = array(
			'link'    => esc_url_raw( $link ),
			'file'    => $file,
			'reel'    => $video || str_contains( $link, '/reel/' ),
			'caption' => wp_html_excerpt( sanitize_text_field( (string) ( $item['caption'] ?? '' ) ), 120, '…' ),
			'date'    => (int) strtotime( (string) ( $item['timestamp'] ?? '' ) ),
		);
	}

	update_option(
		'pa_instagram_feed',
		array(
			'username' => sanitize_text_field( $me['username'] ?? '' ),
			'posts'    => $posts,
			'synced'   => time(),
			'error'    => '',
		),
		false
	);
	pa_instagram_clean( array_column( $posts, 'file' ) );
	return true;
}

/**
 * Borra las miniaturas que ya no se usan.
 */
function pa_instagram_clean( array $keep ): void {
	[ $dir ] = pa_instagram_dir();
	foreach ( glob( $dir . '/ig-*' ) ?: array() as $path ) {
		if ( ! in_array( basename( $path ), $keep, true ) ) {
			wp_delete_file( $path );
		}
	}
}

function pa_instagram_disconnect(): void {
	delete_option( 'pa_instagram_token' );
	delete_option( 'pa_instagram_feed' );
	pa_instagram_clean( array() );
}

add_action( PA_IG_EVENT, 'pa_instagram_sync' );
add_action(
	'init',
	static function () {
		$next = wp_next_scheduled( PA_IG_EVENT );
		if ( pa_instagram_token() && ! $next ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'hourly', PA_IG_EVENT );
		} elseif ( $next && ! pa_instagram_token() ) {
			wp_clear_scheduled_hook( PA_IG_EVENT );
		}
	}
);
add_action( 'switch_theme', static fn() => wp_clear_scheduled_hook( PA_IG_EVENT ) );

/**
 * Rejilla de publicaciones.
 */
function pa_instagram_render( array $posts ): string {
	[ , $base ] = pa_instagram_dir();
	$html       = '';
	foreach ( $posts as $post ) {
		$images = $post['images'] ?? array( 640 => $base . '/' . $post['file'] );
		$srcset = array();
		foreach ( $images as $width => $src ) {
			$srcset[] = esc_url( $src ) . ' ' . (int) $width . 'w';
		}
		$kind  = $post['reel'] ? __( 'Reel', 'power-athletes' ) : __( 'Publicación', 'power-athletes' );
		$label = $kind . ( $post['caption'] ? ': ' . $post['caption'] : ( $post['date'] ? ' ' . wp_date( get_option( 'date_format' ), $post['date'] ) : '' ) );
		$html .= sprintf(
			'<li data-reveal><a class="ig-post" href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s"><img src="%s" srcset="%s" sizes="(max-width: 767px) 50vw, 300px" alt="" width="640" height="640" loading="lazy" decoding="async">%s</a></li>',
			esc_url( $post['link'] ),
			esc_attr( $label . ' ' . __( '(se abre en una pestaña nueva)', 'power-athletes' ) ),
			esc_url( end( $images ) ),
			esc_attr( implode( ', ', $srcset ) ),
			$post['reel'] ? '<span class="ig-post__reel">' . pa_icon( 'reel' ) . '</span>' : ''
		);
	}
	return $html ? '<ul class="ig-grid" data-reveal-group>' . $html . '</ul>' : '';
}
