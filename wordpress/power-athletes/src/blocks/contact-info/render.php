<?php
/**
 * Datos de contacto (desde Ajustes › Power Athletes).
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$s       = pa_settings();
$footer  = 'footer' === ( $attributes['layout'] ?? 'points' );
$items   = array();
$address = trim( implode( ', ', array_filter( array( $s['street'], trim( $s['postal_code'] . ' ' . $s['locality'] ) ) ) ) );

if ( $s['email'] ) {
	$items[] = array( 'mail', __( 'Email', 'power-athletes' ), '<a href="mailto:' . esc_attr( antispambot( $s['email'] ) ) . '">' . esc_html( antispambot( $s['email'] ) ) . '</a>' );
}
if ( $s['phone'] ) {
	$items[] = array( 'phone', __( 'Teléfono', 'power-athletes' ), '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $s['phone'] ) ) . '">' . esc_html( $s['phone'] ) . '</a>' );
}
$items[] = array( 'map-pin', __( 'Centro de entrenamiento', 'power-athletes' ), esc_html( $address ?: $s['locality'] ) );
foreach ( array( 'instagram' => 'Instagram', 'youtube' => 'YouTube' ) as $key => $label ) {
	if ( $s[ $key ] ) {
		$items[] = array( $key, $label, '<a href="' . esc_url( $s[ $key ] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ) . '</a>' );
	}
}
if ( ! empty( $attributes['showFormLink'] ) ) {
	$items[] = array( '', '', '<a href="' . esc_url( home_url( '/contacto/' ) ) . '">' . esc_html__( 'Formulario de contacto', 'power-athletes' ) . '</a>' );
}

if ( $footer ) {
	echo '<ul ' . pa_wrapper( array( 'class' => 'footer-links' ) ) . '>'; // phpcs:ignore
	foreach ( $items as [ $icon, , $html ] ) {
		echo '<li>' . ( $icon ? pa_icon( $icon ) : '' ) . '<span>' . $html . '</span></li>'; // phpcs:ignore
	}
	echo '</ul>';
	return;
}

echo '<ul ' . pa_wrapper( array( 'class' => 'point-list' ) ) . '>'; // phpcs:ignore
foreach ( $items as [ $icon, $title, $html ] ) {
	if ( ! $title ) {
		continue;
	}
	printf(
		'<li class="point"><span class="point__icon">%s</span><div><h3 class="point__title">%s</h3><p class="point__text">%s</p></div></li>',
		pa_icon( $icon ), // phpcs:ignore
		esc_html( $title ),
		$html // phpcs:ignore
	);
}
echo '</ul>';
