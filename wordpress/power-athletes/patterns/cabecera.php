<?php
/**
 * Title: Cabecera con foto (hero)
 * Slug: power-athletes/cabecera
 * Categories: power-athletes
 * Keywords: power athletes
 * Viewport Width: 1400
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

echo pa_hero( array( 'eyebrow' => 'Servicio presencial', 'title' => 'Entrena aquí. Compite ahí fuera.', 'text' => 'Preparación física en Valencia, con un entrenador a tu lado y un trabajo adaptado a tus objetivos y a tu temporada.', 'image' => pa_img( 'individual' ), 'primary' => array( 'Contactar', '/contacto/' ) ) ); // phpcs:ignore
