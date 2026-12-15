<?php
/**
 * Title: Imagen y texto en el contenedor
 * Slug: power-athletes/imagen-texto-contenida
 * Categories: power-athletes
 * Keywords: power athletes
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_split( pa_img( 'instalaciones' ), array( pa_head( 'Quiénes somos', 'Un centro hecho para deportistas', 'Power Athletes es un centro de preparación física en Valencia especializado en el rendimiento deportivo.' ), pa_buttons( array( array( 'Conocer más', '/quienes-somos/', 'outline', true ) ) ) ), 'light', true, 'contained' ); // phpcs:ignore
