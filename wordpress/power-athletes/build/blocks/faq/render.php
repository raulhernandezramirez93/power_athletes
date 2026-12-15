<?php
/**
 * Preguntas frecuentes (+ datos estructurados FAQPage).
 *
 * @var array  $attributes
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a    = $attributes;
$tone = in_array( $a['tone'] ?? '', array( 'dark', 'graphite', 'light', 'white' ), true ) ? $a['tone'] : 'light';
$tid  = wp_unique_id( 'faq-title-' );
$faqs = $GLOBALS['pa_faq_items'] ?? array();
$GLOBALS['pa_faq_items'] = array(); // Los hijos ya se han pintado: se vacía para la siguiente sección.

if ( $faqs ) {
	pa_seo_add_schema(
		array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				static fn( $f ) => array(
					'@type'          => 'Question',
					'name'           => $f['q'],
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $f['a'],
					),
				),
				$faqs
			),
		)
	);
}
?>
<section <?php echo pa_wrapper( array( 'class' => 'section section--' . $tone ) ); // phpcs:ignore ?> aria-labelledby="<?php echo esc_attr( $tid ); ?>">
	<div class="container faq-layout">
		<div class="section-head" data-reveal>
			<?php if ( ! empty( $a['eyebrow'] ) ) : ?>
				<p class="eyebrow"><?php echo pa_text( $a['eyebrow'] ); // phpcs:ignore ?></p>
			<?php endif; ?>
			<h2 id="<?php echo esc_attr( $tid ); ?>"><?php echo pa_text( $a['title'] ?? '' ); // phpcs:ignore ?></h2>
			<?php if ( ! empty( $a['text'] ) ) : ?>
				<p class="lead"><?php echo pa_text( $a['text'] ); // phpcs:ignore ?></p>
			<?php endif; ?>
		</div>
		<div data-reveal style="--reveal-delay:.1s">
			<div class="faq"><?php echo $content; // phpcs:ignore ?></div>
		</div>
	</div>
</section>
