<?php
/**
 * Utilidades compartidas por los bloques (iconos, imágenes, botones).
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lista de iconos (assets/icons.json).
 */
function pa_icons(): array {
	static $icons = null;
	if ( null === $icons ) {
		$json  = file_get_contents( PA_DIR . '/assets/icons.json' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$icons = json_decode( (string) $json, true ) ?: array();
	}
	return $icons;
}

/**
 * SVG de un icono. Siempre decorativo (aria-hidden).
 */
function pa_icon( string $name, string $class = '' ): string {
	$icons = pa_icons();
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="%s" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( trim( 'pa-icon ' . $class ) ),
		$icons[ $name ]['svg'] // Contenido fijo del tema.
	);
}

/**
 * Imagen de un bloque o marcador de "foto pendiente".
 *
 * @param array $image  { id, url, alt, focalPoint: {x, y} }.
 * @param array $args   sizes, priority (bool), size (tamaño de WP), decorative (bool).
 */
function pa_media( $image, array $args = array() ): string {
	$image      = is_array( $image ) ? $image : array();
	$id         = isset( $image['id'] ) ? (int) $image['id'] : 0;
	$url        = $image['url'] ?? '';
	$decorative = ! empty( $args['decorative'] );
	$alt        = $decorative ? '' : ( $image['alt'] ?? '' );
	$style      = '';

	if ( ! empty( $image['focalPoint'] ) && isset( $image['focalPoint']['x'], $image['focalPoint']['y'] ) ) {
		$style = sprintf(
			'object-position:%s%% %s%%',
			round( (float) $image['focalPoint']['x'] * 100, 1 ),
			round( (float) $image['focalPoint']['y'] * 100, 1 )
		);
	}

	$attrs = array(
		'alt'      => $alt,
		'decoding' => 'async',
		'loading'  => empty( $args['priority'] ) ? 'lazy' : 'eager',
	);
	if ( ! empty( $args['priority'] ) ) {
		$attrs['fetchpriority'] = 'high';
	}
	if ( ! empty( $args['sizes'] ) ) {
		$attrs['sizes'] = $args['sizes'];
	}
	if ( $style ) {
		$attrs['style'] = $style;
	}

	$img = '';
	if ( $id && wp_attachment_is_image( $id ) ) {
		if ( '' === $alt && ! $decorative ) {
			$attrs['alt'] = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
		}
		$img = wp_get_attachment_image( $id, $args['size'] ?? 'full', false, $attrs );
	} elseif ( $url ) {
		$html_attrs = '';
		foreach ( $attrs as $k => $v ) {
			$html_attrs .= sprintf( ' %s="%s"', $k, esc_attr( $v ) );
		}
		$img = sprintf( '<img src="%s"%s>', esc_url( $url ), $html_attrs );
	}

	if ( $img ) {
		return '<div class="media">' . $img . '</div>';
	}

	// Sin foto: marcador neutro. La nota solo la ven los editores.
	$caption = '';
	if ( current_user_can( 'edit_posts' ) ) {
		$caption = '<p class="media__caption" aria-hidden="true">' . pa_icon( 'camera' ) . '<span>' . esc_html__( 'Foto pendiente', 'power-athletes' ) . ( $alt ? ': ' . esc_html( $alt ) : '' ) . '</span></p>';
	}
	$role = $alt ? sprintf( ' role="img" aria-label="%s"', esc_attr( $alt ) ) : ' aria-hidden="true"';
	return '<div class="media media--placeholder"' . $role . '>' . $caption . '</div>';
}

/**
 * Botón con el estilo del tema.
 */
function pa_button( string $label, string $url, string $variant = 'primary', bool $arrow = false, bool $new_tab = false ): string {
	if ( '' === trim( wp_strip_all_tags( $label ) ) ) {
		return '';
	}
	return sprintf(
		'<a class="btn btn--%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
		esc_attr( $variant ),
		esc_url( $url ?: '#' ),
		$new_tab ? ' target="_blank" rel="noopener noreferrer"' : '',
		wp_kses_post( $label ),
		$arrow ? pa_icon( 'arrow-right' ) : ''
	);
}

/**
 * Texto enriquecido de un atributo (negritas, enlaces, cursivas, saltos).
 */
function pa_text( $html ): string {
	return wp_kses(
		(string) $html,
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'a'      => array(
				'href'   => true,
				'target' => true,
				'rel'    => true,
			),
		)
	);
}

/**
 * Atributos de envoltorio para bloques dinámicos.
 */
function pa_wrapper( array $extra = array() ): string {
	return get_block_wrapper_attributes( $extra );
}

/**
 * Encabezado de los bloques Deportistas, Reseñas e Instagram: barra azul (o
 * antetítulo, si se rellena), título y subtítulo.
 */
function pa_feed_head( array $a, string $id, string $tag = 'h2', bool $center = false ): string {
	return sprintf(
		'<div class="section-head%1$s feed-head" data-reveal>%2$s<%3$s id="%4$s">%5$s</%3$s>%6$s</div>',
		$center ? ' section-head--center' : '',
		empty( $a['eyebrow'] ) ? '<span class="accent-bar" aria-hidden="true"></span>' : '<p class="eyebrow">' . pa_text( $a['eyebrow'] ) . '</p>',
		tag_escape( $tag ),
		esc_attr( $id ),
		pa_text( $a['title'] ?? '' ),
		empty( $a['text'] ) ? '' : '<p class="lead">' . pa_text( $a['text'] ) . '</p>'
	);
}

/**
 * Aviso que solo ven los editores cuando un bloque aún no tiene contenido.
 */
function pa_editor_note( string $text, string $url ): string {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return '';
	}
	return sprintf( '<p class="pa-editor-note">%s <a href="%s">%s</a></p>', esc_html( $text ), esc_url( $url ), esc_html__( 'Abrir en el panel', 'power-athletes' ) );
}
