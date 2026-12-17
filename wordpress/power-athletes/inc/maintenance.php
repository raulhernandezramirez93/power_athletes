<?php
/**
 * Modo mantenimiento ("Estamos preparando la nueva web").
 *
 * Con el modo activado, los visitantes ven una pantalla de aviso con la marca.
 * La web real la ven:
 *  - los usuarios con sesión iniciada (cualquier perfil);
 *  - quien abra el enlace de vista previa (guarda una cookie 30 días).
 *
 * Se activa en Ajustes › Power Athletes › Modo mantenimiento.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

const PA_PREVIEW_COOKIE = 'pa_vista_previa';

/**
 * Ajustes del modo mantenimiento con valores por defecto.
 */
function pa_maintenance(): array {
	$saved = get_option( 'pa_maintenance', array() );
	$saved = is_array( $saved ) ? $saved : array();
	return array_merge(
		array(
			'enabled' => false,
			'key'     => '',
			'title'   => __( 'Estamos preparando la nueva web', 'power-athletes' ),
			'text'    => __( 'Muy pronto podrás conocer todos nuestros servicios de entrenamiento presencial y online. Mientras tanto, seguimos entrenando.', 'power-athletes' ),
		),
		array_filter( $saved, static fn( $v ) => '' !== $v && null !== $v )
	);
}

/**
 * Clave del enlace de vista previa (se crea la primera vez).
 */
function pa_maintenance_key(): string {
	$m = pa_maintenance();
	if ( '' === $m['key'] ) {
		$m['key'] = wp_generate_password( 12, false );
		update_option( 'pa_maintenance', $m );
	}
	return $m['key'];
}

function pa_maintenance_preview_url(): string {
	return add_query_arg( 'vista_previa', pa_maintenance_key(), home_url( '/' ) );
}

/**
 * ¿Puede esta visita ver la web real?
 */
function pa_maintenance_can_bypass(): bool {
	if ( is_user_logged_in() ) {
		return true;
	}
	$cookie = isset( $_COOKIE[ PA_PREVIEW_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ PA_PREVIEW_COOKIE ] ) ) : '';
	return '' !== $cookie && hash_equals( wp_hash( pa_maintenance_key() ), $cookie );
}

add_action(
	'template_redirect',
	static function () {
		$m = pa_maintenance();

		// Enlace de vista previa: guarda la cookie y limpia la URL.
		if ( isset( $_GET['vista_previa'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$given = sanitize_text_field( wp_unslash( $_GET['vista_previa'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( '' !== $m['key'] && hash_equals( $m['key'], $given ) ) {
				setcookie( PA_PREVIEW_COOKIE, wp_hash( $m['key'] ), time() + 30 * DAY_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true );
				$_COOKIE[ PA_PREVIEW_COOKIE ] = wp_hash( $m['key'] );
				nocache_headers();
				wp_safe_redirect( remove_query_arg( 'vista_previa' ) );
				exit;
			}
		}

		$force = isset( $_GET['ver_mantenimiento'] ) && is_user_logged_in(); // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! $force && ( empty( $m['enabled'] ) || pa_maintenance_can_bypass() ) ) {
			return;
		}
		if ( is_robots() || is_feed() ) {
			return;
		}

		status_header( $force ? 200 : 503 );
		if ( ! $force ) {
			header( 'Retry-After: 86400' );
		}
		nocache_headers();
		pa_maintenance_render( $m );
		exit;
	},
	0
);

/**
 * Pantalla de mantenimiento (HTML independiente, sin JavaScript).
 */
function pa_maintenance_render( array $m ): void {
	$s     = pa_settings();
	$name  = get_bloginfo( 'name' ) ?: 'Power Athletes';
	$font  = PA_URI . '/assets/fonts/';
	$links = array();
	if ( $s['email'] ) {
		$links[] = '<a href="mailto:' . esc_attr( antispambot( $s['email'] ) ) . '">' . esc_html( antispambot( $s['email'] ) ) . '</a>';
	}
	if ( $s['phone'] ) {
		$links[] = '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $s['phone'] ) ) . '">' . esc_html( $s['phone'] ) . '</a>';
	}
	if ( $s['instagram'] ) {
		$links[] = '<a href="' . esc_url( $s['instagram'] ) . '" rel="noopener">Instagram</a>';
	}
	$place = trim( $s['locality'] );
	?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( $m['title'] . ' | ' . $name ); ?></title>
<?php if ( has_site_icon() ) : ?>
<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 32 ) ); ?>">
<?php else : ?>
<link rel="icon" href="<?php echo esc_url( PA_URI . '/assets/brand/icon.png' ); ?>">
<?php endif; ?>
<link rel="preload" href="<?php echo esc_url( $font . 'barlow-condensed-latin-800-normal.woff2' ); ?>" as="font" type="font/woff2" crossorigin>
<style>
@font-face{font-family:"Barlow Condensed";font-weight:800;font-display:swap;src:url(<?php echo esc_url( $font . 'barlow-condensed-latin-800-normal.woff2' ); ?>) format("woff2")}
@font-face{font-family:"Barlow Condensed";font-weight:700;font-display:swap;src:url(<?php echo esc_url( $font . 'barlow-condensed-latin-700-normal.woff2' ); ?>) format("woff2")}
@font-face{font-family:"Inter Variable";font-weight:100 900;font-display:swap;src:url(<?php echo esc_url( $font . 'inter-latin-wght-normal.woff2' ); ?>) format("woff2")}
*,*::before,*::after{box-sizing:border-box}
html,body{margin:0;height:100%}
body{min-height:100svh;display:flex;flex-direction:column;background:#101114;color:#fff;font-family:"Inter Variable",Inter,system-ui,-apple-system,"Segoe UI",sans-serif;-webkit-font-smoothing:antialiased}
.bg{position:fixed;inset:0;z-index:0;background:#101114 url(<?php echo esc_url( PA_URI . '/assets/images/entrenamiento-grupo-sprint-cesped.webp' ); ?>) center/cover no-repeat;transform:scale(1.04);animation:zoom 18s ease-out forwards}
.bg::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(16,17,20,.96) 0%,rgba(16,17,20,.86) 45%,rgba(16,17,20,.55) 100%),linear-gradient(0deg,rgba(16,17,20,.9) 0%,rgba(16,17,20,0) 40%)}
@keyframes zoom{to{transform:scale(1)}}
.wrap{position:relative;z-index:1;flex:1;display:flex;flex-direction:column;width:100%;max-width:1280px;margin:0 auto;padding:32px 24px}
header img{display:block;width:200px;height:auto}
main{flex:1;display:flex;flex-direction:column;justify-content:center;max-width:680px;padding:64px 0}
.eyebrow{display:inline-flex;align-items:center;gap:10px;margin:0 0 20px;font-size:13px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:#b5b8be}
.eyebrow::before{content:"";width:8px;height:8px;border-radius:50%;background:#005cb9;box-shadow:0 0 0 0 rgba(0,92,185,.7);animation:pulse 2s infinite}
@keyframes pulse{70%{box-shadow:0 0 0 10px rgba(0,92,185,0)}100%{box-shadow:0 0 0 0 rgba(0,92,185,0)}}
h1{margin:0;font-family:"Barlow Condensed",sans-serif;font-weight:800;font-size:clamp(44px,8vw,88px);line-height:.95;letter-spacing:-.01em;text-transform:uppercase}
h1 span{color:#005cb9}
p.lead{margin:24px 0 0;font-size:18px;line-height:1.6;color:#d4d6da;max-width:560px}
.bar{position:relative;height:3px;width:min(320px,100%);margin-top:40px;background:#30343a;overflow:hidden;border-radius:2px}
.bar::after{content:"";position:absolute;inset:0;width:40%;background:#005cb9;animation:run 2.4s cubic-bezier(.65,0,.35,1) infinite}
@keyframes run{from{transform:translateX(-100%)}to{transform:translateX(260%)}}
.contact{display:flex;flex-wrap:wrap;gap:12px;margin-top:40px}
.contact a{display:inline-flex;align-items:center;min-height:44px;padding:0 20px;border:1px solid #30343a;border-radius:4px;color:#fff;text-decoration:none;font-weight:500;font-size:15px;background:rgba(16,17,20,.5);transition:border-color .2s,background .2s}
.contact a:first-child{background:#005cb9;border-color:#005cb9}
.contact a:hover{border-color:#005cb9}
.contact a:first-child:hover{background:#004a96}
footer{display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;padding-top:24px;border-top:1px solid #30343a;font-size:13px;color:#8b9098}
footer a{color:#8b9098;text-decoration:none}
footer a:hover{color:#fff}
a:focus-visible{outline:2px solid #005cb9;outline-offset:3px}
@media (prefers-reduced-motion:reduce){.bg,.bar::after,.eyebrow::before{animation:none}.bg{transform:none}}
@media (max-width:600px){header img{width:160px}p.lead{font-size:16px}.contact a{flex:1 1 100%;justify-content:center}}
</style>
</head>
<body>
<div class="bg" aria-hidden="true"></div>
<div class="wrap">
	<header><img src="<?php echo esc_url( PA_URI . '/assets/brand/power-athletes-logo.png' ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="750" height="163"></header>
	<main>
		<p class="eyebrow"><?php esc_html_e( 'Web en construcción', 'power-athletes' ); ?></p>
		<h1><?php echo wp_kses( pa_maintenance_title( $m['title'] ), array( 'span' => array() ) ); ?></h1>
		<p class="lead"><?php echo esc_html( $m['text'] ); ?></p>
		<div class="bar" role="presentation"></div>
		<?php if ( $links ) : ?>
			<div class="contact"><?php echo implode( '', $links ); // phpcs:ignore ?></div>
		<?php endif; ?>
	</main>
	<footer>
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . ( $s['legal_name'] ?: $name ) ); ?><?php echo $place ? ' · ' . esc_html( $place ) : ''; ?></span>
		<a href="<?php echo esc_url( wp_login_url( home_url( '/' ) ) ); ?>" rel="nofollow"><?php esc_html_e( 'Acceso', 'power-athletes' ); ?></a>
	</footer>
</div>
</body>
</html>
	<?php
}

/**
 * Pone en azul la última palabra del título ("…la nueva <span>web</span>").
 */
function pa_maintenance_title( string $title ): string {
	$title = esc_html( $title );
	$pos   = strrpos( $title, ' ' );
	return false === $pos ? $title : substr( $title, 0, $pos + 1 ) . '<span>' . substr( $title, $pos + 1 ) . '</span>';
}

/* -------------------------------------------------------------------------
 * Ajustes
 * ---------------------------------------------------------------------- */

add_action(
	'admin_init',
	static function () {
		register_setting(
			'pa_maintenance',
			'pa_maintenance',
			array(
				'type'              => 'array',
				'sanitize_callback' => static function ( $input ) {
					$old = pa_maintenance();
					$in  = is_array( $input ) ? wp_unslash( $input ) : array();
					return array(
						'enabled' => ! empty( $in['enabled'] ),
						'key'     => ! empty( $in['new_key'] ) || '' === $old['key'] ? wp_generate_password( 12, false ) : $old['key'],
						'title'   => sanitize_text_field( $in['title'] ?? '' ),
						'text'    => sanitize_textarea_field( $in['text'] ?? '' ),
					);
				},
			)
		);
	}
);

/**
 * Sección del modo mantenimiento en Ajustes › Power Athletes.
 */
function pa_maintenance_settings_section(): void {
	$m = pa_maintenance();
	pa_maintenance_key();
	?>
	<hr>
	<h2 id="mantenimiento"><?php esc_html_e( 'Modo mantenimiento', 'power-athletes' ); ?></h2>
	<p><?php esc_html_e( 'Mientras esté activado, los visitantes ven una pantalla de "Estamos preparando la nueva web". Tú y cualquier usuario con sesión iniciada veis la web real. Para enseñársela a alguien sin darle usuario, pásale el enlace de vista previa.', 'power-athletes' ); ?></p>
	<form method="post" action="options.php">
		<?php settings_fields( 'pa_maintenance' ); ?>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Estado', 'power-athletes' ); ?></th>
				<td><label><input type="checkbox" name="pa_maintenance[enabled]" value="1" <?php checked( $m['enabled'] ); ?>> <?php esc_html_e( 'Activar el modo mantenimiento', 'power-athletes' ); ?></label></td>
			</tr>
			<tr>
				<th scope="row"><label for="pa-m-title"><?php esc_html_e( 'Título', 'power-athletes' ); ?></label></th>
				<td><input class="regular-text" id="pa-m-title" name="pa_maintenance[title]" value="<?php echo esc_attr( $m['title'] ); ?>"><p class="description"><?php esc_html_e( 'La última palabra sale en azul.', 'power-athletes' ); ?></p></td>
			</tr>
			<tr>
				<th scope="row"><label for="pa-m-text"><?php esc_html_e( 'Texto', 'power-athletes' ); ?></label></th>
				<td><textarea class="large-text" rows="3" id="pa-m-text" name="pa_maintenance[text]"><?php echo esc_textarea( $m['text'] ); ?></textarea><p class="description"><?php esc_html_e( 'Debajo se muestran el email, el teléfono e Instagram de los datos del negocio, si están rellenos.', 'power-athletes' ); ?></p></td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Enlace de vista previa', 'power-athletes' ); ?></th>
				<td>
					<input class="large-text code" readonly onclick="this.select()" value="<?php echo esc_attr( pa_maintenance_preview_url() ); ?>">
					<p class="description"><?php esc_html_e( 'Quien lo abra verá la web real durante 30 días en ese navegador, sin necesidad de usuario.', 'power-athletes' ); ?></p>
					<label><input type="checkbox" name="pa_maintenance[new_key]" value="1"> <?php esc_html_e( 'Crear un enlace nuevo (el anterior deja de funcionar)', 'power-athletes' ); ?></label>
				</td>
			</tr>
		</table>
		<p>
			<?php submit_button( __( 'Guardar modo mantenimiento', 'power-athletes' ), 'primary', 'submit', false ); ?>
			<a class="button" href="<?php echo esc_url( add_query_arg( 'ver_mantenimiento', '1', home_url( '/' ) ) ); ?>" target="_blank"><?php esc_html_e( 'Ver la pantalla de mantenimiento', 'power-athletes' ); ?></a>
		</p>
	</form>
	<?php
}

/**
 * Aviso en la barra superior mientras está activado.
 */
add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ) {
		if ( empty( pa_maintenance()['enabled'] ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$bar->add_node(
			array(
				'id'    => 'pa-maintenance',
				'title' => __( 'Mantenimiento activado', 'power-athletes' ),
				'href'  => admin_url( 'options-general.php?page=power-athletes#mantenimiento' ),
				'meta'  => array( 'html' => '<style>#wp-admin-bar-pa-maintenance>.ab-item{background:#b32d2e!important;color:#fff!important}</style>' ),
			)
		);
	},
	100
);
