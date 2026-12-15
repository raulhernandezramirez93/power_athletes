<?php
/**
 * Llamada a la acción final.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a         = $attributes;
$has_image = ! empty( $a['image']['id'] ) || ! empty( $a['image']['url'] );
$title_id  = wp_unique_id( 'cta-title-' );
?>
<section <?php echo pa_wrapper( array( 'class' => 'cta-final' . ( $has_image ? ' cta-final--image' : '' ) ) ); // phpcs:ignore ?> aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
	<?php if ( $has_image ) : ?>
		<div class="cta-final__media" aria-hidden="true"><?php echo pa_media( $a['image'], array( 'sizes' => '100vw', 'decorative' => true ) ); // phpcs:ignore ?></div>
	<?php endif; ?>
	<div class="container">
		<div class="cta-final__inner" data-reveal>
			<h2 id="<?php echo esc_attr( $title_id ); ?>"><?php echo pa_text( $a['title'] ?? '' ); // phpcs:ignore ?></h2>
			<?php if ( ! empty( $a['text'] ) ) : ?>
				<p class="lead"><?php echo pa_text( $a['text'] ); // phpcs:ignore ?></p>
			<?php endif; ?>
			<div class="btn-row">
				<?php echo pa_button( $a['primaryLabel'] ?? '', $a['primaryUrl'] ?? '', 'primary', true ) . pa_button( $a['secondaryLabel'] ?? '', $a['secondaryUrl'] ?? '', 'secondary' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>
