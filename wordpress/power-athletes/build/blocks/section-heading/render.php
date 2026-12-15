<?php
/**
 * Título de sección.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a      = $attributes;
$layout = in_array( $a['layout'] ?? '', array( 'split', 'center' ), true ) ? ' section-head--' . $a['layout'] : '';
$tag    = 3 === (int) ( $a['level'] ?? 2 ) ? 'h3' : 'h2';
$anchor = $a['anchor'] ?? '';
if ( '' === trim( $a['title'] ?? '' ) && '' === trim( $a['eyebrow'] ?? '' ) && '' === trim( $a['text'] ?? '' ) ) {
	return;
}
// El id va en el título (para aria-labelledby y enlaces #ancla).
$wrapper = get_block_wrapper_attributes( array( 'class' => 'section-head' . $layout ) );
$wrapper = preg_replace( '/\sid="[^"]*"/', '', $wrapper );
?>
<div <?php echo $wrapper; // phpcs:ignore ?> data-reveal>
	<div>
		<?php if ( ! empty( $a['eyebrow'] ) ) : ?>
			<p class="eyebrow"><?php echo pa_text( $a['eyebrow'] ); // phpcs:ignore ?></p>
		<?php endif; ?>
		<<?php echo $tag; // phpcs:ignore ?><?php echo $anchor ? ' id="' . esc_attr( $anchor ) . '"' : ''; ?>><?php echo pa_text( $a['title'] ?? '' ); // phpcs:ignore ?></<?php echo $tag; // phpcs:ignore ?>>
	</div>
	<?php if ( ! empty( $a['text'] ) ) : ?>
		<p class="lead"><?php echo pa_text( $a['text'] ); // phpcs:ignore ?></p>
	<?php endif; ?>
</div>
