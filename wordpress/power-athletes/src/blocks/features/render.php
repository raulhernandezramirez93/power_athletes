<?php
/**
 * Características.
 *
 * @var array  $attributes
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$layout = $attributes['layout'] ?? 'grid';
$cols   = in_array( (int) ( $attributes['columns'] ?? 4 ), array( 3, 4, 6 ), true ) ? (int) $attributes['columns'] : 4;
$class  = array(
	'grid'   => 'features features--' . $cols,
	'list'   => 'point-list',
	'inline' => 'inline-features',
	'check'  => 'check-list',
)[ $layout ] ?? 'features features--' . $cols;
?>
<ul <?php echo pa_wrapper( array( 'class' => $class ) ); // phpcs:ignore ?><?php echo 'grid' === $layout ? ' data-reveal-group' : ''; ?>><?php echo $content; // phpcs:ignore ?></ul>
