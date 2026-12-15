<?php
/**
 * Pregunta frecuente (details/summary: accesible y funciona sin JS).
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$q = pa_text( $attributes['question'] ?? '' );
$r = pa_text( $attributes['answer'] ?? '' );
if ( '' === trim( wp_strip_all_tags( $q ) ) ) {
	return;
}
$GLOBALS['pa_faq_items'][] = array(
	'q' => wp_strip_all_tags( $q ),
	'a' => $r,
);
printf(
	'<details %s%s><summary class="faq__button"><span class="faq__question">%s</span>%s</summary><div class="faq__answer"><p>%s</p></div></details>',
	pa_wrapper( array( 'class' => 'faq__item' ) ), // phpcs:ignore
	! empty( $attributes['open'] ) ? ' open' : '',
	$q, // phpcs:ignore
	pa_icon( 'plus', 'faq__icon' ), // phpcs:ignore
	$r // phpcs:ignore
);
