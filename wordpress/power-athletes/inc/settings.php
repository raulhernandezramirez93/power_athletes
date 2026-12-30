<?php
/**
 * Ajustes › Power Athletes: datos del negocio que usan el pie, la página de
 * contacto, el formulario y los datos estructurados (SEO local).
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * Campos de ajustes: clave => [etiqueta, tipo, ayuda].
 */
function pa_settings_fields(): array {
	return array(
		'legal_name'  => array( __( 'Nombre comercial o razón social', 'power-athletes' ), 'text', __( 'Aparece en el pie (©) y en los datos para Google.', 'power-athletes' ) ),
		'email'       => array( __( 'Email público', 'power-athletes' ), 'email', '' ),
		'phone'       => array( __( 'Teléfono', 'power-athletes' ), 'text', __( 'Ejemplo: +34 600 000 000', 'power-athletes' ) ),
		'street'      => array( __( 'Dirección (calle y número)', 'power-athletes' ), 'text', '' ),
		'postal_code' => array( __( 'Código postal', 'power-athletes' ), 'text', '' ),
		'locality'    => array( __( 'Ciudad', 'power-athletes' ), 'text', '' ),
		'region'      => array( __( 'Provincia / comunidad', 'power-athletes' ), 'text', '' ),
		'lat'         => array( __( 'Latitud (opcional)', 'power-athletes' ), 'text', __( 'Para Google: búscalo en Google Maps, clic derecho sobre el centro.', 'power-athletes' ) ),
		'lng'         => array( __( 'Longitud (opcional)', 'power-athletes' ), 'text', '' ),
		'hours'       => array( __( 'Horario (opcional)', 'power-athletes' ), 'text', __( 'Formato schema.org, separado por comas. Ejemplo: Mo-Fr 07:00-22:00, Sa 09:00-14:00', 'power-athletes' ) ),
		'instagram'   => array( __( 'Instagram (URL)', 'power-athletes' ), 'url', '' ),
		'youtube'     => array( __( 'YouTube (URL)', 'power-athletes' ), 'url', '' ),
		'form_to'     => array( __( 'Email que recibe el formulario', 'power-athletes' ), 'email', __( 'Si lo dejas vacío se usa el email de administración del sitio.', 'power-athletes' ) ),
	);
}

/**
 * Ajustes con valores por defecto.
 */
function pa_settings(): array {
	$defaults = array_fill_keys( array_keys( pa_settings_fields() ), '' );
	$defaults['locality'] = 'Valencia';
	$defaults['region']   = 'Comunidad Valenciana';
	$saved                = get_option( 'pa_settings', array() );
	return array_merge( $defaults, is_array( $saved ) ? array_filter( $saved, 'strlen' ) : array() );
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'pa_settings',
			'pa_settings',
			array(
				'type'              => 'array',
				'sanitize_callback' => function ( $input ) {
					$out = array();
					foreach ( pa_settings_fields() as $key => [ , $type ] ) {
						$value       = is_array( $input ) && isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';
						$out[ $key ] = match ( $type ) {
							'email' => sanitize_email( $value ),
							'url'   => esc_url_raw( $value ),
							default => sanitize_text_field( $value ),
						};
					}
					return $out;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Power Athletes', 'power-athletes' ),
			__( 'Power Athletes', 'power-athletes' ),
			'manage_options',
			'power-athletes',
			'pa_settings_page'
		);
	}
);

/**
 * Pantalla de ajustes.
 */
function pa_settings_page(): void {
	$values = pa_settings();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Power Athletes: datos del negocio', 'power-athletes' ); ?></h1>
		<p><?php esc_html_e( 'Estos datos se muestran en el pie de página, en la página de contacto y en la información que lee Google. Lo que dejes vacío no se muestra.', 'power-athletes' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'pa_settings' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( pa_settings_fields() as $key => [ $label, $type, $help ] ) : ?>
					<tr>
						<th scope="row"><label for="pa-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<input class="regular-text" type="<?php echo esc_attr( $type ); ?>" id="pa-<?php echo esc_attr( $key ); ?>" name="pa_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $values[ $key ] ); ?>">
							<?php if ( $help ) : ?>
								<p class="description"><?php echo esc_html( $help ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
		<?php pa_integrations_settings_section(); ?>
		<?php pa_maintenance_settings_section(); ?>
	</div>
	<?php
}
