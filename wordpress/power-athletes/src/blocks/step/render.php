<?php
/**
 * Paso.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

printf(
	'<li %s data-reveal><span class="step__num" aria-hidden="true"></span><h3 class="step__title">%s</h3>%s</li>',
	pa_wrapper( array( 'class' => 'step' ) ), // phpcs:ignore
	pa_text( $attributes['title'] ?? '' ), // phpcs:ignore
	! empty( $attributes['text'] ) ? '<p class="step__text">' . pa_text( $attributes['text'] ) . '</p>' : '' // phpcs:ignore
);
