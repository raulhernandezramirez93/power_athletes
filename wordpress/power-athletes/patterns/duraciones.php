<?php
/**
 * Title: Duraciones de un programa
 * Slug: power-athletes/duraciones
 * Categories: power-athletes
 * Keywords: power athletes
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_section( 'dark', array( pa_head( 'Duración', 'Elige la duración', 'Elige la duración que mejor se adapta a tu calendario y a tus objetivos.' ), pa_durations( array( array( '4 semanas', 'Un bloque corto y concreto para arrancar o para un objetivo puntual.' ), array( '8 semanas', 'Tiempo suficiente para consolidar adaptaciones y notar el cambio.' ), array( '12 semanas', 'Un ciclo completo con fases de acumulación, intensificación y descarga.' ) ) ) ) ); // phpcs:ignore
