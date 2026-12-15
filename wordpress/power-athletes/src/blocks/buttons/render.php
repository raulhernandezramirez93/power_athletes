<?php
/**
 * Botones.
 *
 * @var array  $attributes
 * @var string $content
 * @package power-athletes
 */

defined( 'ABSPATH' ) || exit;

$center = 'center' === ( $attributes['justify'] ?? 'left' );
?>
<div <?php echo pa_wrapper( array( 'class' => 'btn-row pa-buttons' . ( $center ? ' pa-buttons--center' : '' ) ) ); // phpcs:ignore ?>><?php echo $content; // phpcs:ignore ?></div>
