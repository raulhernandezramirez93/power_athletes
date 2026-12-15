<?php
/**
 * Registro de los bloques propios y del panel SEO del editor.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		foreach ( glob( PA_DIR . '/build/blocks/*/block.json' ) as $file ) {
			register_block_type( dirname( $file ) );
		}
	}
);

/**
 * Categoría "Power Athletes" la primera del insertador.
 */
add_filter(
	'block_categories_all',
	function ( array $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'power-athletes',
				'title' => __( 'Power Athletes', 'power-athletes' ),
				'icon'  => null,
			)
		);
		return $categories;
	}
);

/**
 * En páginas y entradas solo se ofrecen los bloques que encajan con el diseño.
 * (El editor del sitio, para cabecera y pie, no se limita).
 */
add_filter(
	'allowed_block_types_all',
	function ( $allowed, $context ) {
		if ( empty( $context->post ) || ! in_array( $context->post->post_type, array( 'page', 'post' ), true ) ) {
			return $allowed;
		}
		$ours = array_map(
			static fn( $file ) => 'power-athletes/' . basename( dirname( $file ) ),
			glob( PA_DIR . '/build/blocks/*/block.json' )
		);
		$core = array(
			'core/paragraph',
			'core/heading',
			'core/list',
			'core/list-item',
			'core/quote',
			'core/table',
			'core/image',
			'core/gallery',
			'core/columns',
			'core/column',
			'core/separator',
			'core/embed',
			'core/video',
			'core/shortcode',
			'core/html',
			'core/block',
			'core/pattern',
			'core/missing',
		);
		return array_values( array_diff( array_merge( $ours, $core ), array( 'power-athletes/logo', 'power-athletes/copyright' ) ) );
	},
	10,
	2
);

/**
 * Panel "SEO" en la barra lateral del editor.
 */
add_action(
	'enqueue_block_editor_assets',
	function () {
		$asset_file = PA_DIR . '/build/editor/index.asset.php';
		if ( ! file_exists( $asset_file ) ) {
			return;
		}
		$asset = include $asset_file;
		wp_enqueue_script( 'power-athletes-editor', PA_URI . '/build/editor/index.js', $asset['dependencies'], $asset['version'], true );
	}
);
