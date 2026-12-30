<?php
/**
 * Soportes del tema, estilos, scripts y estilos de bloque.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'power-athletes', PA_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 163,
				'width'       => 750,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		// El diseño no usa los patrones genéricos de WordPress.
		remove_theme_support( 'core-block-patterns' );
		// Tamaño intermedio para tarjetas.
		add_image_size( 'pa-card', 960, 720, true );
		// Mismo CSS dentro del lienzo del editor (iframe), sin tocar la interfaz de WordPress.
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/theme.css', 'assets/css/editor.css' ) );
	}
);

/**
 * CSS principal de la web. En el editor lo carga add_editor_style() (arriba)
 * para que el cliente vea en Gutenberg exactamente lo que se publica.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'power-athletes', PA_URI . '/assets/css/theme.css', array(), PA_VERSION );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_script(
			'power-athletes',
			PA_URI . '/assets/js/front.js',
			array(),
			PA_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

/**
 * Marca que hay JS antes de pintar (las animaciones de entrada solo ocultan
 * contenido si el script va a poder mostrarlo).
 */
add_action(
	'wp_head',
	function () {
		echo "<script>document.documentElement.classList.add('pa-js')</script>\n";
		foreach ( array( 'barlow-condensed-latin-800-normal', 'inter-latin-wght-normal' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( PA_URI . '/assets/fonts/' . $font . '.woff2' )
			);
		}
		echo '<meta name="theme-color" content="#101114">' . "\n";
	},
	1
);

/**
 * Favicon por defecto si el cliente no ha puesto "Icono del sitio".
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/png">' . "\n", esc_url( PA_URI . '/assets/brand/icon.png' ) );
		}
	}
);

// Limpieza de cabecera.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

/**
 * Estilos de bloque para bloques del núcleo.
 */
add_action(
	'init',
	function () {
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'lead',
				'label' => __( 'Entradilla', 'power-athletes' ),
			)
		);
		register_block_style(
			'core/paragraph',
			array(
				'name'  => 'eyebrow',
				'label' => __( 'Antetítulo', 'power-athletes' ),
			)
		);
		register_block_style(
			'core/table',
			array(
				'name'  => 'comparison',
				'label' => __( 'Comparativa', 'power-athletes' ),
			)
		);
		register_block_style(
			'power-athletes/cta',
			array(
				'name'  => 'azul',
				'label' => __( 'Azul noche', 'power-athletes' ),
			)
		);
		register_block_pattern_category(
			'power-athletes',
			array( 'label' => __( 'Power Athletes: secciones', 'power-athletes' ) )
		);
		register_block_pattern_category(
			'power-athletes-pages',
			array( 'label' => __( 'Power Athletes: páginas completas', 'power-athletes' ) )
		);
	}
);

/**
 * Enlaces permanentes bonitos con barra final (/presencial/) como la web actual.
 */
function pa_maybe_pretty_permalinks(): void {
	if ( get_option( 'permalink_structure' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	// Solo si el servidor admite URL bonitas y, en Apache, WordPress puede
	// escribir el .htaccess. Si no, se deja como está para no romper la web
	// ni la API REST que usa el editor (Ajustes › Enlaces permanentes).
	if ( ! got_url_rewrite() ) {
		return;
	}
	global $is_apache;
	$htaccess = get_home_path() . '.htaccess';
	if ( $is_apache && ! ( wp_is_writable( $htaccess ) || ( ! file_exists( $htaccess ) && wp_is_writable( get_home_path() ) ) ) ) {
		return;
	}
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules( true );

	// Comprobación real: si /wp-json/ no responde (p. ej. MAMP sin
	// AllowOverride), se vuelve a "Simple" para que el editor siga funcionando.
	$response = wp_remote_get(
		home_url( '/wp-json/' ),
		array(
			'timeout'   => 5,
			'sslverify' => false,
		)
	);
	$body = is_wp_error( $response ) ? '' : wp_remote_retrieve_body( $response );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) || ! is_array( json_decode( $body, true ) ) ) {
		update_option( 'permalink_structure', '' );
		flush_rewrite_rules( true );
	}
}
add_action( 'after_switch_theme', 'pa_maybe_pretty_permalinks' );
