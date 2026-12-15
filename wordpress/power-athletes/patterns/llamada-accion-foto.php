<?php
/**
 * Title: Llamada a la acción con foto
 * Slug: power-athletes/llamada-accion-foto
 * Categories: power-athletes
 * Keywords: power athletes, cta
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_cta( '¿Hablamos de tu objetivo?', 'Cuéntanos tu caso y te ayudamos a encontrar el servicio que mejor se adapta a ti.', array( 'Contactar', '/contacto/' ), null, pa_img( 'zona-fuerza' ) ); // phpcs:ignore
