<?php
/**
 * Contenido inicial: las páginas de la web actual (Next.js) convertidas a
 * bloques. Lo usan el importador (crea las páginas) y los patrones (para
 * insertar secciones sueltas desde el editor).
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Serializadores de bloques
 * ---------------------------------------------------------------------- */

/**
 * Bloque serializado. $inner: null = bloque sin contenido; array = hijos.
 */
function pa_block( string $name, array $attrs = array(), ?array $inner = null ): string {
	$name  = str_starts_with( $name, 'core/' ) ? substr( $name, 5 ) : $name;
	$json  = $attrs ? ' ' . serialize_block_attributes( $attrs ) : '';
	$open  = '<!-- wp:' . $name . $json;
	if ( null === $inner ) {
		return $open . ' /-->';
	}
	return $open . " -->\n" . implode( "\n\n", array_filter( $inner ) ) . "\n<!-- /wp:" . $name . ' -->';
}

/**
 * Bloque del núcleo con HTML guardado.
 */
function pa_core( string $name, array $attrs, string $html ): string {
	$json = $attrs ? ' ' . serialize_block_attributes( $attrs ) : '';
	return '<!-- wp:' . $name . $json . " -->\n" . $html . "\n<!-- /wp:" . $name . ' -->';
}

function pa_p( string $text, string $class = '' ): string {
	return pa_core( 'paragraph', $class ? array( 'className' => $class ) : array(), '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . $text . '</p>' );
}

function pa_h( string $text, int $level = 2 ): string {
	return pa_core( 'heading', 2 === $level ? array() : array( 'level' => $level ), '<h' . $level . ' class="wp-block-heading">' . $text . '</h' . $level . '>' );
}

/**
 * URL interna (respeta instalaciones en subcarpeta).
 */
function pa_url( string $path ): string {
	if ( str_starts_with( $path, '#' ) || str_starts_with( $path, 'http' ) ) {
		return $path;
	}
	// Se guarda como ruta ("/presencial/") y se convierte al mostrarla
	// (inc/links.php), así el contenido sigue valiendo si cambia el dominio.
	return $path;
}

/* -------------------------------------------------------------------------
 * Imágenes
 * ---------------------------------------------------------------------- */

/**
 * Fotos reales del cliente incluidas en el tema (assets/images).
 */
function pa_demo_photos(): array {
	return array(
		'hero-salto-cajon' => array( 'entrenador-salto-al-cajon-deportista', 'Deportista realizando un salto al cajón supervisada por su preparador físico en Power Athletes Valencia', array( 0.72, 0.12 ) ),
		'individual'       => array( 'entrenamiento-individual-remo-mancuerna', 'Preparador físico corrigiendo la técnica de remo con mancuerna en un entrenamiento individual', array( 0.6, 0.5 ) ),
		'grupos'           => array( 'entrenamiento-grupo-sprint-cesped', 'Grupo reducido de deportistas haciendo sprints sobre césped artificial en el centro', null ),
		'evaluaciones'     => array( 'evaluacion-velocidad-fotocelulas', 'Entrenador registrando en el portátil un test de velocidad con fotocélulas', array( 0.4, 0.5 ) ),
		'pretemporada'     => array( 'pretemporada-sprint-cesped', 'Deportista en una aceleración sobre césped durante la pretemporada', array( 0.45, 0.5 ) ),
		'clinic'           => array( 'clinic-grupo-entrenador-charla', 'Entrenador explicando la sesión a un grupo de jóvenes deportistas en el clínic', null ),
		'cambio-direccion' => array( 'cambio-de-direccion-conos', 'Deportista realizando un cambio de dirección entre conos en la zona de césped', null ),
		'online'           => array( 'entrenador-planificacion-online-portatil', 'Preparador físico revisando en el portátil la planificación online de un deportista', array( 0.75, 0.5 ) ),
		'zona-fuerza'      => array( 'zona-de-fuerza-discos', 'Discos olímpicos y racks en la zona de fuerza de Power Athletes', null ),
		'instalaciones'    => array( 'instalaciones-cesped-zona-fuerza', 'Instalaciones de Power Athletes en Valencia con pista de césped y zona de fuerza', null ),
	);
}

/**
 * Atributo de imagen para un bloque. Si las fotos ya están en la Biblioteca
 * de medios (tras importar) usa el adjunto; si no, el archivo del tema.
 */
function pa_img( string $key ): array {
	$photos = pa_demo_photos();
	if ( ! isset( $photos[ $key ] ) ) {
		return array();
	}
	[ $file, $alt, $focal ] = $photos[ $key ];
	$ids                    = get_option( 'pa_demo_images', array() );
	$id                     = (int) ( $ids[ $key ] ?? 0 );
	$image                  = array(
		'id'  => $id && wp_attachment_is_image( $id ) ? $id : 0,
		'url' => $id && wp_attachment_is_image( $id ) ? (string) wp_get_attachment_image_url( $id, 'large' ) : PA_URI . '/assets/images/' . $file . '.webp',
		'alt' => $alt,
	);
	if ( $focal ) {
		$image['focalPoint'] = array(
			'x' => $focal[0],
			'y' => $focal[1],
		);
	}
	return $image;
}

/**
 * Foto pendiente: sin imagen, solo la descripción de la toma (la ven los editores).
 */
function pa_pending( string $alt ): array {
	return array( 'alt' => $alt );
}

/* -------------------------------------------------------------------------
 * Secciones reutilizables
 * ---------------------------------------------------------------------- */

function pa_hero( array $h, string $variant = 'interior' ): string {
	return pa_block(
		'power-athletes/hero',
		array_filter(
			array(
				'variant'        => $variant,
				'eyebrow'        => $h['eyebrow'] ?? '',
				'title'          => $h['title'],
				'text'           => $h['text'] ?? '',
				'image'          => $h['image'] ?? array(),
				'primaryLabel'   => $h['primary'][0] ?? '',
				'primaryUrl'     => isset( $h['primary'][1] ) ? pa_url( $h['primary'][1] ) : '',
				'secondaryLabel' => $h['secondary'][0] ?? '',
				'secondaryUrl'   => isset( $h['secondary'][1] ) ? pa_url( $h['secondary'][1] ) : '',
			)
		)
	);
}

function pa_section( string $tone, array $inner, string $anchor = '' ): string {
	return pa_block( 'power-athletes/section', array_filter( array( 'tone' => $tone, 'anchor' => $anchor ) ), $inner );
}

function pa_head( string $eyebrow, string $title, string $text = '', string $layout = 'stack', string $anchor = '' ): string {
	return pa_block(
		'power-athletes/section-heading',
		array_filter(
			array(
				'eyebrow' => $eyebrow,
				'title'   => $title,
				'text'    => $text,
				'layout'  => 'stack' === $layout ? '' : $layout,
				'anchor'  => $anchor,
			)
		)
	);
}

/**
 * @param array $cards Cada tarjeta: title, text, url, image, linkLabel, meta, objective, buttonLabel, anchor.
 */
function pa_cards( int $cols, array $cards, string $layout = 'default' ): string {
	$inner = array_map(
		static function ( $c ) {
			if ( ! empty( $c['url'] ) ) {
				$c['url'] = pa_url( $c['url'] );
			}
			return pa_block( 'power-athletes/card', array_filter( $c ) );
		},
		$cards
	);
	return pa_block( 'power-athletes/cards', array_filter( array( 'columns' => 3 === $cols ? 0 : $cols, 'layout' => 'default' === $layout ? '' : $layout ) ), $inner );
}

/**
 * @param array $items [icon, title, text].
 */
function pa_features( array $items, int $cols = 4, string $layout = 'grid' ): string {
	$inner = array_map(
		static fn( $f ) => pa_block( 'power-athletes/feature', array_filter( array( 'icon' => $f[0], 'title' => $f[1], 'text' => $f[2] ?? '' ) ) ),
		$items
	);
	return pa_block( 'power-athletes/features', array_filter( array( 'columns' => 4 === $cols ? 0 : $cols, 'layout' => 'grid' === $layout ? '' : $layout ) ), $inner );
}

/**
 * @param array $items [title, text].
 */
function pa_steps( array $items ): string {
	return pa_block(
		'power-athletes/steps',
		array(),
		array_map( static fn( $s ) => pa_block( 'power-athletes/step', array( 'title' => $s[0], 'text' => $s[1] ) ), $items )
	);
}

/**
 * @param array $items [label, text].
 */
function pa_durations( array $items ): string {
	return pa_block(
		'power-athletes/durations',
		array(),
		array_map( static fn( $d ) => pa_block( 'power-athletes/duration', array( 'title' => $d[0], 'text' => $d[1] ) ), $items )
	);
}

/**
 * @param array $buttons [label, url, variant, arrow].
 */
function pa_buttons( array $buttons, string $justify = 'left' ): string {
	return pa_block(
		'power-athletes/buttons',
		'center' === $justify ? array( 'justify' => 'center' ) : array(),
		array_map(
			static fn( $b ) => pa_block(
				'power-athletes/button',
				array_filter(
					array(
						'label'   => $b[0],
						'url'     => pa_url( $b[1] ),
						'variant' => ( $b[2] ?? 'primary' ) === 'primary' ? '' : $b[2],
						'arrow'   => $b[3] ?? false,
					)
				)
			),
			$buttons
		)
	);
}

function pa_split( array $image, array $inner, string $tone = 'dark', bool $reverse = false, string $layout = 'bleed' ): string {
	return pa_block(
		'power-athletes/split',
		array_filter(
			array(
				'image'   => $image,
				'reverse' => $reverse,
				'tone'    => 'dark' === $tone ? '' : $tone,
				'layout'  => 'bleed' === $layout ? '' : $layout,
			)
		),
		$inner
	);
}

function pa_cta( string $title, string $text, array $primary, ?array $secondary = null, array $image = array() ): string {
	return pa_block(
		'power-athletes/cta',
		array_filter(
			array(
				'title'          => $title,
				'text'           => $text,
				'primaryLabel'   => $primary[0],
				'primaryUrl'     => pa_url( $primary[1] ),
				'secondaryLabel' => $secondary[0] ?? '',
				'secondaryUrl'   => isset( $secondary[1] ) ? pa_url( $secondary[1] ) : '',
				'image'          => $image,
			)
		)
	);
}

/**
 * @param array $faqs [question, answer].
 */
function pa_faq( string $text, array $faqs ): string {
	$inner = array();
	foreach ( $faqs as $i => [ $q, $a ] ) {
		$inner[] = pa_block( 'power-athletes/faq-item', array_filter( array( 'question' => $q, 'answer' => $a, 'open' => 0 === $i ) ) );
	}
	return pa_block( 'power-athletes/faq', array( 'text' => $text ), $inner );
}

function pa_columns( array $columns ): string {
	$inner = array();
	foreach ( $columns as [ $width, $class, $blocks ] ) {
		$attrs = array_filter(
			array(
				'width'     => $width,
				'className' => $class,
			)
		);
		$open  = '<div class="wp-block-column' . ( $class ? ' ' . $class : '' ) . '"' . ( $width ? ' style="flex-basis:' . $width . '"' : '' ) . '>';
		$inner[] = '<!-- wp:column' . ( $attrs ? ' ' . serialize_block_attributes( $attrs ) : '' ) . " -->\n" . $open . implode( "\n\n", $blocks ) . "</div>\n<!-- /wp:column -->";
	}
	return "<!-- wp:columns -->\n<div class=\"wp-block-columns\">" . implode( "\n\n", $inner ) . "</div>\n<!-- /wp:columns -->";
}

/* -------------------------------------------------------------------------
 * Datos compartidos entre páginas
 * ---------------------------------------------------------------------- */

function pa_data_services(): array {
	return array(
		array( 'title' => 'Individual', 'text' => 'Planificación y seguimiento totalmente personalizados a tus objetivos, tu deporte y tu calendario.', 'url' => '/presencial/individual/', 'linkLabel' => 'Ver entrenamiento individual', 'image' => pa_img( 'individual' ) ),
		array( 'title' => 'Grupos', 'text' => 'Entrenamiento en grupos reducidos, con atención de calidad y un entorno competitivo que te impulsa.', 'url' => '/presencial/grupos/', 'linkLabel' => 'Ver entrenamiento en grupos', 'image' => pa_img( 'grupos' ) ),
		array( 'title' => 'Evaluaciones', 'text' => 'Análisis de tus capacidades físicas para conocer tu punto de partida, detectar áreas de mejora y orientar tu plan.', 'url' => '/presencial/evaluaciones/', 'linkLabel' => 'Ver evaluaciones', 'image' => pa_img( 'evaluaciones' ) ),
	);
}

function pa_data_periods_cards(): array {
	return array(
		array( 'title' => 'Pretemporada', 'text' => 'Construye las bases físicas de la temporada y llega al inicio de la competición en las mejores condiciones.', 'url' => '/periodos-transitorios/#pretemporada', 'linkLabel' => 'Ver detalles', 'image' => pa_img( 'pretemporada' ) ),
		array( 'title' => 'Clínic Navidad', 'text' => 'Una propuesta intensiva en periodo vacacional para mantener el rendimiento y seguir progresando.', 'url' => '/periodos-transitorios/#clinic-navidad', 'linkLabel' => 'Ver detalles', 'image' => pa_img( 'clinic' ) ),
		array( 'title' => 'Pascua', 'text' => 'Entrenamiento específico en vacaciones de Pascua para llegar en forma al tramo decisivo de la temporada.', 'url' => '/periodos-transitorios/#pascua', 'linkLabel' => 'Ver detalles', 'image' => pa_img( 'cambio-direccion' ) ),
	);
}

function pa_data_programs(): array {
	return array(
		'gym'                      => array( 'GYM', 'Construye una base sólida de fuerza, masa muscular y control del movimiento.', '4, 8 o 12 semanas, semestral o anual', pa_pending( 'Deportista con barra en sentadilla' ) ),
		'velocidad-agilidad-salto' => array( 'Velocidad, agilidad y salto', 'Mejora tu velocidad, cambia de dirección con más eficacia y aumenta tu capacidad de salto.', '4, 8 o 12 semanas', pa_pending( 'Deportista corriendo entre conos' ) ),
		'completo'                 => array( 'Completo', 'Un programa integral que combina fuerza, potencia, velocidad y condición física.', '4, 8 o 12 semanas, semestral o anual', pa_pending( 'Deportista empujando un trineo' ) ),
		'off-season'               => array( 'Off season', 'Mantén y desarrolla tus capacidades físicas en el periodo fuera de competición.', '4 o 8 semanas', pa_pending( 'Deportista de espaldas en el campo' ) ),
	);
}

function pa_data_program_cards( bool $with_meta = false ): array {
	$cards = array();
	foreach ( pa_data_programs() as $slug => [ $name, $excerpt, $durations, $image ] ) {
		$cards[] = array(
			'title'     => $name,
			'text'      => $excerpt,
			'url'       => '/online/programas/' . $slug . '/',
			'linkLabel' => 'Ver programa',
			'meta'      => $with_meta ? $durations : '',
			'image'     => $image,
		);
	}
	return $cards;
}

function pa_data_presencial_method(): array {
	return array(
		array( 'Te conocemos', 'Tu deporte, tu experiencia, tu calendario y tus objetivos.' ),
		array( 'Evaluamos', 'Medimos tu punto de partida para decidir qué trabajar.' ),
		array( 'Entrenamos', 'Sesiones con intención y la guía constante del entrenador.' ),
		array( 'Adaptamos', 'Ajustamos según tu evolución, tus sensaciones y tu temporada.' ),
	);
}

function pa_data_facilities(): array {
	return array(
		array( 'title' => 'Zona de césped', 'text' => 'Espacio para trabajo de velocidad, cambios de dirección, salto y acciones específicas.', 'image' => pa_img( 'instalaciones' ) ),
		array( 'title' => 'Zona de fuerza', 'text' => 'Racks, plataformas y material para el desarrollo de la fuerza y la potencia.', 'image' => pa_img( 'zona-fuerza' ) ),
	);
}

function pa_data_advisory_pillars(): array {
	return array(
		array( 'calendar', 'Planificación individual', 'Un plan adaptado a tus objetivos, tu contexto y tus necesidades reales.' ),
		array( 'laptop', 'Guía y seguimiento', 'Indicaciones claras para cada sesión y un seguimiento continuo de tu progreso.' ),
		array( 'sliders', 'Ajustes', 'Revisamos tu evolución y hacemos los cambios necesarios para que sigas avanzando.' ),
	);
}

function pa_data_advisory_process(): array {
	return array(
		array( 'Hablamos de tu objetivo', 'Conocemos tu situación, tus objetivos y lo que necesitas.' ),
		array( 'Diseñamos tu plan', 'Una planificación individual y realista para ti.' ),
		array( 'Entrenas con guía', 'Accedes a tus sesiones con indicaciones claras.' ),
		array( 'Evolucionas', 'Revisamos tu progreso y ajustamos el plan.' ),
	);
}

function pa_default_cta(): string {
	return pa_cta( '¿Hablamos de tu objetivo?', 'Cuéntanos tu caso y te ayudamos a encontrar el servicio que mejor se adapta a ti.', array( 'Contactar', '/contacto/' ) );
}

/* -------------------------------------------------------------------------
 * Páginas
 * ---------------------------------------------------------------------- */

function pa_page_home(): string {
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'title'     => 'Preparación física de alto rendimiento',
					'text'      => 'Entrenamiento, evaluación y planificación para deportistas que quieren rendir más, prevenir lesiones y progresar de forma sostenible.',
					'image'     => pa_img( 'hero-salto-cajon' ),
					'primary'   => array( 'Servicio presencial', '/presencial/' ),
					'secondary' => array( 'Servicio online', '/online/' ),
				),
				'home'
			),
			pa_section(
				'dark',
				array(
					pa_head( 'Servicio presencial', 'Preparación física para deportistas', 'Programas personalizados y basados en la evidencia para mejorar el rendimiento, la salud y la disponibilidad competitiva.' ),
					pa_cards( 3, pa_data_services() ),
				)
			),
			pa_section(
				'light',
				array(
					pa_head( 'Periodos transitorios', 'Los momentos clave de la temporada', 'Programas presenciales para las fases que más cuentan: llegar preparado, no perder lo construido y rematar la temporada.', 'split' ),
					pa_cards( 3, pa_data_periods_cards() ),
					pa_buttons( array( array( 'Ver periodos transitorios', '/periodos-transitorios/', 'outline', true ) ), 'center' ),
				)
			),
			pa_split(
				pa_img( 'online' ),
				array(
					pa_head( 'Servicio online', 'Tu entrenamiento. En tu bolsillo.', 'Accede a asesoramiento profesional y programas online con la misma metodología de Power Athletes, estés donde estés.' ),
					pa_features( array( array( 'laptop', 'Asesoramiento online' ), array( 'layers', 'Programas online' ) ), 4, 'inline' ),
					pa_buttons( array( array( 'Servicio online', '/online/', 'primary', true ) ) ),
				),
				'graphite',
				true
			),
			pa_section(
				'dark',
				array(
					pa_head( 'Programas online', 'Elige tu programa', 'Planes estructurados y progresivos para entrenar con un objetivo claro.', 'split' ),
					pa_cards( 4, pa_data_program_cards() ),
				)
			),
			pa_section(
				'graphite',
				array(
					pa_head( 'Asesoramiento online', 'Un entrenador contigo, aunque no estés aquí', 'Diseñamos tu planificación de forma individual y la ajustamos contigo semana a semana.', 'split' ),
					pa_features( pa_data_advisory_pillars(), 3 ),
					pa_buttons( array( array( 'Ver asesoramiento', '/online/asesoramiento/', 'primary', true ) ) ),
				)
			),
			pa_split(
				pa_img( 'instalaciones' ),
				array(
					pa_head( 'Quiénes somos', 'Un centro hecho para deportistas', 'Power Athletes es un centro de preparación física en Valencia especializado en el rendimiento deportivo. Acompañamos a deportistas de distintos niveles con un enfoque profesional, individualizado y basado en la evidencia.' ),
					pa_buttons( array( array( 'Conocer más', '/quienes-somos/', 'outline', true ) ) ),
				),
				'light',
				true,
				'contained'
			),
			pa_block( 'power-athletes/athletes' ),
			pa_block( 'power-athletes/google-reviews' ),
			pa_block( 'power-athletes/instagram' ),
			pa_cta( '¿Hablamos de tu objetivo?', 'Cuéntanos tu caso y te ayudamos a encontrar el servicio que mejor se adapta a ti.', array( 'Contactar', '/contacto/' ), null, pa_img( 'zona-fuerza' ) ),
		)
	);
}

function pa_page_deportistas(): string {
	return implode(
		"\n\n",
		array(
			pa_block(
				'power-athletes/athletes',
				array(
					'mode'  => 'all',
					'title' => 'Nuestros deportistas',
					'text'  => 'Conoce a los deportistas que confían en Power Athletes para su preparación física y rendimiento deportivo.',
				)
			),
			pa_block(
				'power-athletes/cta',
				array(
					'title'        => '¿Quieres llevar tu rendimiento al siguiente nivel?',
					'primaryLabel' => 'CONTACTA CON NOSOTROS',
					'primaryUrl'   => '/contacto/',
					'className'    => 'is-style-azul',
				)
			),
		)
	);
}

function pa_page_presencial(): string {
	$services = pa_data_services();
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow' => 'Servicio presencial',
					'title'   => 'Entrena aquí. Compite ahí fuera.',
					'text'    => 'Preparación física en Valencia, con un entrenador a tu lado y un trabajo adaptado a tus objetivos y a tu temporada.',
					'image'   => pa_pending( 'Entrenador ayudando a un deportista en una sentadilla con barra' ),
					'primary' => array( 'Encuentra tu entrenamiento', '#modalidades' ),
				)
			),
			pa_section( 'light', array( pa_head( 'Tu deporte. Tu objetivo.', 'Un entrenamiento con dirección', 'Conocemos tu punto de partida y organizamos el trabajo según tu nivel, tus necesidades y el momento de la temporada.', 'split' ) ) ),
			pa_section( 'dark', array( pa_head( 'Modalidades', 'Elige cómo quieres entrenar' ), pa_cards( 2, array( $services[0], $services[1] ) ) ), 'modalidades' ),
			pa_split(
				pa_img( 'evaluaciones' ),
				array(
					pa_head( 'Evaluaciones', 'Conoce tu punto de partida. Decide qué trabajar.', 'Evaluamos tus capacidades para orientar la preparación y seguir tu evolución. Dos modalidades: Rendimiento y Rendimiento Plus.' ),
					pa_features( array( array( 'arrow-up', 'Salto' ), array( 'zap', 'Aceleración' ), array( 'gauge', 'Velocidad' ), array( 'shuffle', 'Cambio de dirección' ) ), 4, 'inline' ),
					pa_buttons( array( array( 'Ver evaluaciones', '/presencial/evaluaciones/', 'primary', true ) ) ),
				),
				'light',
				false,
				'contained'
			),
			pa_section(
				'dark',
				array(
					pa_head( 'Periodos transitorios', 'Prepara la siguiente etapa', 'Pretemporada, Clínic de Navidad y Pascua: bloques concretos para los momentos clave del año.', 'split' ),
					pa_cards( 3, pa_data_periods_cards() ),
				)
			),
			pa_section( 'graphite', array( pa_head( 'Metodología', 'Así trabajamos contigo' ), pa_steps( pa_data_presencial_method() ) ) ),
			pa_section(
				'dark',
				array(
					pa_head( 'Instalaciones', 'El entorno también entrena', 'Un espacio pensado para el rendimiento: zona de fuerza y zona de césped para el trabajo de velocidad y agilidad.', 'split' ),
					pa_cards( 2, pa_data_facilities() ),
				)
			),
			pa_cta( 'Tu siguiente paso empieza en el centro', 'Ven a conocernos, te enseñamos las instalaciones y vemos juntos qué necesitas.', array( 'Hablemos de tu objetivo', '/contacto/?servicio=visita' ) ),
		)
	);
}

/**
 * Plantilla común de Individual, Grupos y Evaluaciones.
 */
function pa_service_page( array $p ): string {
	$sections = array();
	foreach ( $p['sections'] as $i => $s ) {
		$sections[] = pa_section( 0 === $i % 2 ? 'dark' : 'graphite', array( pa_head( '', $s['title'], $s['text'] ?? '' ), pa_features( $s['items'], 2 === count( $s['items'] ) ? 3 : 4 ) ) );
	}
	$steps = $p['steps'] ?? null;
	return implode(
		"\n\n",
		array_merge(
			array(
				pa_hero( $p['hero'] ),
				pa_section(
					'light',
					array(
						pa_columns(
							array(
								array( '', '', array( pa_head( $p['name'], $p['intro'][0], $p['intro'][1] ) ) ),
								array( '', '', array( pa_features( $p['intro'][2], 4, 'list' ) ) ),
							)
						),
					)
				),
			),
			$sections,
			array(
				$steps
					? pa_section( 'graphite', array( pa_head( 'Proceso', $steps[0] ), pa_steps( $steps[1] ) ) )
					: pa_section( 'graphite', array( pa_head( 'Metodología', 'Así trabajamos contigo' ), pa_steps( pa_data_presencial_method() ) ) ),
				pa_cta( $p['cta'][0], $p['cta'][1], $p['cta'][2] ),
			)
		)
	);
}

function pa_page_individual(): string {
	return pa_service_page(
		array(
			'name'     => 'Entrenamiento individual',
			'hero'     => array(
				'eyebrow' => 'Entrenamiento individual',
				'title'   => 'El foco está en ti.',
				'text'    => 'Atención directa del entrenador y una planificación construida sobre tus necesidades, tu deporte y tu momento de temporada.',
				'image'   => pa_pending( 'Entrenador guiando a un deportista en una sentadilla' ),
				'primary' => array( 'Hablemos de tu objetivo', '/contacto/?servicio=individual' ),
			),
			'intro'    => array(
				'Un plan que solo sirve para ti',
				'En el entrenamiento individual cada sesión responde a un plan pensado para ti. El entrenador está contigo de principio a fin: ajusta cargas, corrige la técnica y adapta el trabajo a cómo llegas ese día.',
				array(
					array( 'target', 'Trabajo a tu medida', 'Objetivos, contenidos y cargas definidos para ti.' ),
					array( 'sliders', 'Corrección durante la sesión', 'Técnica cuidada en cada repetición.' ),
					array( 'trending-up', 'Adaptación a tu evolución', 'El plan cambia contigo y con tu temporada.' ),
				),
			),
			'sections' => array(
				array(
					'title' => 'Qué incluye',
					'items' => array(
						array( 'clipboard', 'Evaluación inicial', 'Valoramos tu punto de partida antes de empezar.' ),
						array( 'calendar', 'Planificación por fases', 'Organizada según tu calendario de competición.' ),
						array( 'users', 'Entrenador dedicado', 'Sesiones uno a uno con el mismo profesional.' ),
						array( 'refresh', 'Revisiones periódicas', 'Repetimos pruebas para medir tu progreso.' ),
					),
				),
			),
			'cta'      => array( 'Empieza con un plan hecho para ti', 'Cuéntanos tu deporte y tu objetivo y te proponemos cómo empezar.', array( 'Contactar', '/contacto/?servicio=individual' ) ),
		)
	);
}

function pa_page_grupos(): string {
	return pa_service_page(
		array(
			'name'     => 'Entrenamiento en grupos',
			'hero'     => array(
				'eyebrow' => 'Entrenamiento en grupos',
				'title'   => 'Comparte el esfuerzo.',
				'text'    => 'Un entorno compartido para entrenar con exigencia, motivación y la guía de un profesional en cada sesión.',
				'image'   => pa_pending( 'Grupo de deportistas haciendo un ejercicio de salto' ),
				'primary' => array( 'Quiero entrenar en grupo', '/contacto/?servicio=grupos' ),
			),
			'intro'    => array(
				'Entrenamiento grupal con criterio',
				'Grupos reducidos para que el entrenador pueda seguir a cada deportista. Mismo objetivo de sesión, cargas y variantes ajustadas a cada nivel.',
				array(
					array( 'users', 'Dirección del entrenador', 'Supervisión y corrección durante toda la sesión.' ),
					array( 'handshake', 'Motivación compartida', 'El grupo empuja a rendir un poco más.' ),
					array( 'activity', 'Preparación física deportiva', 'Fuerza, velocidad y condición física orientadas a tu deporte.' ),
				),
			),
			'sections' => array(
				array(
					'title' => 'Cómo se organiza',
					'text'  => 'Una guía sencilla para que sepas qué esperar desde el primer día.',
					'items' => array(
						array( 'users', 'Grupos reducidos', 'Pocos deportistas por sesión para mantener la calidad.' ),
						array( 'layers', 'Niveles y variantes', 'Cada ejercicio tiene progresiones para tu nivel.' ),
						array( 'calendar', 'Horarios fijos', 'Franjas semanales para crear rutina.' ),
						array( 'clipboard', 'Evaluación de entrada', 'Conocemos tu punto de partida antes de empezar.' ),
					),
				),
			),
			'cta'      => array( 'Entrena con un grupo que te empuja', 'Consulta horarios y plazas disponibles.', array( 'Consultar horarios', '/contacto/?servicio=grupos' ) ),
		)
	);
}

function pa_page_evaluaciones(): string {
	return pa_service_page(
		array(
			'name'     => 'Evaluaciones',
			'hero'     => array(
				'eyebrow' => 'Evaluaciones',
				'title'   => 'Conoce tu punto de partida.',
				'text'    => 'Evaluamos tus capacidades físicas para decidir qué trabajar y medir tu evolución con datos.',
				'image'   => pa_pending( 'Deportista realizando un test de salto mientras el entrenador registra datos' ),
				'primary' => array( 'Reservar evaluación', '/contacto/?servicio=evaluaciones' ),
			),
			'intro'    => array(
				'Qué medimos',
				'Pruebas fiables y repetibles sobre las capacidades que más influyen en el rendimiento deportivo.',
				array(
					array( 'arrow-up', 'Salto', 'Capacidad de salto vertical y reactividad.' ),
					array( 'zap', 'Aceleración', 'Rendimiento en los primeros metros.' ),
					array( 'gauge', 'Velocidad', 'Velocidad máxima de carrera.' ),
					array( 'shuffle', 'Cambio de dirección', 'Agilidad y eficacia al cambiar de dirección.' ),
				),
			),
			'sections' => array(
				array(
					'title' => 'Dos modalidades',
					'text'  => 'El contenido exacto de cada modalidad está pendiente de confirmar.',
					'items' => array(
						array( 'clipboard', 'Rendimiento', 'Batería de pruebas de salto, aceleración, velocidad y cambio de dirección, con informe de resultados.' ),
						array( 'bar-chart', 'Rendimiento Plus', 'Todo lo anterior más un análisis más amplio y recomendaciones concretas para tu planificación.' ),
					),
				),
			),
			'steps'    => array(
				'Cómo es el proceso',
				array(
					array( 'Reserva', 'Eliges modalidad y fecha.' ),
					array( 'Pruebas', 'Realizas la batería de tests en el centro.' ),
					array( 'Informe', 'Recibes tus resultados explicados.' ),
					array( 'Plan', 'Te orientamos sobre qué trabajar a partir de ahora.' ),
				),
			),
			'cta'      => array( 'Decide qué trabajar con datos', 'Reserva tu evaluación y conoce tu punto de partida.', array( 'Reservar evaluación', '/contacto/?servicio=evaluaciones' ) ),
		)
	);
}

function pa_page_periodos(): string {
	$periods = array(
		array( 'pretemporada', 'Pretemporada', 'La base para afrontar la competición con garantías. Construimos fuerza, mejoramos tus capacidades físicas y te preparamos para llegar al inicio de la temporada en tu mejor nivel.', 'Preparar y optimizar tu rendimiento.', 'pretemporada' ),
		array( 'clinic-navidad', 'Clínic Navidad', 'Un bloque de entrenamiento intensivo durante las vacaciones de Navidad para mantener el nivel, seguir progresando y volver con buenas sensaciones a la siguiente fase.', 'Mantener la forma y seguir mejorando.', 'clinic' ),
		array( 'pascua', 'Pascua', 'Un periodo para retomar el ritmo, reforzar tus cualidades clave y encarar con solidez el tramo final de la temporada.', 'Reactivar, reforzar y preparar los próximos retos.', 'cambio-direccion' ),
	);
	$cards   = array();
	foreach ( $periods as [ $slug, $title, $text, $objective, $img ] ) {
		$cards[] = array(
			'anchor'      => $slug,
			'title'       => $title,
			'text'        => $text,
			'objective'   => $objective,
			'image'       => pa_img( $img ),
			'url'         => '/contacto/?servicio=periodos-transitorios&periodo=' . $slug,
			'buttonLabel' => 'Reservar ' . mb_strtolower( explode( ' ', $title )[0] ),
		);
	}
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow' => 'Periodos transitorios',
					'title'   => 'Cada momento de la temporada cuenta.',
					'text'    => 'Programas específicos para las fases clave de tu temporada, para prepararte, mantener el rendimiento y llegar en el mejor estado a tus próximos objetivos.',
					'image'   => pa_pending( 'Deportista en plena aceleración sobre césped' ),
					'primary' => array( 'Consultar disponibilidad', '/contacto/?servicio=periodos-transitorios' ),
				)
			),
			pa_section(
				'dark',
				array(
					pa_head( 'Calendario', 'Nuestros periodos transitorios', 'Tres momentos del año, tres objetivos distintos. Fechas y plazas se anuncian antes de cada periodo.', 'split' ),
					pa_cards( 3, $cards ),
				)
			),
			pa_section(
				'light',
				array(
					pa_head( 'Metodología', 'Cómo los organizamos', 'Una metodología estructurada y adaptable, que respeta tu calendario y optimiza tu preparación en cada fase.', 'split' ),
					pa_features(
						array(
							array( 'layers', 'Planificación específica', 'Contenidos y cargas adaptados a la fase de la temporada.' ),
							array( 'dumbbell', 'Trabajo integral', 'Fuerza, velocidad, potencia y condición física.' ),
							array( 'sliders', 'Adaptación individual', 'Ajustes según tu nivel, objetivos y demandas deportivas.' ),
							array( 'bar-chart', 'Progresión controlada', 'Una evolución segura y orientada al rendimiento.' ),
						)
					),
				)
			),
			pa_section(
				'graphite',
				array(
					pa_head( 'Ventajas', '¿Por qué elegirlos?' ),
					pa_features(
						array(
							array( 'calendar', 'Encaje en tu calendario', 'Compatibles con tus periodos de descanso y competición.' ),
							array( 'zap', 'Mayor continuidad', 'Mantienes el ritmo, evitas retrocesos y sigues progresando.' ),
							array( 'trophy', 'Preparación más completa', 'Llegas a cada fase con una base sólida y equilibrada.' ),
							array( 'users', 'Acompañamiento profesional', 'Un equipo que te guía y adapta el trabajo a ti.' ),
						)
					),
				)
			),
			pa_cta( 'Consulta disponibilidad', 'Infórmate sobre las próximas fechas y encuentra la opción que mejor se adapta a ti.', array( 'Consultar disponibilidad', '/contacto/?servicio=periodos-transitorios' ) ),
		)
	);
}

function pa_page_online(): string {
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow'   => 'Servicio online',
					'title'     => 'Tu entrenamiento. En tu bolsillo.',
					'text'      => 'La misma metodología de Power Athletes, estés donde estés: asesoramiento individual con un entrenador o programas estructurados por objetivos.',
					'image'     => pa_pending( 'Entrenador revisando un plan en el portátil' ),
					'primary'   => array( 'Asesoramiento online', '/online/asesoramiento/' ),
					'secondary' => array( 'Ver programas', '/online/programas/' ),
				)
			),
			pa_section(
				'dark',
				array(
					pa_head( 'Dos formas de entrenar online', 'Asesoramiento y programas', 'Con el asesoramiento, un entrenador diseña y ajusta tu plan contigo. Con los programas, sigues un plan estructurado por objetivos a tu ritmo.', 'split' ),
					pa_cards(
						2,
						array(
							array( 'title' => 'Asesoramiento online', 'text' => 'Planificación individual, seguimiento y ajustes continuos con un entrenador, estés donde estés.', 'url' => '/online/asesoramiento/', 'linkLabel' => 'Ver asesoramiento', 'image' => pa_pending( 'Entrenador revisando una planificación en el portátil' ) ),
							array( 'title' => 'Programas online', 'text' => 'Programas estructurados y progresivos por objetivos: fuerza, velocidad, preparación completa y off season.', 'url' => '/online/programas/', 'linkLabel' => 'Ver programas', 'image' => pa_pending( 'Deportista entrenando con su plan en el móvil' ) ),
						)
					),
				)
			),
			pa_section(
				'light',
				array(
					pa_head( 'Catálogo', 'Programas online', 'Cuatro programas para cuatro objetivos.', 'split' ),
					pa_cards( 4, pa_data_program_cards() ),
				)
			),
			pa_section( 'graphite', array( pa_head( 'Asesoramiento', 'Cómo empezamos' ), pa_steps( pa_data_advisory_process() ) ) ),
			pa_cta( '¿No sabes qué opción es para ti?', 'Cuéntanos tu objetivo, tu nivel y tu contexto y te recomendamos la mejor opción.', array( 'Pedir recomendación', '/contacto/?servicio=asesoramiento-online' ) ),
		)
	);
}

function pa_page_asesoramiento(): string {
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow' => 'Asesoramiento online',
					'title'   => 'Tu objetivo. Un plan a tu medida.',
					'text'    => 'Entrenamiento, planificación y seguimiento online para que avances de forma efectiva, estés donde estés.',
					'image'   => pa_pending( 'Entrenador trabajando en el portátil en el centro' ),
					'primary' => array( 'Hablar de mi objetivo', '/contacto/?servicio=asesoramiento-online' ),
				)
			),
			pa_section(
				'dark',
				array(
					pa_head( 'Personalización', 'Qué tenemos en cuenta', 'Diseñamos tu planificación de forma individual, teniendo en cuenta todos los factores que influyen en tu rendimiento.' ),
					pa_features(
						array(
							array( 'activity', 'Deporte', 'Las demandas y particularidades de tu disciplina.' ),
							array( 'bar-chart', 'Nivel', 'Tu punto de partida y tu experiencia entrenando.' ),
							array( 'calendar', 'Temporada', 'El momento del año y tus objetivos competitivos.' ),
							array( 'clock', 'Disponibilidad', 'El tiempo real que puedes dedicar al entrenamiento.' ),
							array( 'dumbbell', 'Material', 'Los recursos con los que cuentas para entrenar.' ),
							array( 'trending-up', 'Evolución', 'Tu progreso, tus sensaciones y tu respuesta al trabajo.' ),
						),
						6
					),
				)
			),
			pa_split(
				pa_pending( 'Entrenador revisando con una deportista los datos en una tablet' ),
				array(
					pa_head( 'Metodología', 'Planificación, seguimiento y ajustes', 'Un proceso claro, estructurado y flexible para que entrenes con dirección, confianza y resultados.' ),
					pa_features( pa_data_advisory_pillars(), 4, 'list' ),
				),
				'light',
				false,
				'contained'
			),
			pa_section( 'dark', array( pa_head( 'Proceso', 'El proceso, paso a paso', 'Así empezamos a trabajar contigo en el asesoramiento online.' ), pa_steps( pa_data_advisory_process() ) ) ),
			pa_cta( 'Hablemos de tu objetivo', 'Cuéntanos tu situación, tus objetivos y cómo podemos ayudarte.', array( 'Hablar de mi objetivo', '/contacto/?servicio=asesoramiento-online' ) ),
		)
	);
}

/**
 * Sección "Compara los programas" (bloque Tabla con estilo Comparativa).
 */
function pa_comparison_section(): string {
	$programs = pa_data_programs();
	$head     = '<thead><tr><th></th>';
	foreach ( $programs as $slug => $p ) {
		$head .= '<th><a href="' . esc_url( pa_url( '/online/programas/' . $slug . '/' ) ) . '">' . esc_html( $p[0] ) . '</a></th>';
	}
	$head .= '</tr></thead>';
	$rows  = array(
		'Objetivo principal' => array( 'Fuerza y masa muscular', 'Velocidad, agilidad y salto', 'Desarrollo integral', 'Mantenimiento y desarrollo general' ),
		'Enfoque'            => array( 'Fuerza e hipertrofia', 'Potencia y cualidades atléticas', 'Fuerza, potencia y condición física', 'Fuerza, potencia y prevención' ),
		'Duración'           => array_column( array_values( $programs ), 2 ),
		'¿Para quién es?'    => array( 'Quien quiere ganar fuerza y músculo', 'Quien busca mejorar su rendimiento atlético', 'Quien quiere un plan completo y estructurado', 'Quien quiere seguir progresando fuera de temporada' ),
	);
	$body  = '<tbody>';
	foreach ( $rows as $label => $cells ) {
		$body .= '<tr><td>' . esc_html( $label ) . '</td><td>' . implode( '</td><td>', array_map( 'esc_html', $cells ) ) . '</td></tr>';
	}
	$body .= '</tbody>';
	$table = pa_core( 'table', array( 'className' => 'is-style-comparison' ), '<figure class="wp-block-table is-style-comparison"><table class="has-fixed-layout">' . $head . $body . '</table></figure>' );
	return pa_section( 'dark', array( pa_head( 'Comparativa', 'Compara los programas' ), $table ) );
}

function pa_page_programas(): string {
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow' => 'Programas online',
					'title'   => 'Elige tu objetivo. Construye tu rendimiento.',
					'text'    => 'Programas estructurados, progresivos y adaptados a tus objetivos, para que entrenes con un plan claro estés donde estés.',
					'image'   => pa_pending( 'Deportista preparando un levantamiento en el gimnasio' ),
					'primary' => array( 'Ver programas', '#programas' ),
				)
			),
			pa_section( 'dark', array( pa_cards( 2, pa_data_program_cards( true ), 'row' ) ), 'programas' ),
			pa_comparison_section(),
			pa_cta( '¿No sabes qué programa es para ti?', 'Te ayudamos a elegir la opción que mejor se adapta a tus objetivos, tu nivel y tu contexto.', array( 'Solicitar recomendación', '/contacto/?servicio=otro' ) ),
		)
	);
}

/**
 * Datos de cada programa (página de detalle).
 */
function pa_program_details(): array {
	$d4       = array( '4 semanas', 'Un bloque corto y concreto para arrancar o para un objetivo puntual.' );
	$d8       = array( '8 semanas', 'Tiempo suficiente para consolidar adaptaciones y notar el cambio.' );
	$d12      = array( '12 semanas', 'Un ciclo completo con fases de acumulación, intensificación y descarga.' );
	$semestre = array( 'Semestral', 'Seis meses de trabajo planificado alrededor de tu temporada.' );
	$anual    = array( 'Anual', 'La planificación de todo tu año deportivo, fase a fase.' );
	$common   = array(
		array( '¿Cómo recibo el programa?', 'Tras la compra tendrás acceso a tu plan con las sesiones organizadas por semanas, la descripción de cada ejercicio y las cargas orientativas.' ),
		array( '¿Puedo compaginarlo con los entrenamientos de mi equipo?', 'Sí. Los programas están pensados para convivir con tu deporte. Si tienes una carga de entrenamiento o competición muy alta, te recomendamos el asesoramiento online para ajustar el volumen.' ),
	);

	return array(
		'gym'                      => array(
			'name'        => 'Programa GYM',
			'title'       => 'GYM',
			'seo'         => array( 'Programa GYM online de fuerza para deportistas', 'Programa online de fuerza para deportistas: base de fuerza, potencia y control del movimiento en el gimnasio. Duraciones de 4, 8 y 12 semanas, semestral o anual.' ),
			'hero'        => array( 'Programa GYM', 'Más fuerza. Más rendimiento.', 'Programa de fuerza para deportistas que quieren construir una base física sólida y transferible a su deporte.', 'Deportista realizando una sentadilla con barra en el gimnasio' ),
			'cta'         => array( 'Quiero empezar GYM', '/contacto/?servicio=programa-gym' ),
			'contents'    => array(
				'Qué vas a trabajar',
				'Un plan de fuerza estructurado y adaptado al entorno de gimnasio.',
				array(
					array( 'dumbbell', 'Fuerza', 'Una base de fuerza sólida y transferible a tu deporte.' ),
					array( 'zap', 'Potencia', 'Capacidad de aplicar fuerza de forma rápida y eficaz.' ),
					array( 'layers', 'Control del movimiento', 'Técnica, estabilidad y eficiencia en los ejercicios clave.' ),
					array( 'bar-chart', 'Progresión', 'Una evolución lógica de cargas, sostenible en el tiempo.' ),
				),
			),
			'audience'    => array( 'Para quién es', 'Para deportistas de cualquier nivel que quieren ganar fuerza, mejorar su rendimiento y reducir el riesgo de lesión entrenando en un gimnasio.', 'Deportista preparando un peso muerto', array() ),
			'methodology' => array(
				'Cómo funciona',
				'',
				array(
					array( 'Punto de partida', 'Registras tus marcas iniciales con las pruebas que incluye el programa.' ),
					array( 'Plan por semanas', 'Sesiones organizadas con ejercicios, series, repeticiones y cargas.' ),
					array( 'Entrenas', 'Sigues el plan en tu gimnasio con indicaciones claras.' ),
					array( 'Progresas', 'Las cargas y el volumen avanzan según la planificación.' ),
				),
			),
			'durations'   => array( $d4, $d8, $d12, $semestre, $anual ),
			'faqs'        => array_merge(
				array(
					array( '¿Necesito experiencia previa?', 'No es imprescindible. El programa incluye progresiones para cada ejercicio, aunque es recomendable conocer los movimientos básicos de gimnasio.' ),
					array( '¿El programa es específico para mi deporte?', 'Es un programa de fuerza general orientado al rendimiento deportivo. Si necesitas un plan específico para tu deporte y tu calendario, la opción adecuada es el asesoramiento online.' ),
				),
				$common
			),
		),
		'velocidad-agilidad-salto' => array(
			'name'        => 'Programa Velocidad, agilidad y salto',
			'title'       => 'Velocidad, agilidad y salto',
			'seo'         => array( 'Programa online de velocidad, agilidad y salto', 'Programa online para mejorar aceleración, velocidad máxima, cambios de dirección y salto. Para deportistas de equipo e individuales. 4, 8 o 12 semanas.' ),
			'hero'        => array( 'Programa Velocidad, agilidad y salto', 'Sé más rápido. Sé más explosivo.', 'Desarrolla tu aceleración, tu velocidad, tu agilidad y tu capacidad de salto con un plan progresivo.', 'Deportista en una salida de sprint sobre césped artificial' ),
			'cta'         => array( 'Quiero mejorar mi velocidad', '/contacto/?servicio=programa-velocidad-agilidad-salto' ),
			'contents'    => array(
				'Tres capacidades, un mismo plan',
				'Trabajamos las cualidades que deciden las acciones importantes de tu deporte.',
				array(
					array( 'gauge', 'Velocidad', 'Aceleración en los primeros metros y velocidad máxima de carrera.' ),
					array( 'shuffle', 'Agilidad', 'Cambios de dirección con más control, reactividad y eficacia.' ),
					array( 'arrow-up', 'Salto', 'Potencia de piernas y reactividad para saltar más y mejor.' ),
				),
			),
			'audience'    => array(
				'A quién va dirigido',
				'Deportistas de distintos niveles que quieren ser más rápidos y explosivos, con un programa estructurado y adaptado a las exigencias de su deporte.',
				'Deportista realizando un cambio de dirección',
				array(
					array( 'users', 'Deportes de equipo', 'Fútbol, baloncesto, balonmano, rugby…' ),
					array( 'activity', 'Deportes individuales', 'Atletismo, tenis, pádel, deportes de combate…' ),
					array( 'trending-up', 'Deportistas en formación', 'Que buscan optimizar su rendimiento físico.' ),
				),
			),
			'methodology' => array(
				'Progresión',
				'Cada bloque se apoya en el anterior para que el trabajo sea seguro y eficaz.',
				array(
					array( 'Técnica y base', 'Mecánica de carrera, aterrizajes y fuerza de base.' ),
					array( 'Aceleración', 'Salidas, primeros apoyos y fuerza aplicada.' ),
					array( 'Velocidad y cambios', 'Velocidad máxima y cambios de dirección con más intensidad.' ),
					array( 'Transferencia', 'Acciones reactivas y específicas, cerca de tu deporte.' ),
				),
			),
			'durations'   => array( $d4, $d8, $d12 ),
			'faqs'        => array_merge(
				array(
					array( '¿Qué aspectos de la velocidad se trabajan?', 'La aceleración, la velocidad máxima, los cambios de dirección y la capacidad de salto, con una planificación integrada y progresiva.' ),
					array( '¿Necesito experiencia previa?', 'No. El programa empieza con un bloque técnico y de base que prepara el cuerpo para las fases más intensas.' ),
					array( '¿Qué material necesito?', 'Un espacio para correr de al menos 30 metros, conos y acceso a un gimnasio básico.' ),
				),
				$common
			),
		),
		'completo'                 => array(
			'name'        => 'Programa Completo',
			'title'       => 'Completo',
			'seo'         => array( 'Programa Completo online de preparación física', 'Preparación física integral online: fuerza, potencia, velocidad y condición física en un solo plan. Duraciones de 4, 8 y 12 semanas, semestral o anual.' ),
			'hero'        => array( 'Programa Completo', 'Desarrolla todo tu potencial.', 'Preparación física integral para deportistas: fuerza, potencia, velocidad y condición física en un solo plan.', 'Deportista empujando un trineo con carga' ),
			'cta'         => array( 'Quiero el programa completo', '/contacto/?servicio=programa-completo' ),
			'contents'    => array(
				'Los pilares del programa',
				'Un plan global que integra las capacidades clave del rendimiento deportivo.',
				array(
					array( 'dumbbell', 'Fuerza', 'Una base sólida, estable y transferible a tu deporte.' ),
					array( 'zap', 'Potencia', 'Generar fuerza de forma rápida y eficaz.' ),
					array( 'gauge', 'Velocidad', 'Aceleración, desplazamiento y cambios de dirección.' ),
					array( 'heart-pulse', 'Condición física', 'Resistencia, capacidad de trabajo y recuperación.' ),
				),
			),
			'audience'    => array( 'A quién va dirigido', 'Deportistas de cualquier nivel y disciplina que quieren un programa completo, equilibrado y adaptable para prepararse de forma integral.', 'Deportista en una acción de carrera', array() ),
			'methodology' => array(
				'Nuestra metodología',
				'Un proceso claro y progresivo, de la planificación a la mejora real en tu deporte.',
				array(
					array( 'Evaluamos', 'Partimos de tus marcas, tus necesidades y el contexto de tu deporte.' ),
					array( 'Planificamos', 'Un programa completo con una progresión lógica.' ),
					array( 'Entrenas', 'Sesiones prácticas, exigentes y bien estructuradas.' ),
					array( 'Evolucionas', 'El plan avanza por fases para que sigas mejorando.' ),
				),
			),
			'durations'   => array( $d4, $d8, $d12, $semestre, $anual ),
			'faqs'        => array_merge(
				array(
					array( '¿Qué incluye el Programa Completo?', 'Sesiones de fuerza, potencia, velocidad y condición física organizadas por semanas, con la descripción de cada ejercicio y las cargas orientativas.' ),
					array( '¿Tengo que practicar un deporte concreto?', 'No. Está pensado para deportistas de cualquier disciplina que buscan una preparación física general y completa.' ),
				),
				$common
			),
		),
		'off-season'               => array(
			'name'        => 'Programa Off season',
			'title'       => 'Off season',
			'seo'         => array( 'Programa Off season: preparación entre temporadas', 'Programa online para el periodo entre temporadas: recupera, corrige déficits y construye una base física más sólida. 4 u 8 semanas.' ),
			'hero'        => array( 'Programa Off season', 'Preparación entre temporadas.', 'Un programa para el periodo entre competiciones: recupera, corrige déficits y construye una base física más sólida para la próxima temporada.', 'Deportista en posición de salida sobre césped' ),
			'cta'         => array( 'Empieza tu off season', '/contacto/?servicio=programa-off-season' ),
			'contents'    => array(
				'El momento de construir tu próxima temporada',
				'La off season es una fase clave. La aprovechamos para trabajar de forma planificada, reducir el riesgo de lesión y llegar a la pretemporada en mejor posición.',
				array(
					array( 'refresh', 'Recupera', 'Llega sin cargas acumuladas a la siguiente fase.' ),
					array( 'shield', 'Corrige', 'Desequilibrios y puntos débiles de la temporada.' ),
					array( 'trending-up', 'Mejora', 'Fuerza, potencia, velocidad y capacidad de trabajo.' ),
					array( 'layers', 'Sienta las bases', 'Para rendir más desde el primer partido.' ),
				),
			),
			'audience'    => array( 'Para quién es', 'Para deportistas que terminan su temporada y quieren seguir progresando, sin perder lo construido y llegando más fuertes a la pretemporada.', 'Deportista trabajando con kettlebell', array() ),
			'methodology' => null,
			'durations'   => array(
				array( '4 semanas', 'Una puesta a punto eficaz entre temporadas, con un enfoque concreto.' ),
				array( '8 semanas', 'Más margen para trabajar en profundidad y llegar más fuerte a la próxima temporada.' ),
			),
			'faqs'        => array_merge(
				array(
					array( '¿Qué diferencia hay entre 4 y 8 semanas?', 'Las 4 semanas son una puesta a punto. Con 8 semanas hay tiempo para corregir déficits y desarrollar capacidades con más profundidad.' ),
					array( '¿Qué tipo de trabajo se realiza?', 'Fuerza, potencia, prevención de lesiones y condición física, con un volumen adaptado a un periodo de descanso competitivo.' ),
				),
				$common
			),
		),
	);
}

function pa_page_program( string $slug ): string {
	$p = pa_program_details()[ $slug ];
	[ $eyebrow, $title, $text, $alt ] = $p['hero'];
	$contents_cols                    = 3 === count( $p['contents'][2] ) ? 3 : 4;
	$audience                         = array( pa_head( 'Perfil', $p['audience'][0], $p['audience'][1] ) );
	if ( $p['audience'][3] ) {
		$audience[] = pa_features( $p['audience'][3], 4, 'list' );
	}
	return implode(
		"\n\n",
		array_filter(
			array(
				pa_hero(
					array(
						'eyebrow' => $eyebrow,
						'title'   => $title,
						'text'    => $text,
						'image'   => pa_pending( $alt ),
						'primary' => $p['cta'],
					)
				),
				pa_section( 'dark', array( pa_head( 'Contenidos', $p['contents'][0], $p['contents'][1] ), pa_features( $p['contents'][2], $contents_cols ) ) ),
				pa_split( pa_pending( $p['audience'][2] ), $audience, 'light' ),
				$p['methodology'] ? pa_section( 'graphite', array( pa_head( 'Metodología', $p['methodology'][0], $p['methodology'][1] ), pa_steps( $p['methodology'][2] ) ) ) : '',
				pa_section( 'dark', array( pa_head( 'Duración', 'Elige la duración', 'Elige la duración que mejor se adapta a tu calendario y a tus objetivos.' ), pa_durations( $p['durations'] ) ) ),
				pa_faq( 'Lo que más nos preguntan sobre el ' . $p['name'] . '.', $p['faqs'] ),
				pa_cta( $p['cta'][0], 'Solicita información del ' . $p['name'] . ' y te ayudamos a elegir la duración adecuada.', $p['cta'], array( 'Comparar programas', '/online/programas/' ) ),
			)
		)
	);
}

function pa_page_quienes_somos(): string {
	$team = array();
	for ( $i = 0; $i < 3; $i++ ) {
		$team[] = array( 'title' => 'Nombre Apellido', 'text' => 'Preparador físico', 'image' => pa_pending( 'Retrato de preparador físico' ) );
	}
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow' => 'Quiénes somos',
					'title'   => 'Entrenamos deportistas.',
					'text'    => 'Un centro de preparación física en Valencia especializado en el rendimiento deportivo, con un enfoque profesional, individualizado y basado en la evidencia.',
					'image'   => pa_pending( 'Equipo de entrenadores de Power Athletes en el centro' ),
				)
			),
			pa_section(
				'light',
				array(
					pa_head( 'Filosofía', 'Nuestra filosofía', 'Creemos que el rendimiento se construye con criterio: conocer al deportista, medir, planificar y ajustar. Sin atajos y sin modas.', 'split' ),
					pa_features(
						array(
							array( 'target', 'Individualización', 'Cada deportista tiene un punto de partida, un deporte y un calendario.' ),
							array( 'bar-chart', 'Basado en la evidencia', 'Métodos contrastados y decisiones apoyadas en datos.' ),
							array( 'shield', 'Salud y prevención', 'Rendir más también es lesionarse menos.' ),
							array( 'trending-up', 'Progreso sostenible', 'Mejoras que se mantienen temporada tras temporada.' ),
						)
					),
				)
			),
			pa_section( 'dark', array( pa_head( 'Equipo', 'El equipo', 'Pendiente: nombres, cargos, formación y fotografías reales del equipo.' ), pa_cards( 3, $team ) ) ),
			pa_split( pa_pending( 'Vista general de las instalaciones' ), array( pa_head( 'Instalaciones', 'Un espacio pensado para el rendimiento', 'Zona de fuerza completamente equipada y zona de césped para el trabajo de velocidad, agilidad y salto, en Valencia.' ) ), 'graphite', true ),
			pa_section( 'dark', array( pa_cards( 2, pa_data_facilities() ) ) ),
			pa_default_cta(),
		)
	);
}

function pa_page_contacto(): string {
	return implode(
		"\n\n",
		array(
			pa_hero(
				array(
					'eyebrow' => 'Contacto',
					'title'   => 'Hablemos de tu objetivo',
					'text'    => 'Cuéntanos tu situación, tus objetivos y el servicio que te interesa. Te responderemos para ayudarte a dar el siguiente paso.',
					'image'   => pa_pending( 'Entrenador conversando con un deportista en el césped' ),
				),
				'compact'
			),
			pa_section(
				'light',
				array(
					pa_columns(
						array(
							array( '58%', '', array( pa_head( 'Formulario', 'Escríbenos', 'Completa el formulario y nos pondremos en contacto contigo lo antes posible.', 'stack', 'form-title' ), pa_block( 'power-athletes/contact-form' ) ) ),
							array( '', 'contact-aside', array( pa_block( 'power-athletes/section-heading', array( 'title' => 'Información de contacto', 'text' => 'Si lo prefieres, también puedes contactar con nosotros por estos canales.', 'level' => 3 ) ), pa_block( 'power-athletes/contact-info' ) ) ),
						)
					),
				)
			),
			pa_split(
				pa_pending( 'Deportista entrenando en la zona de césped' ),
				array(
					pa_head( 'Visítanos', 'Acceso al centro', 'Si quieres conocer el centro, coordinamos una visita para que veas las instalaciones, resuelvas tus dudas y te expliquemos cómo trabajamos.' ),
					pa_buttons( array( array( 'Solicitar visita', '/contacto/?servicio=visita#form-title', 'primary', true ) ) ),
				),
				'dark',
				true
			),
		)
	);
}

/**
 * Páginas legales: texto provisional (pendiente de la asesoría del cliente).
 */
function pa_page_legal( array $sections ): string {
	$out = array( pa_p( 'Texto provisional. Pendiente de los datos fiscales de Power Athletes y de la revisión legal del cliente.', 'notice' ) );
	foreach ( $sections as $heading => $paragraphs ) {
		$out[] = pa_h( $heading );
		foreach ( (array) $paragraphs as $p ) {
			$out[] = pa_p( $p );
		}
	}
	return implode( "\n\n", $out );
}

/**
 * Árbol de páginas que crea el importador.
 * slug => [título, padre, contenido, título SEO, descripción SEO, plantilla, noindex].
 */
function pa_demo_pages(): array {
	$pages = array(
		'inicio'                 => array( 'Inicio', '', 'pa_page_home', 'Power Athletes | Preparación física de alto rendimiento en Valencia', 'Centro de preparación física en Valencia: entrenamiento individual y en grupos, evaluaciones, periodos transitorios, asesoramiento y programas online para deportistas.' ),
		'presencial'             => array( 'Presencial', '', 'pa_page_presencial', 'Preparación física presencial en Valencia', 'Entrena en nuestro centro de Valencia: entrenamiento individual, grupos reducidos, evaluaciones de rendimiento y periodos transitorios para deportistas.' ),
		'individual'             => array( 'Entrenamiento individual', 'presencial', 'pa_page_individual', 'Entrenamiento individual y preparación física personalizada en Valencia', 'Entrenamiento individual en Valencia con un entrenador a tu lado: planificación, corrección técnica y seguimiento adaptados a tu deporte y tu calendario.' ),
		'grupos'                 => array( 'Entrenamiento en grupos', 'presencial', 'pa_page_grupos', 'Entrenamiento en grupos reducidos para deportistas en Valencia', 'Preparación física en grupos reducidos en Valencia: guía del entrenador, exigencia y motivación compartida para deportistas de todos los niveles.' ),
		'evaluaciones'           => array( 'Evaluaciones', 'presencial', 'pa_page_evaluaciones', 'Evaluación física y tests de rendimiento para deportistas en Valencia', 'Evaluaciones de rendimiento en Valencia: salto, aceleración, velocidad y cambio de dirección. Modalidades Rendimiento y Rendimiento Plus.' ),
		'periodos-transitorios'  => array( 'Periodos transitorios', '', 'pa_page_periodos', 'Periodos transitorios: pretemporada, Clínic Navidad y Pascua', 'Programas presenciales en Valencia para las fases clave de la temporada: pretemporada, Clínic de Navidad y Pascua. Consulta disponibilidad.' ),
		'online'                 => array( 'Online', '', 'pa_page_online', 'Preparación física online: asesoramiento y programas', 'Asesoramiento online individual y programas de entrenamiento para deportistas: fuerza, velocidad, preparación completa y off season, estés donde estés.' ),
		'asesoramiento'          => array( 'Asesoramiento online', 'online', 'pa_page_asesoramiento', 'Asesoramiento online de preparación física personalizado', 'Planificación individual, seguimiento y ajustes continuos con un preparador físico de Power Athletes. Para deportistas de cualquier deporte y nivel.' ),
		'programas'              => array( 'Programas online', 'online', 'pa_page_programas', 'Programas de entrenamiento online para deportistas', 'Programas online GYM, Velocidad agilidad y salto, Completo y Off season. Compara objetivos, enfoque y duraciones y elige el tuyo.' ),
	);
	foreach ( pa_program_details() as $slug => $p ) {
		$pages[ $slug ] = array( $p['name'], 'programas', static fn() => pa_page_program( $slug ), $p['seo'][0], $p['seo'][1] );
	}
	$pages += array(
		'quienes-somos'          => array( 'Quiénes somos', '', 'pa_page_quienes_somos', 'Quiénes somos: centro de preparación física en Valencia', 'Power Athletes es un centro de preparación física en Valencia especializado en rendimiento deportivo. Conoce nuestra filosofía, el equipo y las instalaciones.' ),
		'deportistas'            => array( 'Deportistas', '', 'pa_page_deportistas', 'Nuestros deportistas', 'Conoce a los deportistas que confían en Power Athletes para su preparación física y rendimiento deportivo en Valencia.' ),
		'contacto'               => array( 'Contacto', '', 'pa_page_contacto', 'Contacto', 'Escríbenos para hablar de tu objetivo o solicitar una visita al centro de Power Athletes en Valencia. Te responderemos lo antes posible.' ),
		'aviso-legal'            => array(
			'Aviso legal',
			'',
			static fn() => pa_page_legal(
				array(
					'Titular del sitio web' => 'Razón social, NIF, domicilio, email de contacto y datos registrales: pendientes de facilitar.',
					'Condiciones de uso'    => 'El acceso a este sitio web implica la aceptación de estas condiciones de uso.',
					'Propiedad intelectual' => 'Los contenidos, el logotipo y las imágenes de este sitio son propiedad de su titular o se usan con autorización.',
				)
			),
			'',
			'Aviso legal del sitio web de Power Athletes.',
			'page-texto',
			true,
		),
		'politica-de-privacidad' => array(
			'Política de privacidad',
			'',
			static fn() => pa_page_legal(
				array(
					'Responsable del tratamiento' => 'Datos del responsable: pendientes de facilitar.',
					'Finalidad'                   => 'Atender las solicitudes de información enviadas mediante el formulario de contacto.',
					'Legitimación'                => 'Consentimiento de la persona interesada al enviar el formulario.',
					'Derechos'                    => 'Puedes ejercer tus derechos de acceso, rectificación, supresión, oposición, limitación y portabilidad escribiendo al email del responsable.',
				)
			),
			'',
			'Política de privacidad del sitio web de Power Athletes.',
			'page-texto',
			true,
		),
		'politica-de-cookies'    => array(
			'Política de cookies',
			'',
			static fn() => pa_page_legal(
				array(
					'Cookies utilizadas' => 'Este sitio web no utiliza cookies de análisis ni de publicidad. WordPress solo usa cookies técnicas para quienes inician sesión en el panel de administración. Si en el futuro se añaden otras (por ejemplo, analítica o mapas), se pedirá el consentimiento previo.',
				)
			),
			'',
			'Información sobre el uso de cookies en el sitio web de Power Athletes.',
			'page-texto',
			true,
		),
	);
	return $pages;
}
