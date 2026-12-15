<?php
/**
 * Duración.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

printf(
	'<li %s data-reveal><p class="duration__label">%s</p>%s</li>',
	pa_wrapper( array( 'class' => 'duration' ) ), // phpcs:ignore
	pa_text( $attributes['title'] ?? '' ), // phpcs:ignore
	! empty( $attributes['text'] ) ? '<p class="duration__text">' . pa_text( $attributes['text'] ) . '</p>' : '' // phpcs:ignore
);
