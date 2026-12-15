<?php
/**
 * Cabecera (hero).
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a       = $attributes;
$variant = in_array( $a['variant'] ?? '', array( 'home', 'interior', 'compact' ), true ) ? $a['variant'] : 'interior';
$buttons = pa_button( $a['primaryLabel'] ?? '', $a['primaryUrl'] ?? '', 'primary' )
	. pa_button( $a['secondaryLabel'] ?? '', $a['secondaryUrl'] ?? '', 'secondary' );
?>
<section <?php echo pa_wrapper( array( 'class' => 'hero hero--' . $variant ) ); // phpcs:ignore ?>>
	<div class="hero__media">
		<?php echo pa_media( $a['image'] ?? array(), array( 'priority' => true, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	</div>
	<div class="hero__overlay" aria-hidden="true"></div>
	<div class="container hero__content">
		<div class="hero__text">
			<?php if ( ! empty( $a['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo pa_text( $a['eyebrow'] ); // phpcs:ignore ?></p>
			<?php endif; ?>
			<h1><?php echo pa_text( $a['title'] ?? '' ); // phpcs:ignore ?></h1>
			<?php if ( ! empty( $a['text'] ) ) : ?>
				<p class="lead"><?php echo pa_text( $a['text'] ); // phpcs:ignore ?></p>
			<?php endif; ?>
			<?php if ( $buttons ) : ?>
				<div class="btn-row"><?php echo $buttons; // phpcs:ignore ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
