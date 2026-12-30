<?php
/**
 * Deportistas: apartado del panel y fuente de datos única para la portada
 * (destacados) y la página /deportistas/ (todos).
 *
 * No tienen página propia: solo se muestran en las tarjetas de los bloques.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

const PA_ATHLETE = 'pa_athlete';
const PA_SPORT   = 'pa_sport';

add_action(
	'after_setup_theme',
	static function () {
		// Dos tamaños 4:5 con el mismo recorte, para que WordPress genere srcset.
		add_image_size( 'pa-athlete', 800, 1000, array( 'center', 'top' ) );
		add_image_size( 'pa-athlete-small', 400, 500, array( 'center', 'top' ) );
	}
);

add_action(
	'init',
	static function () {
		register_post_type(
			PA_ATHLETE,
			array(
				'labels'          => array(
					'name'                  => __( 'Deportistas', 'power-athletes' ),
					'singular_name'         => __( 'Deportista', 'power-athletes' ),
					'menu_name'             => __( 'Deportistas', 'power-athletes' ),
					'all_items'             => __( 'Todos los deportistas', 'power-athletes' ),
					'add_new'               => __( 'Añadir deportista', 'power-athletes' ),
					'add_new_item'          => __( 'Añadir deportista', 'power-athletes' ),
					'new_item'              => __( 'Nuevo deportista', 'power-athletes' ),
					'edit_item'             => __( 'Editar deportista', 'power-athletes' ),
					'search_items'          => __( 'Buscar deportistas', 'power-athletes' ),
					'not_found'             => __( 'Aún no hay deportistas.', 'power-athletes' ),
					'not_found_in_trash'    => __( 'No hay deportistas en la papelera.', 'power-athletes' ),
					'featured_image'        => __( 'Fotografía', 'power-athletes' ),
					'set_featured_image'    => __( 'Elegir fotografía', 'power-athletes' ),
					'remove_featured_image' => __( 'Quitar fotografía', 'power-athletes' ),
					'use_featured_image'    => __( 'Usar como fotografía', 'power-athletes' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-groups',
				'menu_position'   => 21,
				'supports'        => array( 'title', 'thumbnail' ),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);
		register_taxonomy(
			PA_SPORT,
			PA_ATHLETE,
			array(
				'labels'       => array(
					'name'          => __( 'Disciplinas', 'power-athletes' ),
					'singular_name' => __( 'Disciplina', 'power-athletes' ),
					'add_new_item'  => __( 'Añadir disciplina', 'power-athletes' ),
					'edit_item'     => __( 'Editar disciplina', 'power-athletes' ),
					'update_item'   => __( 'Guardar disciplina', 'power-athletes' ),
					'search_items'  => __( 'Buscar disciplinas', 'power-athletes' ),
					'not_found'     => __( 'Aún no hay disciplinas.', 'power-athletes' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => false,
				'hierarchical' => false,
				'meta_box_cb'  => false, // Se elige en la ficha con un desplegable.
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Datos
 * ---------------------------------------------------------------------- */

/**
 * Deportistas publicados, en el orden del panel.
 *
 * @param bool $featured Solo los destacados.
 * @param int  $limit    Máximo (-1 = todos).
 * @return array<int, array{id:int, name:string, sport:string, sport_slug:string, club:string, position:string, photo:int}>
 */
function pa_athletes( bool $featured = false, int $limit = -1 ): array {
	$args = array(
		'post_type'      => PA_ATHLETE,
		'post_status'    => 'publish',
		'posts_per_page' => $limit,
		'no_found_rows'  => true,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	);
	if ( $featured ) {
		$args['meta_key']   = 'pa_featured'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$query = new WP_Query( $args );
	update_post_thumbnail_cache( $query );

	return array_map(
		static function ( WP_Post $post ) {
			$terms = get_the_terms( $post, PA_SPORT );
			$term  = is_array( $terms ) ? reset( $terms ) : null;
			return array(
				'id'         => $post->ID,
				'name'       => $post->post_title,
				'sport'      => $term ? $term->name : '',
				'sport_slug' => $term ? $term->slug : '',
				'club'       => (string) get_post_meta( $post->ID, 'pa_club', true ),
				'position'   => (string) get_post_meta( $post->ID, 'pa_position', true ),
				'photo'      => (int) get_post_thumbnail_id( $post ),
			);
		},
		$query->posts
	);
}

/**
 * Tarjeta de deportista: la misma en la portada y en /deportistas/.
 */
function pa_athlete_card( array $athlete, string $tag, string $sizes ): string {
	$meta = implode( ' · ', array_filter( array( $athlete['club'], $athlete['position'] ), 'strlen' ) );
	$alt  = $athlete['name'] . ( $athlete['sport'] ? ', ' . $athlete['sport'] : '' );
	return sprintf(
		'<li class="athlete" data-reveal data-name="%1$s" data-sport="%2$s"><article class="athlete-card"><div class="athlete-card__media">%3$s</div><div class="athlete-card__body"><%4$s class="athlete-card__name">%5$s</%4$s>%6$s%7$s</div></article></li>',
		esc_attr( $athlete['name'] ),
		esc_attr( $athlete['sport_slug'] ),
		pa_media(
			array(
				'id'  => $athlete['photo'],
				'alt' => $alt,
			),
			array(
				'size'  => 'pa-athlete',
				'sizes' => $sizes,
			)
		),
		tag_escape( $tag ),
		esc_html( $athlete['name'] ),
		$athlete['sport'] ? '<p class="athlete-card__sport">' . esc_html( $athlete['sport'] ) . '</p>' : '',
		'' !== $meta ? '<p class="athlete-card__meta">' . esc_html( $meta ) . '</p>' : ''
	);
}

/* -------------------------------------------------------------------------
 * Ficha del deportista en el panel
 * ---------------------------------------------------------------------- */

add_filter(
	'enter_title_here',
	static fn( $text, $post ) => PA_ATHLETE === $post->post_type ? __( 'Nombre y apellidos', 'power-athletes' ) : $text,
	10,
	2
);

add_action(
	'add_meta_boxes_' . PA_ATHLETE,
	static function () {
		add_meta_box( 'pa-athlete', __( 'Datos del deportista', 'power-athletes' ), 'pa_athlete_metabox', PA_ATHLETE, 'normal', 'high' );
	}
);

/**
 * Orden por defecto de un deportista nuevo: el último (de 10 en 10, para poder
 * colocar otro en medio sin renumerar).
 */
function pa_athlete_next_order(): int {
	global $wpdb;
	$max = (int) $wpdb->get_var( $wpdb->prepare( "SELECT MAX(menu_order) FROM {$wpdb->posts} WHERE post_type = %s AND post_status NOT IN ('trash','auto-draft')", PA_ATHLETE ) ); // phpcs:ignore WordPress.DB
	return $max + 10;
}

function pa_athlete_metabox( WP_Post $post ): void {
	$is_new  = 'auto-draft' === $post->post_status;
	$terms   = get_the_terms( $post, PA_SPORT );
	$current = is_array( $terms ) ? reset( $terms )->term_id : 0;
	$sports  = get_terms(
		array(
			'taxonomy'   => PA_SPORT,
			'hide_empty' => false,
		)
	);
	wp_nonce_field( 'pa_athlete', 'pa_athlete_nonce' );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row"><label for="pa-sport"><?php esc_html_e( 'Disciplina deportiva', 'power-athletes' ); ?></label></th>
			<td>
				<select id="pa-sport" name="pa_sport">
					<option value="0"><?php esc_html_e( '— Selecciona —', 'power-athletes' ); ?></option>
					<?php foreach ( is_array( $sports ) ? $sports : array() as $sport ) : ?>
						<option value="<?php echo (int) $sport->term_id; ?>" <?php selected( $current, $sport->term_id ); ?>><?php echo esc_html( $sport->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<label for="pa-sport-new" style="margin:0 6px 0 12px"><?php esc_html_e( 'o añade una nueva:', 'power-athletes' ); ?></label>
				<input type="text" id="pa-sport-new" name="pa_sport_new" value="">
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="pa-club"><?php esc_html_e( 'Club actual (opcional)', 'power-athletes' ); ?></label></th>
			<td><input class="regular-text" type="text" id="pa-club" name="pa_club" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, 'pa_club', true ) ); ?>"></td>
		</tr>
		<tr>
			<th scope="row"><label for="pa-position"><?php esc_html_e( 'Posición o especialidad (opcional)', 'power-athletes' ); ?></label></th>
			<td><input class="regular-text" type="text" id="pa-position" name="pa_position" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, 'pa_position', true ) ); ?>"></td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Destacado', 'power-athletes' ); ?></th>
			<td><label><input type="checkbox" name="pa_featured" value="1" <?php checked( get_post_meta( $post->ID, 'pa_featured', true ), '1' ); ?>> <?php esc_html_e( 'Mostrar en la portada', 'power-athletes' ); ?></label></td>
		</tr>
		<tr>
			<th scope="row"><label for="pa-order"><?php esc_html_e( 'Orden de aparición', 'power-athletes' ); ?></label></th>
			<td>
				<input class="small-text" type="number" id="pa-order" name="menu_order" value="<?php echo (int) ( $is_new ? pa_athlete_next_order() : $post->menu_order ); ?>">
				<p class="description"><?php esc_html_e( 'Primero los números más bajos. Para colocar a alguien entre el 10 y el 20, ponle 15.', 'power-athletes' ); ?></p>
			</td>
		</tr>
	</table>
	<p class="description"><?php esc_html_e( 'La fotografía se elige en el recuadro "Fotografía" (vertical, mínimo 800 × 1000 px; la web la recorta a 4:5 y la muestra en blanco y negro). Para ocultar a un deportista sin borrarlo, usa "Ocultar" en el listado o cambia su estado a Borrador.', 'power-athletes' ); ?></p>
	<?php
}

add_action(
	'save_post_' . PA_ATHLETE,
	static function ( $post_id ) {
		if ( ! isset( $_POST['pa_athlete_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['pa_athlete_nonce'] ), 'pa_athlete' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		foreach ( array( 'pa_club', 'pa_position' ) as $key ) {
			$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) );
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, wp_slash( $value ) );
			}
		}
		if ( empty( $_POST['pa_featured'] ) ) {
			delete_post_meta( $post_id, 'pa_featured' );
		} else {
			update_post_meta( $post_id, 'pa_featured', '1' );
		}

		$new = sanitize_text_field( wp_unslash( $_POST['pa_sport_new'] ?? '' ) );
		if ( '' !== $new ) {
			wp_set_object_terms( $post_id, array( $new ), PA_SPORT ); // Crea la disciplina si no existe.
		} else {
			$sport = absint( $_POST['pa_sport'] ?? 0 );
			wp_set_object_terms( $post_id, $sport ? array( $sport ) : array(), PA_SPORT );
		}
	}
);

/* -------------------------------------------------------------------------
 * Listado: foto, disciplina, club, destacado, orden y publicar/ocultar
 * ---------------------------------------------------------------------- */

add_filter(
	'manage_' . PA_ATHLETE . '_posts_columns',
	static fn( $columns ) => array(
		'cb'          => $columns['cb'] ?? '',
		'pa_photo'    => __( 'Foto', 'power-athletes' ),
		'title'       => __( 'Nombre y apellidos', 'power-athletes' ),
		'pa_sport'    => __( 'Disciplina', 'power-athletes' ),
		'pa_club'     => __( 'Club', 'power-athletes' ),
		'pa_position' => __( 'Posición', 'power-athletes' ),
		'pa_featured' => __( 'En portada', 'power-athletes' ),
		'pa_visible'  => __( 'Visible', 'power-athletes' ),
		'pa_order'    => __( 'Orden', 'power-athletes' ),
	)
);

/**
 * Enlace que cambia "destacado" o "visible" desde el listado.
 */
function pa_athlete_toggle_url( int $id, string $what ): string {
	return wp_nonce_url( admin_url( 'admin-post.php?action=pa_athlete_toggle&what=' . $what . '&id=' . $id ), 'pa_athlete_toggle_' . $id );
}

add_action(
	'manage_' . PA_ATHLETE . '_posts_custom_column',
	static function ( $column, $id ) {
		$can = current_user_can( 'publish_posts' ) && current_user_can( 'edit_post', $id );
		switch ( $column ) {
			case 'pa_photo':
				echo get_the_post_thumbnail( $id, 'pa-athlete-small', array( 'style' => 'width:48px;height:60px;object-fit:cover;border-radius:3px' ) ) ?: '—';
				break;
			case 'pa_sport':
				$terms = get_the_terms( $id, PA_SPORT );
				echo esc_html( is_array( $terms ) ? reset( $terms )->name : '—' );
				break;
			case 'pa_club':
			case 'pa_position':
				echo esc_html( get_post_meta( $id, $column, true ) ?: '—' );
				break;
			case 'pa_featured':
			case 'pa_visible':
				$on    = 'pa_featured' === $column ? '1' === get_post_meta( $id, 'pa_featured', true ) : 'publish' === get_post_status( $id );
				$label = $on ? __( 'Sí', 'power-athletes' ) : __( 'No', 'power-athletes' );
				if ( ! $can || 'trash' === get_post_status( $id ) ) {
					echo esc_html( $label );
					break;
				}
				if ( 'pa_featured' === $column ) {
					$action = $on ? __( 'Quitar de la portada', 'power-athletes' ) : __( 'Destacar', 'power-athletes' );
				} else {
					$action = $on ? __( 'Ocultar', 'power-athletes' ) : __( 'Publicar', 'power-athletes' );
				}
				printf( '<strong>%s</strong><br><a href="%s">%s</a>', esc_html( $label ), esc_url( pa_athlete_toggle_url( $id, substr( $column, 3 ) ) ), esc_html( $action ) );
				break;
			case 'pa_order':
				echo (int) get_post_field( 'menu_order', $id );
				break;
		}
	},
	10,
	2
);

add_action(
	'admin_post_pa_athlete_toggle',
	static function () {
		$id = absint( $_GET['id'] ?? 0 );
		check_admin_referer( 'pa_athlete_toggle_' . $id );
		if ( PA_ATHLETE !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) || ! current_user_can( 'publish_posts' ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'power-athletes' ), 403 );
		}
		if ( 'featured' === ( $_GET['what'] ?? '' ) ) {
			if ( '1' === get_post_meta( $id, 'pa_featured', true ) ) {
				delete_post_meta( $id, 'pa_featured' );
			} else {
				update_post_meta( $id, 'pa_featured', '1' );
			}
		} else {
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'publish' === get_post_status( $id ) ? 'draft' : 'publish',
				)
			);
		}
		wp_safe_redirect( wp_get_referer() ?: admin_url( 'edit.php?post_type=' . PA_ATHLETE ) );
		exit;
	}
);

add_filter(
	'manage_edit-' . PA_ATHLETE . '_sortable_columns',
	static fn( $columns ) => $columns + array( 'pa_order' => 'menu_order' )
);

// El listado sale en el mismo orden que la web.
add_action(
	'pre_get_posts',
	static function ( WP_Query $query ) {
		if ( is_admin() && $query->is_main_query() && PA_ATHLETE === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				)
			);
		}
	}
);
