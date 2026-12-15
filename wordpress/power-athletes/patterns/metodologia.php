<?php
/**
 * Title: Metodología en pasos
 * Slug: power-athletes/metodologia
 * Categories: power-athletes
 * Keywords: power athletes, pasos, proceso
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_section( 'graphite', array( pa_head( 'Metodología', 'Así trabajamos contigo' ), pa_steps( pa_data_presencial_method() ) ) ); // phpcs:ignore
