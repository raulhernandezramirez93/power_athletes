<?php
/**
 * Reseñas de Google. Con el plugin Widgets for Google Reviews se pintan aquí.
 * Con la Places API se piden al llegar al bloque (front.js), porque Google no
 * permite guardarlas en caché.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a     = $attributes;
$data  = pa_trustindex_data();
$body  = $data ? pa_google_render( $data, __( 'Selección de reseñas de Google, de la más reciente a la más antigua.', 'power-athletes' ) ) : '';
$ready = '' !== $body || pa_google_ready();
$note  = $ready ? '' : pa_editor_note( pa_trustindex_active() ? __( 'Widgets for Google Reviews no tiene reseñas descargadas: los visitantes no ven este bloque.', 'power-athletes' ) : __( 'Falta conectar Google: los visitantes no ven este bloque.', 'power-athletes' ), admin_url( 'options-general.php?page=power-athletes#integraciones' ) );

if ( ! empty( $a['onlyBody'] ) ) {
	echo $body ?: $note ?: '<p class="pa-editor-note">' . esc_html__( 'Google está conectado. Las reseñas se cargan al ver la web.', 'power-athletes' ) . '</p>'; // phpcs:ignore
	return;
}
if ( ! $ready && ! $note ) {
	return;
}
$title_id = wp_unique_id( 'resenas-' );
$skeleton = '<div class="reviews__skeleton" aria-hidden="true"><span></span><span></span><span></span></div>';
?>
<section <?php echo pa_wrapper( array( 'class' => 'section section--light reviews' ) ); // phpcs:ignore ?> aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
	<div class="container">
		<?php echo pa_feed_head( $a, $title_id, 'h2', true ); // phpcs:ignore ?>
		<?php if ( $body ) : ?>
			<div class="reviews__body"><?php echo $body; // phpcs:ignore ?></div>
		<?php elseif ( $ready ) : ?>
			<div class="reviews__body" data-reviews="<?php echo esc_url( admin_url( 'admin-ajax.php?action=pa_google_reviews', 'relative' ) ); ?>" data-error="<?php esc_attr_e( 'Ahora mismo no podemos mostrar las reseñas aquí, pero puedes leerlas en Google.', 'power-athletes' ); ?>"><?php echo $skeleton; // phpcs:ignore ?></div>
			<noscript><style>.reviews__skeleton{display:none}</style></noscript>
		<?php else : ?>
			<?php echo $note; // phpcs:ignore ?>
		<?php endif; ?>
		<?php if ( pa_google_url() ) : ?>
			<div class="section-actions section-actions--center"><?php echo pa_button( $a['buttonLabel'] ?? '', pa_google_url(), 'accent', false, true ); // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
</section>
