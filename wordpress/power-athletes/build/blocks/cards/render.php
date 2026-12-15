<?php
/**
 * Tarjetas.
 *
 * @var array  $attributes
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$cols = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
?>
<ul <?php echo pa_wrapper( array( 'class' => 'grid grid--' . $cols ) ); // phpcs:ignore ?> data-reveal-group><?php echo $content; // phpcs:ignore ?></ul>
