<?php
/**
 * SEO básico integrado: título y descripción por página, Open Graph, Twitter,
 * noindex, datos estructurados (negocio local, migas, FAQ) y limpieza del
 * sitemap de WordPress.
 *
 * Si se instala Yoast SEO, Rank Math o SEOPress, el tema les cede las
 * etiquetas para no duplicarlas (los datos estructurados de FAQ se mantienen).
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/**
 * ¿Hay un plugin de SEO que ya se encarga?
 */
function pa_seo_plugin_active(): bool {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * Campos SEO por página (panel "SEO" del editor).
 */
add_action(
	'init',
	function () {
		$args = array(
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => static fn() => current_user_can( 'edit_posts' ),
		);
		foreach ( array( 'page', 'post' ) as $type ) {
			register_post_meta( $type, 'pa_seo_title', $args + array( 'type' => 'string', 'default' => '' ) );
			register_post_meta( $type, 'pa_seo_description', $args + array( 'type' => 'string', 'default' => '' ) );
			register_post_meta( $type, 'pa_noindex', $args + array( 'type' => 'boolean', 'default' => false ) );
		}
	}
);

/**
 * Datos estructurados añadidos por los bloques durante el render.
 */
function pa_seo_add_schema( array $data ): void {
	$GLOBALS['pa_schema'][] = $data;
}

/**
 * Descripción de la página actual.
 */
function pa_seo_description(): string {
	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$desc = (string) get_post_meta( $id, 'pa_seo_description', true );
		if ( '' === $desc && has_excerpt( $id ) ) {
			$desc = get_the_excerpt( $id );
		}
		if ( '' !== $desc ) {
			return $desc;
		}
	}
	return (string) get_bloginfo( 'description' );
}

/**
 * Título SEO de la página actual (sin el nombre del sitio).
 */
function pa_seo_title(): string {
	if ( is_singular() ) {
		$custom = (string) get_post_meta( get_queried_object_id(), 'pa_seo_title', true );
		if ( '' !== $custom ) {
			return $custom;
		}
	}
	return '';
}

add_filter( 'document_title_separator', static fn() => '|' );

add_filter(
	'document_title_parts',
	function ( array $parts ) {
		if ( pa_seo_plugin_active() ) {
			return $parts;
		}
		$custom = pa_seo_title();
		if ( is_front_page() && $custom ) {
			// En la portada el título se usa tal cual.
			return array( 'title' => $custom );
		}
		if ( $custom ) {
			$parts['title'] = $custom;
		}
		unset( $parts['tagline'] );
		return $parts;
	}
);

add_filter(
	'wp_robots',
	function ( array $robots ) {
		if ( ! pa_seo_plugin_active() && is_singular() && get_post_meta( get_queried_object_id(), 'pa_noindex', true ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/**
 * Las páginas con noindex no van al sitemap (wp-sitemap.xml).
 */
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( array $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			'relation' => 'OR',
			array(
				'key'     => 'pa_noindex',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => 'pa_noindex',
				'value'   => '1',
				'compare' => '!=',
			),
		);
		return $args;
	}
);
add_filter( 'wp_sitemaps_add_provider', static fn( $provider, $name ) => 'users' === $name ? false : $provider, 10, 2 );
add_filter( 'wp_sitemaps_taxonomies', static fn( $taxonomies ) => array_intersect_key( $taxonomies, array( 'category' => true ) ) );

/**
 * Metaetiquetas: descripción, Open Graph y Twitter.
 */
add_action(
	'wp_head',
	function () {
		if ( pa_seo_plugin_active() ) {
			return;
		}
		$desc  = wp_strip_all_tags( pa_seo_description() );
		$title = wp_get_document_title();
		$url   = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
		$image = PA_URI . '/assets/brand/og-default.png';
		$w     = 1200;
		$h     = 630;
		if ( is_singular() && has_post_thumbnail() ) {
			$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
			if ( $src ) {
				[ $image, $w, $h ] = $src;
			}
		}
		$tags = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ),
			array( 'property', 'og:locale', 'es_ES' ),
			array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', $url ),
			array( 'property', 'og:image', $image ),
			array( 'property', 'og:image:width', (string) $w ),
			array( 'property', 'og:image:height', (string) $h ),
			array( 'name', 'twitter:card', 'summary_large_image' ),
			array( 'name', 'twitter:title', $title ),
			array( 'name', 'twitter:description', $desc ),
			array( 'name', 'twitter:image', $image ),
		);
		foreach ( $tags as [ $attr, $key, $value ] ) {
			if ( '' !== $value ) {
				printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $attr ), esc_attr( $key ), esc_attr( $value ) );
			}
		}
	},
	2
);

/**
 * Datos estructurados del negocio (SportsActivityLocation).
 */
function pa_seo_business_schema(): array {
	$s       = pa_settings();
	$address = array_filter(
		array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $s['street'],
			'postalCode'      => $s['postal_code'],
			'addressLocality' => $s['locality'],
			'addressRegion'   => $s['region'],
			'addressCountry'  => 'ES',
		)
	);
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$logo    = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : PA_URI . '/assets/brand/power-athletes-logo.png';
	$same_as = array_values( array_filter( array( $s['instagram'], $s['youtube'] ) ) );
	$data    = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'SportsActivityLocation',
		'@id'         => home_url( '/#organization' ),
		'name'        => $s['legal_name'] ?: get_bloginfo( 'name' ),
		'description' => get_bloginfo( 'description' ),
		'url'         => home_url( '/' ),
		'logo'        => $logo,
		'image'       => $logo,
		'address'     => $address,
		'areaServed'  => array(
			'@type' => 'City',
			'name'  => $s['locality'],
		),
	);
	if ( $s['email'] ) {
		$data['email'] = $s['email'];
	}
	if ( $s['phone'] ) {
		$data['telephone'] = $s['phone'];
	}
	if ( $s['lat'] && $s['lng'] ) {
		$data['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) $s['lat'],
			'longitude' => (float) $s['lng'],
		);
	}
	if ( $s['hours'] ) {
		$data['openingHours'] = array_map( 'trim', explode( ',', $s['hours'] ) );
	}
	if ( $same_as ) {
		$data['sameAs'] = $same_as;
	}
	return $data;
}

/**
 * Migas de pan a partir de la jerarquía de páginas.
 */
function pa_seo_breadcrumb_schema(): ?array {
	if ( ! is_page() || is_front_page() ) {
		return null;
	}
	$id    = get_queried_object_id();
	$chain = array_reverse( get_post_ancestors( $id ) );
	$items = array(
		array(
			'name' => __( 'Inicio', 'power-athletes' ),
			'item' => home_url( '/' ),
		),
	);
	foreach ( array_merge( $chain, array( $id ) ) as $page_id ) {
		$items[] = array(
			'name' => wp_strip_all_tags( get_the_title( $page_id ) ),
			'item' => get_permalink( $page_id ),
		);
	}
	return array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => array_map(
			static fn( $item, $i ) => array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $item['name'],
				'item'     => $item['item'],
			),
			$items,
			array_keys( $items )
		),
	);
}

/**
 * Se imprime en el pie, cuando los bloques ya han añadido lo suyo (FAQ).
 */
add_action(
	'wp_footer',
	function () {
		$graph = $GLOBALS['pa_schema'] ?? array();
		if ( ! pa_seo_plugin_active() ) {
			if ( is_front_page() || is_page() ) {
				array_unshift( $graph, pa_seo_business_schema() );
			}
			$breadcrumb = pa_seo_breadcrumb_schema();
			if ( $breadcrumb ) {
				$graph[] = $breadcrumb;
			}
		}
		foreach ( $graph as $data ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
		}
	},
	20
);
