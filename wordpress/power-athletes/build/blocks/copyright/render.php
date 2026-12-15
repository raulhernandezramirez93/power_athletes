<?php
/**
 * Copyright.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$s = pa_settings();
printf(
	'<p %s>© %s %s. %s</p>',
	pa_wrapper(), // phpcs:ignore
	esc_html( wp_date( 'Y' ) ),
	esc_html( $s['legal_name'] ?: get_bloginfo( 'name' ) ),
	esc_html__( 'Todos los derechos reservados.', 'power-athletes' )
);
