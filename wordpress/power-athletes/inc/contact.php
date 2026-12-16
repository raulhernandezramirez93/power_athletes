<?php
/**
 * Formulario de contacto: envío por email y copia en "Mensajes de contacto"
 * (por si el correo del hosting falla, ningún mensaje se pierde).
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * "valor | Etiqueta" por línea => [valor => etiqueta].
 */
function pa_contact_parse_options( string $raw ): array {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' === $parts[0] ) {
			continue;
		}
		$value         = sanitize_title( $parts[0] );
		$out[ $value ] = $parts[1] ?? $parts[0];
	}
	return $out;
}

add_action(
	'init',
	function () {
		register_post_type(
			'pa_mensaje',
			array(
				'labels'          => array(
					'name'          => __( 'Mensajes de contacto', 'power-athletes' ),
					'singular_name' => __( 'Mensaje', 'power-athletes' ),
					'menu_name'     => __( 'Mensajes', 'power-athletes' ),
					'edit_item'     => __( 'Ver mensaje', 'power-athletes' ),
					'not_found'     => __( 'Aún no hay mensajes.', 'power-athletes' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
				'show_in_rest'    => false,
			)
		);
	}
);

/**
 * Respuesta: JSON si el envío viene del script, redirección si no hay JS.
 */
function pa_contact_respond( bool $ok, string $error = '' ): void {
	$wants_json = str_contains( (string) ( $_SERVER['HTTP_ACCEPT'] ?? '' ), 'application/json' ); // phpcs:ignore
	if ( $wants_json ) {
		wp_send_json( array( 'ok' => $ok, 'error' => $error ), $ok ? 200 : 422 );
	}
	$back = wp_get_referer() ?: pa_resolve_internal_url( '/contacto/' );
	wp_safe_redirect( add_query_arg( 'enviado', $ok ? 'ok' : 'error', remove_query_arg( 'enviado', $back ) ) . '#pa-contacto-form' );
	exit;
}

/**
 * Procesa el formulario (con o sin sesión iniciada).
 */
function pa_contact_handle(): void {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- formulario público cacheable; se protege con honeypot y límite por IP.
	if ( ! empty( $_POST['website'] ) ) {
		pa_contact_respond( true ); // Bot.
	}

	$ip  = preg_replace( '/[^0-9a-f:.]/i', '', (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$key = 'pa_contact_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		pa_contact_respond( false, __( 'Has enviado varios mensajes seguidos. Inténtalo de nuevo en unos minutos.', 'power-athletes' ) );
	}

	$clean    = static fn( string $k, int $max = 200 ): string => trim( mb_substr( sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) ), 0, $max ) );
	$nombre   = $clean( 'nombre' );
	$email    = sanitize_email( $clean( 'email' ) );
	$telefono = $clean( 'telefono', 40 );
	$servicio = $clean( 'servicio', 80 );
	$mensaje  = trim( mb_substr( sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ?? '' ) ), 0, 5000 ) );
	$privado  = '1' === ( $_POST['privacidad'] ?? '' );
	$page_id  = absint( $_POST['pagina'] ?? 0 );
	// phpcs:enable

	if ( '' === $nombre || ! is_email( $email ) || '' === $telefono || '' === $servicio || '' === $mensaje || ! $privado ) {
		pa_contact_respond( false, __( 'Revisa los campos obligatorios.', 'power-athletes' ) );
	}

	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$body = sprintf(
		"Nombre: %s\nEmail: %s\nTeléfono: %s\nServicio: %s\nPágina: %s\n\nMensaje:\n%s\n",
		$nombre,
		$email,
		$telefono,
		$servicio,
		$page_id ? get_permalink( $page_id ) : '-',
		$mensaje
	);

	wp_insert_post(
		array(
			'post_type'    => 'pa_mensaje',
			'post_status'  => 'private',
			/* translators: 1: nombre, 2: servicio */
			'post_title'   => sprintf( __( '%1$s · %2$s', 'power-athletes' ), $nombre, $servicio ),
			'post_content' => $body,
		)
	);

	$s    = pa_settings();
	$to   = $s['form_to'] ?: get_option( 'admin_email' );
	$sent = wp_mail(
		$to,
		/* translators: %s: servicio */
		sprintf( __( 'Nuevo contacto web: %s', 'power-athletes' ), $servicio ),
		$body,
		array( 'Reply-To: ' . $nombre . ' <' . $email . '>' )
	);

	if ( ! $sent ) {
		// Aunque el correo falle, el mensaje queda guardado en Mensajes.
		error_log( 'Power Athletes: wp_mail no pudo enviar el formulario de contacto.' ); // phpcs:ignore
	}
	pa_contact_respond( true );
}

add_action( 'admin_post_pa_contact', 'pa_contact_handle' );
add_action( 'admin_post_nopriv_pa_contact', 'pa_contact_handle' );
