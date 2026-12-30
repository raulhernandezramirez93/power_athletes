<?php
/**
 * Ajustes › Power Athletes › Reseñas de Google e Instagram.
 *
 * Las claves se guardan en la base de datos, se usan solo desde el servidor y
 * nunca se imprimen en la web ni se vuelven a mostrar enteras en el panel.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ajustes de Google. La clave también puede ir en wp-config.php:
 * define( 'PA_GOOGLE_API_KEY', '...' );
 */
function pa_google_settings(): array {
	$saved = get_option( 'pa_google', array() );
	$s     = array_merge(
		array(
			'api_key'   => '',
			'place_id'  => '',
			'url'       => '',
			'daily_max' => 30,
		),
		is_array( $saved ) ? $saved : array()
	);
	if ( defined( 'PA_GOOGLE_API_KEY' ) && PA_GOOGLE_API_KEY ) {
		$s['api_key'] = (string) PA_GOOGLE_API_KEY;
	}
	return $s;
}

/**
 * Error de una respuesta HTTP en texto, sin claves.
 */
function pa_http_error( $response ): string {
	if ( is_wp_error( $response ) ) {
		return $response->get_error_message();
	}
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	return sprintf( '%d %s', wp_remote_retrieve_response_code( $response ), sanitize_text_field( $body['error']['message'] ?? '' ) );
}

add_action(
	'admin_post_pa_integrations',
	static function () {
		check_admin_referer( 'pa_integrations' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'power-athletes' ), 403 );
		}
		$in     = wp_unslash( $_POST );
		$google = get_option( 'pa_google', array() );
		$google = is_array( $google ) ? $google : array();
		$key    = sanitize_text_field( $in['google_key'] ?? '' );
		if ( ! empty( $in['google_forget'] ) ) {
			$google['api_key'] = '';
		} elseif ( '' !== $key ) {
			$google['api_key'] = $key; // Vacío = conservar la guardada.
		}
		$google['place_id']  = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $in['google_place'] ?? '' ) );
		$google['url']       = esc_url_raw( $in['google_url'] ?? '' );
		$google['daily_max'] = max( 1, absint( $in['google_max'] ?? 30 ) );
		update_option( 'pa_google', $google, false );

		$token = sanitize_text_field( $in['instagram_token'] ?? '' );
		if ( ! empty( $in['instagram_forget'] ) ) {
			pa_instagram_disconnect();
		} elseif ( '' !== $token ) {
			pa_instagram_disconnect();
			update_option(
				'pa_instagram_token',
				array(
					'token'   => $token,
					'renewed' => time(),
				),
				false
			);
		}

		// Comprueba las dos conexiones y deja el resultado para mostrarlo.
		$notes = array();
		$s     = pa_google_settings();
		if ( $s['api_key'] && $s['place_id'] ) {
			$data    = pa_google_fetch();
			$notes[] = is_wp_error( $data )
				? array( 'error', 'Google: ' . $data->get_error_message() )
				/* translators: 1: valoración media, 2: número de reseñas */
				: array( 'success', sprintf( __( 'Google conectado: %1$s de media y %2$d reseñas.', 'power-athletes' ), number_format_i18n( (float) ( $data['rating'] ?? 0 ), 1 ), (int) ( $data['userRatingCount'] ?? 0 ) ) );
		}
		if ( pa_instagram_token() ) {
			$result  = pa_instagram_sync();
			$notes[] = is_wp_error( $result )
				? array( 'error', 'Instagram: ' . $result->get_error_message() )
				/* translators: %s: cuenta de Instagram */
				: array( 'success', sprintf( __( 'Instagram conectado: @%s. Publicaciones actualizadas.', 'power-athletes' ), pa_instagram_feed()['username'] ) );
		}
		$notes[] = array( 'success', __( 'Ajustes guardados.', 'power-athletes' ) );
		set_transient( 'pa_integrations_notes_' . get_current_user_id(), $notes, 60 );
		wp_safe_redirect( admin_url( 'options-general.php?page=power-athletes#integraciones' ) );
		exit;
	}
);

/**
 * Qué se está mostrando y desde dónde.
 *
 * @return array<int, array{0:string, 1:bool, 2:string, 3:string}> Nombre, si funciona, texto y enlace.
 */
function pa_integrations_status(): array {
	$data = pa_trustindex_data();
	if ( $data ) {
		/* translators: 1: valoración media, 2: total de reseñas, 3: reseñas del carrusel */
		$google = sprintf( __( 'Conectado con Widgets for Google Reviews: %1$s de media, %2$s reseñas en Google y %3$d en el carrusel.', 'power-athletes' ), number_format_i18n( $data['rating'], 1 ), number_format_i18n( $data['userRatingCount'] ), count( $data['reviews'] ) );
	} elseif ( pa_google_ready() ) {
		$google = __( 'Conectado con clave de Google.', 'power-athletes' );
	} else {
		$google = pa_trustindex_active()
			? __( 'Widgets for Google Reviews está activo, pero no tiene ninguna ficha conectada con reseñas descargadas.', 'power-athletes' )
			: __( 'Instala y conecta el plugin Widgets for Google Reviews.', 'power-athletes' );
	}
	$posts = pa_spotlight_posts();
	if ( $posts ) {
		/* translators: 1: cuenta, 2: número de publicaciones */
		$instagram = sprintf( __( 'Conectado con Spotlight: @%1$s, %2$d publicaciones en la web.', 'power-athletes' ), pa_spotlight_username(), count( $posts ) );
	} elseif ( pa_instagram_posts() ) {
		$instagram = __( 'Conectado con token de Instagram.', 'power-athletes' );
	} else {
		$instagram = pa_spotlight_active()
			? __( 'Spotlight está activo, pero aún no ha importado publicaciones con foto. Necesita una cuenta conectada y un feed creado con ella.', 'power-athletes' )
			: __( 'Instala y conecta el plugin Spotlight - Social Media Feeds.', 'power-athletes' );
	}
	return array(
		array( __( 'Google', 'power-athletes' ), $data || pa_google_ready(), $google, pa_trustindex_active() ? admin_url( 'admin.php?page=wp-reviews-plugin-for-google/settings.php' ) : '' ),
		array( __( 'Instagram', 'power-athletes' ), (bool) pa_instagram_posts(), $instagram, pa_spotlight_active() ? admin_url( 'admin.php?page=spotlight-instagram' ) : '' ),
	);
}

/**
 * Sección en Ajustes › Power Athletes.
 */
function pa_integrations_settings_section(): void {
	$g     = pa_google_settings();
	$const = defined( 'PA_GOOGLE_API_KEY' ) && PA_GOOGLE_API_KEY;
	$token = pa_instagram_token();
	$feed  = pa_instagram_feed();
	$notes = get_transient( 'pa_integrations_notes_' . get_current_user_id() );
	delete_transient( 'pa_integrations_notes_' . get_current_user_id() );
	$saved = static fn( $secret ) => $secret ? sprintf( /* translators: %s: final de la clave */ __( 'Guardada (termina en %s)', 'power-athletes' ), substr( $secret, -4 ) ) : '';
	?>
	<hr>
	<h2 id="integraciones"><?php esc_html_e( 'Reseñas de Google e Instagram', 'power-athletes' ); ?></h2>
	<?php foreach ( is_array( $notes ) ? $notes : array() as [ $type, $text ] ) : ?>
		<div class="notice notice-<?php echo esc_attr( $type ); ?> inline"><p><?php echo esc_html( $text ); ?></p></div>
	<?php endforeach; ?>
	<p><?php esc_html_e( 'Los bloques usan las cuentas que ya tienes conectadas en estos dos plugins, sin claves. Si no hay nada que mostrar, los visitantes no ven el bloque.', 'power-athletes' ); ?></p>
	<table class="form-table" role="presentation">
		<?php foreach ( pa_integrations_status() as [ $name, $ok, $text, $link ] ) : ?>
			<tr>
				<th scope="row"><?php echo esc_html( $name ); ?></th>
				<td><p><span class="dashicons dashicons-<?php echo $ok ? 'yes-alt' : 'warning'; ?>" style="color:<?php echo $ok ? '#008a20' : '#996800'; ?>" aria-hidden="true"></span> <?php echo esc_html( $text ); ?>
				<?php if ( $link ) : ?>
					<a href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'Abrir el plugin', 'power-athletes' ); ?></a>
				<?php endif; ?>
				</p></td>
			</tr>
		<?php endforeach; ?>
	</table>
	<details<?php echo $notes || $token || $g['api_key'] ? ' open' : ''; ?>>
	<summary style="cursor:pointer"><strong><?php esc_html_e( 'Opcional: enlace a la ficha y conexión con claves, sin plugins', 'power-athletes' ); ?></strong></summary>
	<p><?php esc_html_e( 'Las claves solo se usan si el plugin correspondiente no tiene contenido. Nunca se envían al navegador de los visitantes.', 'power-athletes' ); ?></p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" autocomplete="off">
		<input type="hidden" name="action" value="pa_integrations">
		<?php wp_nonce_field( 'pa_integrations' ); ?>
		<h3><?php esc_html_e( 'Google', 'power-athletes' ); ?></h3>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="pa-g-key"><?php esc_html_e( 'Clave de API (Places API New)', 'power-athletes' ); ?></label></th>
				<td>
					<?php if ( $const ) : ?>
						<p><?php esc_html_e( 'Definida en wp-config.php.', 'power-athletes' ); ?></p>
					<?php else : ?>
						<input class="regular-text" type="password" id="pa-g-key" name="google_key" autocomplete="new-password" placeholder="<?php echo esc_attr( $saved( $g['api_key'] ) ); ?>">
						<?php if ( $g['api_key'] ) : ?>
							<label><input type="checkbox" name="google_forget" value="1"> <?php esc_html_e( 'Borrar la clave', 'power-athletes' ); ?></label>
						<?php endif; ?>
					<?php endif; ?>
					<p class="description"><?php esc_html_e( 'En Google Cloud, con la cuenta de Power Athletes: activa "Places API (New)", crea una clave y limítala a esa API y a la IP del servidor.', 'power-athletes' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="pa-g-place"><?php esc_html_e( 'Place ID de la ficha', 'power-athletes' ); ?></label></th>
				<td><input class="regular-text" type="text" id="pa-g-place" name="google_place" value="<?php echo esc_attr( $g['place_id'] ); ?>">
				<p class="description"><a href="https://developers.google.com/maps/documentation/places/web-service/place-id" target="_blank" rel="noopener"><?php esc_html_e( 'Buscar el Place ID', 'power-athletes' ); ?></a></p></td>
			</tr>
			<tr>
				<th scope="row"><label for="pa-g-url"><?php esc_html_e( 'Enlace a la ficha de Google (opcional)', 'power-athletes' ); ?></label></th>
				<td><input class="regular-text" type="url" id="pa-g-url" name="google_url" value="<?php echo esc_attr( $g['url'] ); ?>">
				<p class="description"><?php esc_html_e( 'Destino del botón "Ver todas las reseñas en Google". Vacío = la página de reseñas de la ficha conectada.', 'power-athletes' ); ?></p></td>
			</tr>
			<tr>
				<th scope="row"><label for="pa-g-max"><?php esc_html_e( 'Máximo de consultas al día', 'power-athletes' ); ?></label></th>
				<td><input class="small-text" type="number" min="1" id="pa-g-max" name="google_max" value="<?php echo (int) $g['daily_max']; ?>">
				<p class="description">
					<?php
					$usage = pa_google_usage();
					printf(
						/* translators: %d: consultas de hoy */
						esc_html__( 'Hoy: %d. Google no permite guardar las reseñas, así que se consultan cada vez que un visitante llega a ese bloque. Las primeras 1.000 consultas del mes son gratis y después cuestan unos 25 $ por cada 1.000. Con 30 al día no se paga nada. Al llegar al máximo, el bloque enseña solo el botón a Google.', 'power-athletes' ),
						(int) $usage['count']
					);
					?>
				</p></td>
			</tr>
		</table>
		<h3><?php esc_html_e( 'Instagram', 'power-athletes' ); ?></h3>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><label for="pa-ig-token"><?php esc_html_e( 'Token de acceso', 'power-athletes' ); ?></label></th>
				<td>
					<input class="regular-text" type="password" id="pa-ig-token" name="instagram_token" autocomplete="new-password" placeholder="<?php echo esc_attr( $saved( $token ) ); ?>">
					<?php if ( $token ) : ?>
						<label><input type="checkbox" name="instagram_forget" value="1"> <?php esc_html_e( 'Desconectar', 'power-athletes' ); ?></label>
					<?php endif; ?>
					<p class="description"><?php esc_html_e( 'La cuenta debe ser profesional (empresa o creador). En developers.facebook.com, crea una app con "Instagram API con inicio de sesión en Instagram" y genera el token de la cuenta (permiso instagram_business_basic). La web lo renueva sola.', 'power-athletes' ); ?></p>
					<?php if ( $token ) : ?>
						<p>
							<?php
							echo $feed['synced']
								/* translators: 1: cuenta, 2: hace cuánto */
								? esc_html( sprintf( __( 'Cuenta: @%1$s. Última actualización hace %2$s (se hace cada hora).', 'power-athletes' ), $feed['username'], human_time_diff( $feed['synced'] ) ) )
								: esc_html__( 'Aún no se ha podido leer la cuenta.', 'power-athletes' );
							?>
						</p>
						<?php if ( $feed['error'] ) : ?>
							<p style="color:#b32d2e"><?php echo esc_html( $feed['error'] ); ?></p>
						<?php endif; ?>
					<?php endif; ?>
				</td>
			</tr>
		</table>
		<?php submit_button( __( 'Guardar y comprobar conexiones', 'power-athletes' ) ); ?>
	</form>
	</details>
	<?php
}
