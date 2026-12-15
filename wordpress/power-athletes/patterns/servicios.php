<?php
/**
 * Title: Servicios en tarjetas
 * Slug: power-athletes/servicios
 * Categories: power-athletes
 * Keywords: power athletes, tarjetas
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_section( 'dark', array( pa_head( 'Servicio presencial', 'Preparación física para deportistas', 'Programas personalizados y basados en la evidencia para mejorar el rendimiento, la salud y la disponibilidad competitiva.' ), pa_cards( 3, pa_data_services() ) ) ); // phpcs:ignore
