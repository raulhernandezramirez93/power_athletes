<?php
/**
 * Deportistas: destacados (portada) o todos (página /deportistas/).
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a        = $attributes;
$all      = 'all' === ( $a['mode'] ?? 'featured' );
$athletes = pa_athletes( ! $all, $all ? -1 : max( 1, (int) ( $a['limit'] ?? 4 ) ) );
$sizes    = $all ? '(max-width: 767px) 50vw, (max-width: 1023px) 33vw, 302px' : '(max-width: 1023px) 50vw, 302px';
$cards    = '';
foreach ( $athletes as $athlete ) {
	$cards .= pa_athlete_card( $athlete, $all ? 'h2' : 'h3', $sizes );
}
$body = $cards ? '<ul class="athletes-grid' . ( $all ? ' athletes-grid--all' : '' ) . '"' . ( $all ? '' : ' data-reveal-group' ) . ' data-athletes-grid>' . $cards . '</ul>' : '';
if ( ! $body ) {
	$body = pa_editor_note(
		$all ? __( 'Aún no hay deportistas publicados.', 'power-athletes' ) : __( 'Aún no hay deportistas destacados: los visitantes no ven este bloque.', 'power-athletes' ),
		admin_url( 'edit.php?post_type=pa_athlete' )
	);
	if ( ! $body && ! $all ) {
		return;
	}
}

// Vista previa del editor: el título y el botón los pinta el propio editor.
if ( ! empty( $a['onlyBody'] ) ) {
	echo $body; // phpcs:ignore
	return;
}

$title_id = wp_unique_id( 'deportistas-' );
$tools    = '';
if ( $all && $athletes ) {
	$sports = array_filter( array_column( $athletes, 'sport', 'sport_slug' ) );
	// Alfabético, con «Otros deportes» al final.
	$sort_key = static fn( $name ) => ( preg_match( '/^otr[oa]s?\b/i', $name ) ? '1' : '0' ) . strtolower( remove_accents( $name ) );
	uasort( $sports, static fn( $x, $y ) => strcmp( $sort_key( $x ), $sort_key( $y ) ) );
	$filters = '<button type="button" class="athletes-filter" data-sport="" aria-pressed="true">' . esc_html__( 'Todos', 'power-athletes' ) . '</button>';
	foreach ( $sports as $slug => $name ) {
		$filters .= sprintf( '<button type="button" class="athletes-filter" data-sport="%s" aria-pressed="false">%s</button>', esc_attr( $slug ), esc_html( $name ) );
	}
	$tools = sprintf(
		'<div class="athletes-tools"><div class="athletes-filters" role="group" aria-label="%1$s">%2$s</div><div class="athletes-search"><label class="visually-hidden" for="%3$s-buscar">%4$s</label><input type="search" id="%3$s-buscar" placeholder="%4$s" autocomplete="off" data-athletes-search>%5$s</div></div>',
		esc_attr__( 'Filtrar por disciplina', 'power-athletes' ),
		$filters,
		esc_attr( $title_id ),
		esc_attr__( 'Buscar deportista', 'power-athletes' ),
		pa_icon( 'search' )
	);
	$body .= '<p class="athletes-empty" data-athletes-empty hidden>' . esc_html__( 'No hay deportistas que coincidan con la búsqueda.', 'power-athletes' ) . '</p><p class="visually-hidden" role="status" data-athletes-status></p>';
} elseif ( $all ) {
	$body .= '<p class="athletes-empty">' . esc_html__( 'Muy pronto presentaremos aquí a nuestros deportistas.', 'power-athletes' ) . '</p>';
}
?>
<section <?php echo pa_wrapper( array( 'class' => 'section section--dark athletes' . ( $all ? ' athletes--all' : '' ) ) ); // phpcs:ignore ?> aria-labelledby="<?php echo esc_attr( $title_id ); ?>"<?php echo $all ? ' data-athletes' : ''; ?>>
	<div class="container">
		<?php echo pa_feed_head( $a, $title_id, $all ? 'h1' : 'h2' ) . $tools . $body; // phpcs:ignore ?>
		<?php if ( ! $all && ! empty( $a['buttonLabel'] ) ) : ?>
			<div class="section-actions section-actions--center"><?php echo pa_button( $a['buttonLabel'], $a['buttonUrl'] ?? '', 'accent' ); // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
</section>
