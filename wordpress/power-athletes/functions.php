<?php
/**
 * Power Athletes: tema de bloques.
 *
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

define( 'PA_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'PA_DIR', get_template_directory() );
define( 'PA_URI', get_template_directory_uri() );

require PA_DIR . '/inc/helpers.php';
require PA_DIR . '/inc/links.php';
require PA_DIR . '/inc/setup.php';
require PA_DIR . '/inc/blocks.php';
require PA_DIR . '/inc/settings.php';
require PA_DIR . '/inc/athletes.php';
require PA_DIR . '/inc/integrations.php';
require PA_DIR . '/inc/google-reviews.php';
require PA_DIR . '/inc/instagram.php';
require PA_DIR . '/inc/plugin-sources.php';
require PA_DIR . '/inc/maintenance.php';
require PA_DIR . '/inc/seo.php';
require PA_DIR . '/inc/contact.php';
require PA_DIR . '/inc/demo-content.php';
require PA_DIR . '/inc/importer.php';
