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
 * @param string[] $only Solo estos slugs (vacío = todas).
 * @return array{created:int, updated:int, skipped:int}
 */
function pa_import_pages( bool $overwrite = false, array $only = array() ): array {
	$result = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
	);
	$ids    = array();

	$pages = pa_demo_pages();
	if ( $only ) {
		$pages = array_intersect_key( $pages, array_flip( $only ) );
	}
	foreach ( $pages as $slug => $page ) {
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
 * ¿Le faltan a la portada los bloques nuevos?
 */
function pa_home_missing_blocks(): array {
	$home = get_post( (int) get_option( 'page_on_front' ) );
	if ( ! $home ) {
		return array();
	}
	return array_values(
		array_filter(
			array( 'power-athletes/athletes', 'power-athletes/google-reviews', 'power-athletes/instagram' ),
			static fn( $name ) => ! has_block( $name, $home )
		)
	);
}

/**
 * Añade a una web ya instalada los bloques nuevos y la página /deportistas/,
 * sin tocar nada de lo que haya editado el cliente: Deportistas va antes del
 * bloque de clubes (si existe) y Reseñas e Instagram antes de la llamada final.
 * Se puede deshacer desde las revisiones de la portada.
 */
function pa_add_new_blocks(): bool {
	pa_import_pages( false, array( 'deportistas' ) );
	$missing = pa_home_missing_blocks();
	if ( ! $missing ) {
		return true;
	}
	$home   = get_post( (int) get_option( 'page_on_front' ) );
	$blocks = parse_blocks( $home->post_content );
	$end    = count( $blocks );
	$clubs  = null;
	foreach ( $blocks as $i => $block ) {
		if ( 'power-athletes/cta' === $block['blockName'] ) {
			$end = $i; // La última llamada a la acción.
		}
		if ( null === $clubs && preg_match( '/clubes\s+que\s+conf/iu', wp_json_encode( $block, JSON_UNESCAPED_UNICODE ) ) ) {
			$clubs = $i;
		}
	}
	$make  = static fn( $name ) => array(
		parse_blocks( pa_block( $name ) )[0],
		parse_blocks( "\n\n" )[0],
	);
	$first = array();
	$rest  = array();
	foreach ( $missing as $name ) {
		if ( 'power-athletes/athletes' === $name ) {
			$first = $make( $name );
		} else {
			$rest = array_merge( $rest, $make( $name ) );
		}
	}
	array_splice( $blocks, $end, 0, $rest );
	array_splice( $blocks, null !== $clubs && $clubs < $end ? $clubs : $end, 0, $first );
	$id = wp_update_post(
		array(
			'ID'           => $home->ID,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		)
	);
	return $id && ! is_wp_error( $id );
}

/**
 * Importación completa.
 */
function pa_import_all( bool $overwrite = false ): array {
	pa_import_images();
	pa_import_logo();
	pa_maybe_pretty_permalinks();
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
	$added  = null;
	if ( isset( $_POST['pa_add_blocks'] ) && check_admin_referer( 'pa_import' ) ) {
		$added = pa_add_new_blocks();
	}
	if ( isset( $_POST['pa_import'] ) && check_admin_referer( 'pa_import' ) ) {
		$result = pa_import_all( ! empty( $_POST['pa_overwrite'] ) );
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Power Athletes: contenido inicial', 'power-athletes' ); ?></h1>
		<?php if ( null !== $added ) : ?>
			<div class="notice notice-<?php echo $added ? 'success' : 'error'; ?>"><p>
				<?php echo $added ? esc_html__( 'Listo. La portada ya tiene los bloques nuevos y existe la página Deportistas.', 'power-athletes' ) : esc_html__( 'No se ha podido actualizar la portada.', 'power-athletes' ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Ver la web', 'power-athletes' ); ?></a>
			</p></div>
		<?php endif; ?>
		<?php if ( get_option( 'pa_demo_imported' ) && ( pa_home_missing_blocks() || ! get_page_by_path( 'deportistas' ) ) ) : ?>
			<h2><?php esc_html_e( 'Bloques nuevos: Deportistas, Reseñas de Google e Instagram', 'power-athletes' ); ?></h2>
			<p><?php esc_html_e( 'Añade los tres bloques al final de la portada y crea la página Deportistas. No cambia nada de lo que ya hay en la web.', 'power-athletes' ); ?></p>
			<form method="post">
				<?php wp_nonce_field( 'pa_import' ); ?>
				<?php submit_button( __( 'Añadir los bloques nuevos', 'power-athletes' ), 'primary', 'pa_add_blocks' ); ?>
			</form>
			<hr>
		<?php endif; ?>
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

/**
 * Aviso tras actualizar el tema en una web que aún no tiene los bloques nuevos.
 */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) || ! current_user_can( 'manage_options' ) || ! get_option( 'pa_demo_imported' ) || 3 !== count( pa_home_missing_blocks() ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info is-dismissible"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
			esc_html__( 'El tema Power Athletes trae bloques nuevos: Deportistas, Reseñas de Google e Instagram.', 'power-athletes' ),
			esc_url( admin_url( 'themes.php?page=pa-importar' ) ),
			esc_html__( 'Añadirlos a la portada', 'power-athletes' )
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
