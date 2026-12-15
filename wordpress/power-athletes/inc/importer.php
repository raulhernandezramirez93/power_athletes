<?php
/**
 * Importador del contenido inicial: sube las fotos a la Biblioteca de medios,
 * crea las 19 páginas de la web con sus bloques y SEO, y configura portada,
 * enlaces permanentes y logotipo.
 *
 * Desde el panel: Apariencia › Contenido inicial.
 * Desde la terminal: wp power-athletes importar [--sobrescribir].
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sube las fotos del tema a la Biblioteca de medios (una sola vez).
 */
function pa_import_images(): array {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$ids = get_option( 'pa_demo_images', array() );
	$ids = is_array( $ids ) ? $ids : array();

	foreach ( pa_demo_photos() as $key => [ $file, $alt ] ) {
		if ( ! empty( $ids[ $key ] ) && wp_attachment_is_image( (int) $ids[ $key ] ) ) {
			continue;
		}
		$source = PA_DIR . '/assets/images/' . $file . '.webp';
		$tmp    = wp_tempnam( $file . '.webp' );
		copy( $source, $tmp );
		$id = media_handle_sideload(
			array(
				'name'     => $file . '.webp',
				'tmp_name' => $tmp,
			),
			0,
			$alt
		);
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			continue;
		}
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		$ids[ $key ] = $id;
	}
	update_option( 'pa_demo_images', $ids, false );
	return $ids;
}

/**
 * Logotipo en Apariencia › Identidad del sitio (si no hay ninguno).
 */
function pa_import_logo(): void {
	if ( get_theme_mod( 'custom_logo' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( 'power-athletes-logo.png' );
	copy( PA_DIR . '/assets/brand/power-athletes-logo.png', $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'power-athletes-logo.png',
			'tmp_name' => $tmp,
		),
		0,
		'Power Athletes'
	);
	if ( ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', 'Power Athletes' );
		set_theme_mod( 'custom_logo', $id );
	}
}

/**
 * Crea (o actualiza con $overwrite) las páginas.
 *
 * @return array{created:int, updated:int, skipped:int}
 */
function pa_import_pages( bool $overwrite = false ): array {
	$result = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
	);
	$ids    = array();

	foreach ( pa_demo_pages() as $slug => $page ) {
		[ $title, $parent, $content_cb ] = $page;
		$seo_title                       = $page[3] ?? '';
		$seo_desc                        = $page[4] ?? '';
		$template                        = $page[5] ?? '';
		$noindex                         = $page[6] ?? false;
		$parent_id                       = $parent ? ( $ids[ $parent ] ?? 0 ) : 0;

		$existing = get_posts(
			array(
				'post_type'      => 'page',
				'name'           => $slug,
				'post_parent'    => $parent_id,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		$id       = $existing ? (int) $existing[0] : 0;

		if ( $id && ! $overwrite ) {
			$ids[ $slug ] = $id;
			++$result['skipped'];
			continue;
		}

		$data = array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_parent'  => $parent_id,
			'post_content' => wp_slash( call_user_func( $content_cb ) ),
			'menu_order'   => count( $ids ),
		);
		if ( $id ) {
			$data['ID'] = $id;
			wp_update_post( $data );
			++$result['updated'];
		} else {
			$id = (int) wp_insert_post( $data );
			++$result['created'];
		}
		$ids[ $slug ] = $id;

		update_post_meta( $id, 'pa_seo_title', $seo_title );
		update_post_meta( $id, 'pa_seo_description', $seo_desc );
		if ( $noindex ) {
			update_post_meta( $id, 'pa_noindex', true );
		}
		if ( $template ) {
			update_post_meta( $id, '_wp_page_template', $template );
		}
	}

	// Portada y política de privacidad.
	if ( ! empty( $ids['inicio'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
	}
	if ( ! empty( $ids['politica-de-privacidad'] ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['politica-de-privacidad'] );
	}

	return $result;
}

/**
 * Importación completa.
 */
function pa_import_all( bool $overwrite = false ): array {
	pa_import_images();
	pa_import_logo();
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	if ( 'Just another WordPress site' === get_option( 'blogdescription' ) || 'Otro sitio realizado con WordPress' === get_option( 'blogdescription' ) || '' === get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Centro de preparación física en Valencia. Entrenamiento individual y en grupos, evaluaciones de rendimiento, periodos transitorios, asesoramiento y programas online para deportistas.' );
	}
	$result = pa_import_pages( $overwrite );
	flush_rewrite_rules();
	update_option( 'pa_demo_imported', time(), false );
	return $result;
}

/* -------------------------------------------------------------------------
 * Pantalla en el panel
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page(
			__( 'Contenido inicial', 'power-athletes' ),
			__( 'Contenido inicial', 'power-athletes' ),
			'manage_options',
			'pa-importar',
			'pa_import_screen'
		);
	}
);

function pa_import_screen(): void {
	$result = null;
	if ( isset( $_POST['pa_import'] ) && check_admin_referer( 'pa_import' ) ) {
		$result = pa_import_all( ! empty( $_POST['pa_overwrite'] ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Power Athletes: contenido inicial', 'power-athletes' ); ?></h1>
		<?php if ( $result ) : ?>
			<div class="notice notice-success"><p>
				<?php
				printf(
					/* translators: 1: creadas, 2: actualizadas, 3: sin tocar */
					esc_html__( 'Listo. Páginas creadas: %1$d. Actualizadas: %2$d. Ya existían y no se han tocado: %3$d.', 'power-athletes' ),
					(int) $result['created'],
					(int) $result['updated'],
					(int) $result['skipped']
				);
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ver la web', 'power-athletes' ); ?></a>
			</p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Crea las páginas de la web (Inicio, Presencial, Online, programas, Quiénes somos, Contacto y legales) con todos sus bloques y textos, sube las fotos a la Biblioteca de medios, pone el logotipo y configura la portada.', 'power-athletes' ); ?></p>
		<p><?php esc_html_e( 'Las páginas que ya existen no se modifican, salvo que marques la casilla.', 'power-athletes' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'pa_import' ); ?>
			<p><label><input type="checkbox" name="pa_overwrite" value="1"> <?php esc_html_e( 'Sobrescribir las páginas existentes con el contenido original (se pierden los cambios hechos en ellas).', 'power-athletes' ); ?></label></p>
			<?php submit_button( __( 'Importar contenido', 'power-athletes' ), 'primary', 'pa_import' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Aviso tras activar el tema si aún no se ha importado.
 */
add_action(
	'admin_notices',
	function () {
		if ( get_option( 'pa_demo_imported' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && 'appearance_page_pa-importar' === $screen->id ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
			esc_html__( 'Tema Power Athletes activado. Carga las páginas de la web con un clic:', 'power-athletes' ),
			esc_url( admin_url( 'themes.php?page=pa-importar' ) ),
			esc_html__( 'Importar contenido inicial', 'power-athletes' )
		);
	}
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Importa el contenido inicial de Power Athletes.
	 *
	 * ## OPTIONS
	 *
	 * [--sobrescribir]
	 * : Reemplaza el contenido de las páginas que ya existen.
	 */
	WP_CLI::add_command(
		'power-athletes importar',
		function ( $args, $assoc ) {
			$r = pa_import_all( ! empty( $assoc['sobrescribir'] ) );
			WP_CLI::success( sprintf( 'Creadas: %d, actualizadas: %d, sin tocar: %d', $r['created'], $r['updated'], $r['skipped'] ) );
		}
	);
}
