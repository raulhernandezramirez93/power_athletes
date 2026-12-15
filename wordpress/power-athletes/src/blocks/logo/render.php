<?php
/**
 * Logotipo.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$name    = get_bloginfo( 'name' );
$logo_id = (int) get_theme_mod( 'custom_logo' );
$attrs   = array(
	'alt'      => $name,
	'decoding' => 'async',
);
if ( ! empty( $attributes['priority'] ) ) {
	$attrs['fetchpriority'] = 'high';
	$attrs['loading']       = 'eager';
}
if ( $logo_id && wp_attachment_is_image( $logo_id ) ) {
	$img = wp_get_attachment_image( $logo_id, 'full', false, $attrs );
} else {
	$img = sprintf(
		'<img src="%s" alt="%s" width="750" height="163" decoding="async"%s>',
		esc_url( PA_URI . '/assets/brand/power-athletes-logo.png' ),
		esc_attr( $name ),
		! empty( $attributes['priority'] ) ? ' fetchpriority="high"' : ''
	);
}
printf(
	'<a %s href="%s" aria-label="%s">%s</a>',
	pa_wrapper( array( 'class' => 'brand' ) ), // phpcs:ignore
	esc_url( home_url( '/' ) ),
	/* translators: %s: nombre del sitio */
	esc_attr( sprintf( __( '%s, ir al inicio', 'power-athletes' ), $name ) ),
	$img // phpcs:ignore
);
