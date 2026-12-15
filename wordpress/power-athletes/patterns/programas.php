<?php
/**
 * Title: Programas online en tarjetas
 * Slug: power-athletes/programas
 * Categories: power-athletes
 * Keywords: power athletes, tarjetas
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_section( 'dark', array( pa_head( 'Programas online', 'Elige tu programa', 'Planes estructurados y progresivos para entrenar con un objetivo claro.', 'split' ), pa_cards( 4, pa_data_program_cards() ) ) ); // phpcs:ignore
