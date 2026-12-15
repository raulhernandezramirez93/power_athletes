<?php
/**
 * Botón.
 *
 * @var array $attributes
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$a = $attributes;
echo pa_button( $a['label'] ?? '', $a['url'] ?? '', $a['variant'] ?? 'primary', ! empty( $a['arrow'] ), ! empty( $a['newTab'] ) ); // phpcs:ignore
