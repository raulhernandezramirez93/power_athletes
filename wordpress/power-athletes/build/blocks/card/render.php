<?php
/**
 * Tarjeta.
 *
 * @var array    $attributes
 * @var WP_Block $block
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a      = $attributes;
$row    = 'row' === ( $block->context['power-athletes/cardsLayout'] ?? '' );
$url    = trim( $a['url'] ?? '' );
$button = trim( $a['buttonLabel'] ?? '' );
$sizes  = $row ? '(max-width: 767px) 100vw, 25vw' : '(max-width: 767px) 100vw, 33vw';

ob_start();
?>
<div class="card__media"><?php echo pa_media( $a['image'] ?? array(), array( 'sizes' => $sizes, 'size' => 'large' ) ); // phpcs:ignore ?></div>
<div class="card__body">
	<h3 class="card__title"><?php echo pa_text( $a['title'] ?? '' ); // phpcs:ignore ?></h3>
	<?php if ( ! empty( $a['text'] ) ) : ?>
		<p class="card__text"><?php echo pa_text( $a['text'] ); // phpcs:ignore ?></p>
	<?php endif; ?>
	<?php if ( ! empty( $a['meta'] ) ) : ?>
		<p class="card__meta"><?php echo pa_icon( 'calendar-days' ) . esc_html( $a['meta'] ); // phpcs:ignore ?></p>
	<?php endif; ?>
	<?php if ( ! empty( $a['objective'] ) || ! empty( $a['dates'] ) ) : ?>
		<dl class="period-objective">
			<?php if ( ! empty( $a['objective'] ) ) : ?>
				<dt><?php esc_html_e( 'Objetivo', 'power-athletes' ); ?></dt><dd><?php echo esc_html( $a['objective'] ); ?></dd>
			<?php endif; ?>
			<?php if ( ! empty( $a['dates'] ) ) : ?>
				<dt><?php esc_html_e( 'Fechas', 'power-athletes' ); ?></dt><dd><?php echo esc_html( $a['dates'] ); ?></dd>
			<?php endif; ?>
		</dl>
	<?php endif; ?>
	<?php if ( $button ) : ?>
		<div class="card__footer"><?php echo pa_button( $button, $url ); // phpcs:ignore ?></div>
	<?php elseif ( $url ) : ?>
		<div class="card__footer"><span class="card__arrow"><?php echo esc_html( $a['linkLabel'] ?: __( 'Saber más', 'power-athletes' ) ) . pa_icon( 'arrow-right' ); // phpcs:ignore ?></span></div>
	<?php endif; ?>
</div>
<?php
$inner   = ob_get_clean();
$class   = 'card' . ( $row ? ' card--row' : '' );
$wrapper = get_block_wrapper_attributes();

if ( $button ) {
	// Tarjeta con botón propio (no puede ser un enlace entero).
	$id = ! empty( $a['anchor'] ) ? ' id="' . esc_attr( $a['anchor'] ) . '"' : '';
	$wrapper = preg_replace( '/\sid="[^"]*"/', '', $wrapper );
	printf( '<li %s data-reveal><article class="%s"%s>%s</article></li>', $wrapper, esc_attr( $class ), $id, $inner ); // phpcs:ignore
} elseif ( $url ) {
	printf( '<li %s data-reveal><a class="%s" href="%s">%s</a></li>', $wrapper, esc_attr( $class ), esc_url( $url ), $inner ); // phpcs:ignore
} else {
	printf( '<li %s data-reveal><div class="%s">%s</div></li>', $wrapper, esc_attr( $class ), $inner ); // phpcs:ignore
}
