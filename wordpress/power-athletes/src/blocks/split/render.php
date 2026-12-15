<?php
/**
 * Imagen y texto.
 *
 * @var array  $attributes
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a       = $attributes;
$tone    = in_array( $a['tone'] ?? '', array( 'dark', 'graphite', 'light', 'white' ), true ) ? $a['tone'] : 'dark';
$reverse = ! empty( $a['reverse'] );
$media   = pa_media( $a['image'] ?? array(), array( 'sizes' => '(max-width: 1023px) 100vw, 50vw' ) );

if ( 'contained' === ( $a['layout'] ?? 'bleed' ) ) :
	?>
<section <?php echo pa_wrapper( array( 'class' => 'section section--' . $tone ) ); // phpcs:ignore ?>>
	<div class="container">
		<div class="split-contained<?php echo $reverse ? ' split-contained--reverse' : ''; ?>">
			<div class="split-contained__media" data-reveal><?php echo $media; // phpcs:ignore ?></div>
			<div class="split-contained__content" data-reveal style="--reveal-delay:.1s"><?php echo $content; // phpcs:ignore ?></div>
		</div>
	</div>
</section>
<?php else : ?>
<section <?php echo pa_wrapper( array( 'class' => 'section--' . $tone ) ); // phpcs:ignore ?>>
	<div class="split<?php echo $reverse ? ' split--reverse' : ''; ?>">
		<div class="split__media"><?php echo $media; // phpcs:ignore ?></div>
		<div class="split__content" data-reveal><?php echo $content; // phpcs:ignore ?></div>
	</div>
</section>
	<?php
endif;
