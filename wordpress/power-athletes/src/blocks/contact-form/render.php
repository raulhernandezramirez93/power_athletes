<?php
/**
 * Formulario de contacto. Lo procesa inc/contact.php.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a       = $attributes;
$options = pa_contact_parse_options( $a['options'] ?? '' );
$privacy = get_privacy_policy_url() ?: home_url( '/politica-de-privacidad/' );
$status  = isset( $_GET['enviado'] ) ? sanitize_key( wp_unslash( $_GET['enviado'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<div <?php echo pa_wrapper(); // phpcs:ignore ?>>
	<form id="pa-contacto-form" class="form pa-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="pa_contact">
		<input type="hidden" name="pagina" value="<?php echo esc_attr( (string) get_the_ID() ); ?>">
		<div class="field">
			<label for="pa-nombre"><?php esc_html_e( 'Nombre y apellidos *', 'power-athletes' ); ?></label>
			<input id="pa-nombre" name="nombre" type="text" autocomplete="name" required>
		</div>
		<div class="field">
			<label for="pa-email"><?php esc_html_e( 'Email *', 'power-athletes' ); ?></label>
			<input id="pa-email" name="email" type="email" autocomplete="email" required>
		</div>
		<div class="field">
			<label for="pa-telefono"><?php esc_html_e( 'Teléfono *', 'power-athletes' ); ?></label>
			<input id="pa-telefono" name="telefono" type="tel" autocomplete="tel" required>
		</div>
		<div class="field">
			<label for="pa-servicio"><?php esc_html_e( 'Servicio de interés *', 'power-athletes' ); ?></label>
			<select id="pa-servicio" name="servicio" required>
				<option value="" disabled selected><?php esc_html_e( 'Selecciona una opción', 'power-athletes' ); ?></option>
				<?php foreach ( $options as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="field form__full">
			<label for="pa-mensaje"><?php esc_html_e( 'Mensaje *', 'power-athletes' ); ?></label>
			<textarea id="pa-mensaje" name="mensaje" required placeholder="<?php echo esc_attr( $a['messagePlaceholder'] ?? '' ); ?>"></textarea>
		</div>
		<div class="hp-field" aria-hidden="true">
			<label for="pa-website"><?php esc_html_e( 'No rellenar', 'power-athletes' ); ?></label>
			<input id="pa-website" name="website" type="text" tabindex="-1" autocomplete="off">
		</div>
		<label class="checkbox form__full">
			<input type="checkbox" name="privacidad" value="1" required>
			<span>
				<?php
				printf(
					/* translators: %s: enlace a la política de privacidad */
					esc_html__( 'He leído y acepto la %s. *', 'power-athletes' ),
					'<a href="' . esc_url( $privacy ) . '">' . esc_html__( 'política de privacidad', 'power-athletes' ) . '</a>'
				);
				?>
			</span>
		</label>
		<div class="form__full">
			<button type="submit" class="btn btn--primary"><span><?php echo esc_html( $a['submitLabel'] ?? __( 'Enviar mensaje', 'power-athletes' ) ); ?></span><?php echo pa_icon( 'arrow-right' ); // phpcs:ignore ?></button>
		</div>
		<div class="form__full" aria-live="polite" data-form-status>
			<?php if ( 'ok' === $status ) : ?>
				<p class="form-status form-status--ok"><?php esc_html_e( 'Mensaje enviado. Te responderemos lo antes posible.', 'power-athletes' ); ?></p>
			<?php elseif ( 'error' === $status ) : ?>
				<p class="form-status form-status--error"><?php esc_html_e( 'No hemos podido enviar el mensaje. Revisa los campos obligatorios e inténtalo de nuevo.', 'power-athletes' ); ?></p>
			<?php endif; ?>
		</div>
	</form>
</div>
