<?php
/**
 * Title: Imagen y texto a sangre
 * Slug: power-athletes/imagen-texto
 * Categories: power-athletes
 * Keywords: power athletes
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_split( pa_img( 'online' ), array( pa_head( 'Servicio online', 'Tu entrenamiento. En tu bolsillo.', 'Accede a asesoramiento profesional y programas online con la misma metodología de Power Athletes, estés donde estés.' ), pa_features( array( array( 'laptop', 'Asesoramiento online' ), array( 'layers', 'Programas online' ) ), 4, 'inline' ), pa_buttons( array( array( 'Servicio online', '/online/', 'primary', true ) ) ) ), 'graphite', true ); // phpcs:ignore
